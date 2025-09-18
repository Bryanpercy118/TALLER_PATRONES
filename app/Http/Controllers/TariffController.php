<?php
// app/Http/Controllers/TariffController.php
namespace App\Http\Controllers;

use App\Models\Tariff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TariffController extends Controller
{
    public function index() {
        $tariffs = Tariff::orderBy('transport_type')->latest('starts_at')->get();
        return view('pages.tariffs', compact('tariffs'));
    }

    public function store(Request $r) {
        $data = $r->validate([
            'transport_type' => ['required', Rule::in(['bike','escooter'])],
            'per_min'        => ['required','integer','min:1'],
            'daily_cap'      => ['nullable','integer','min:0'],
            'starts_at'      => ['nullable','date'],
            'ends_at'        => ['nullable','date','after_or_equal:starts_at'],
            'active'         => ['required','boolean'],
        ]);
        Tariff::create($data);
        return back()->with('success','Tarifa creada');
    }

    public function update(Request $r, Tariff $tariff) {
        $data = $r->validate([
            'transport_type' => ['required', Rule::in(['bike','escooter'])],
            'per_min'        => ['required','integer','min:1'],
            'daily_cap'      => ['nullable','integer','min:0'],
            'starts_at'      => ['nullable','date'],
            'ends_at'        => ['nullable','date','after_or_equal:starts_at'],
            'active'         => ['required','boolean'],
        ]);
        $tariff->update($data);
        return back()->with('success','Tarifa actualizada');
    }

    public function destroy(Tariff $tariff) {
        $tariff->delete();
        return response()->json(['ok'=>true]);
    }
}
