<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transport;
use App\Models\Station;
use Illuminate\Validation\Rule;

class TransportController extends Controller
{
    // Listado / Página principal con filtros
    public function showTransports(Request $request)
    {
        $request->validate([
            'station_id' => 'nullable|exists:stations,id',
            'status'     => ['nullable', Rule::in(['available','loaned'])],
            'type'       => ['nullable', Rule::in(['bike','escooter'])],
        ]);

        $q = Transport::query()->with('station')->orderBy('code');

        if ($request->filled('station_id')) $q->where('station_id', $request->station_id);
        if ($request->filled('status'))     $q->where('status', $request->status);
        if ($request->filled('type'))       $q->where('type', $request->type);

        $transports = $q->get();
        $stations   = Station::orderBy('name')->get();

        return view('pages.transports', compact('transports','stations'));
    }

    // Crear
    public function store(Request $request)
    {
        $data = $request->validate([
            'code'       => 'required|string|max:50|unique:transports,code',
            'type'       => ['required', Rule::in(['bike','escooter'])],
            'station_id' => 'required|exists:stations,id',
        ]);

        $data['status'] = 'available';
        Transport::create($data);

        return redirect()->back()->with('success', '¡Transporte creado correctamente!');
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $transport = Transport::find($id);
        if (!$transport) return redirect()->back()->with('error', '¡El transporte no existe!');

        $data = $request->validate([
            'code'       => 'required|string|max:50|unique:transports,code,' . $transport->id,
            'type'       => ['required', Rule::in(['bike','escooter'])],
            'status'     => ['required', Rule::in(['available','loaned'])],
            'station_id' => 'required|exists:stations,id',
        ]);

        $transport->update($data);
        return redirect()->back()->with('success', '¡El transporte se ha actualizado correctamente!');
    }

    // Eliminar
    public function destroy($id)
    {
        $transport = Transport::find($id);
        if (!$transport) return response()->json(['error' => 'El transporte no existe.'], 404);

        if ($transport->status === 'loaned') {
            return response()->json(['error' => 'No se puede eliminar: transporte en préstamo.'], 422);
        }

        try {
            $transport->delete();
            return response()->json(['success' => 'El transporte se ha eliminado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar el transporte.'], 500);
        }
    }
}
