<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Station;

class StationController extends Controller
{
    // Listado / Página principal
    public function showStations()
    {
        $stations = Station::withCount([
            'transports as available_count' => fn($q) => $q->where('status','available'),
            'transports'
        ])->orderBy('name')->get();

        return view('pages.stations', ['stations' => $stations]);
    }

    // Crear
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'lat'  => 'nullable|numeric|between:-90,90',
            'lng'  => 'nullable|numeric|between:-180,180',
        ]);

        Station::create($data);
        return redirect()->back()->with('success', '¡Estación creada correctamente!');
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $station = Station::find($id);
        if (!$station) return redirect()->back()->with('error', '¡La estación no existe!');

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'lat'  => 'nullable|numeric|between:-90,90',
            'lng'  => 'nullable|numeric|between:-180,180',
        ]);

        $station->update($data);
        return redirect()->back()->with('success', '¡La estación se ha actualizado correctamente!');
    }

    // Eliminar
    public function destroy($id)
    {
        $station = Station::find($id);
        if (!$station) return response()->json(['error' => 'La estación no existe.'], 404);

        try {
            $station->delete();
            return response()->json(['success' => 'La estación se ha eliminado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la estación.'], 500);
        }
    }
}
