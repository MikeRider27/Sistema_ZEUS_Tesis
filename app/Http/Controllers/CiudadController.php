<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CiudadController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $ciudades = Ciudad::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_ciudad || upper(ciu_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_ciudad')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.ciudad.index', compact('ciudades', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ciu_des' => ['required', 'string', 'max:100'],
        ]);

        Ciudad::create($data);

        return back()->with('status', 'Ciudad registrada correctamente.');
    }

    public function update(Request $request, Ciudad $ciudad): RedirectResponse
    {
        $data = $request->validate([
            'ciu_des' => ['required', 'string', 'max:100'],
        ]);

        $ciudad->update($data);

        return back()->with('status', 'Ciudad actualizada correctamente.');
    }

    public function destroy(Ciudad $ciudad): RedirectResponse
    {
        $ciudad->delete();

        return back()->with('status', 'Ciudad eliminada correctamente.');
    }
}
