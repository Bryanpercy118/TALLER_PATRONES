<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\User;
use App\Models\Transport;
use App\Models\Station;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\LoanCostService;

class LoanController extends Controller
{
    // Página principal de préstamos (opcional)
    public function showLoans(Request $request)
    {
        $loans = Loan::with(['user','transport','originStation','destinationStation'])
            ->latest('created_at')->get();

        $users = \App\Models\User::orderBy('name')->get();
        $stations = \App\Models\Station::orderBy('name')->get();
        $availableTransports = \App\Models\Transport::with('station')->where('status','available')->orderBy('code')->get();

        return view('pages.loans', compact('loans','users','stations','availableTransports'));
    }


    // Consulta de disponibilidad por estación
    public function availability(Request $request)
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'type'       => ['nullable', Rule::in(['bike','escooter'])],
        ]);

        $q = Transport::with('station')
            ->where('station_id', $data['station_id'])
            ->where('status', 'available');

        if (!empty($data['type'])) {
            $q->where('type', $data['type']);
        }

        $available = $q->orderBy('type')->orderBy('code')->get();

        // 👇 Si es AJAX, devolvemos JSON para que el modal lo pinte en la misma página
        if ($request->ajax()) {
            return response()->json([
                'transports' => $available->map(fn($t) => [
                    'id'      => $t->id,
                    'code'    => $t->code,
                    'type'    => $t->type,
                    'station' => $t->station?->name,
                ]),
            ]);
        }

        // Fallback (si navegan directo)
        return view('pages.availability', ['transports' => $available]);
    }

    // Abrir préstamo
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'               => 'required|exists:users,id',
            'transport_id'          => 'required|exists:transports,id',
            'origin_station_id'     => 'required|exists:stations,id',
            'destination_station_id'=> 'nullable|exists:stations,id',

            // opcionales, por si envías lo del cotizador:
            'quantity'              => 'nullable|integer|min:1',
            'unit'                  => 'nullable|in:minutes,hours,days',
        ]);

        $transport = Transport::where('id', $data['transport_id'])
            ->where('status', 'available')
            ->firstOrFail();

        DB::beginTransaction();
        try {
            // 1) Crear préstamo
            $loan = Loan::create([
                'user_id'               => $data['user_id'],
                'transport_id'          => $transport->id,
                'origin_station_id'     => $data['origin_station_id'],
                'destination_station_id'=> $data['destination_station_id'] ?? null,
                'started_at'            => now(),
                'status'                => 'open',
            ]);

            // 2) Marcar transporte como prestado SIN tocar station_id (para no violar NOT NULL)
            $transport->update([
                'status' => 'loaned',
                // 'station_id' => null, // ❌ NO: tu FK no permite null
            ]);

            DB::commit();

            // 3) (Opcional) Calcular fecha estimada de entrega para mostrar
            $msg = '¡Préstamo creado correctamente!';
            if (!empty($data['quantity']) && !empty($data['unit'])) {
                $mult = match ($data['unit']) {
                    'minutes' => 1, 'hours' => 60, 'days' => 1440,
                };
                $minutes  = $data['quantity'] * $mult;
                $dueAt    = Carbon::now()->addMinutes($minutes);
                $msg     .= ' Devolver aprox.: ' . $dueAt->format('Y-m-d H:i');
            }

            return redirect()->back()->with('success', $msg);

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'No se pudo abrir el préstamo.');
        }
    }


    // Cerrar préstamo (calcula costo y libera transporte)
    public function close(Request $request, $id)
    {
        $loan = Loan::with('transport')->find($id);
        if (!$loan) return redirect()->back()->with('error', '¡El préstamo no existe!');
        if ($loan->status === 'closed') return redirect()->back()->with('error', 'El préstamo ya está cerrado.');

        $data = $request->validate([
            'destination_station_id' => 'required|exists:stations,id',
            'ended_at'               => 'nullable|date',
            // opcional: permitir cerrar con una duración declarada
            'quantity'               => 'nullable|integer|min:1',
            'unit'                   => 'nullable|in:minutes,hours,days',
        ]);

        // calcular ended_at
        $startedAt = $loan->started_at ?: now();

        if (!empty($data['quantity']) && !empty($data['unit'])) {
            $mult     = match ($data['unit']) {
                'minutes' => 1, 'hours' => 60, 'days' => 1440,
            };
            $minutes  = $data['quantity'] * $mult;
            $endedAt  = (clone $startedAt)->addMinutes($minutes);
        } else {
            $endedAt  = !empty($data['ended_at']) ? Carbon::parse($data['ended_at']) : now();
        }

        $minutes   = max(1, (int) ceil($startedAt->diffInSeconds($endedAt) / 60));

        // costo simple: tarifa * minutos
        $quote = \App\Services\LoanCostService::estimate($loan->transport->type, $minutes);
        $cost  = $quote['cost'];

        DB::beginTransaction();
        try {
            // Cerrar préstamo
            $loan->update([
                'destination_station_id' => $data['destination_station_id'],
                'ended_at'               => $endedAt,
                'duration_minutes'       => $minutes,
                'cost'                   => $cost,
                'status'                 => 'closed',
                'payment_method'         => 'cash',
            ]);

            // Liberar transporte y moverlo a la estación destino
            $loan->transport->update([
                'status'     => 'available',
                'station_id' => $data['destination_station_id'], // ✅ aquí sí movemos la estación
            ]);

            DB::commit();
            return redirect()->back()->with('success', "¡Préstamo cerrado! Min: $minutes, Costo: $cost COP");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al cerrar el préstamo.');
        }
    }



    // Historial por usuario
    public function userHistory($userId)
    {
        $user = User::find($userId);
        if (!$user) return redirect()->back()->with('error', '¡El usuario no existe!');

        $loans = Loan::with(['transport','originStation','destinationStation'])
            ->where('user_id', $userId)
            ->orderByDesc('started_at')
            ->get();

        return view('pages.user_loans', compact('user','loans'));
    }

    // Eliminar préstamo (solo si está abierto)
    public function destroy($id)
    {
        $loan = Loan::find($id);
        if (!$loan) return response()->json(['error' => 'El préstamo no existe.'], 404);
        if ($loan->status === 'closed') {
            return response()->json(['error' => 'No se puede eliminar: préstamo cerrado.'], 422);
        }

        try {
            $loan->delete();
            return response()->json(['success' => 'El préstamo se ha eliminado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar el préstamo.'], 500);
        }
    }

    public function quote(Request $request)
    {
        $data = $request->validate([
            'transport_id' => ['required','exists:transports,id'],
            'quantity'     => ['required','integer','min:1'],
            'unit'         => ['required', \Illuminate\Validation\Rule::in(['minutes','hours','days'])],
        ]);

        $transport = \App\Models\Transport::findOrFail($data['transport_id']);
        $mult = match ($data['unit']) {
            'minutes' => 1, 'hours' => 60, 'days' => 1440,
        };
        $minutes = $data['quantity'] * $mult;

        $quote = \App\Services\LoanCostService::estimate($transport->type, $minutes);

        return response()->json([
            'ok'        => true,
            'formatted' => number_format($quote['cost'], 0) . ' COP',
            'estimate'  => $quote,
        ]);
    }


}
