<?php

namespace App\Http\Controllers;

use App\Models\Modulos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModulosController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $modulos = Modulos::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                // accent-insensitive: "gestion" also finds "Gestión"
                "translate(id_modulo || upper(modu_nombre), 'ÁÉÍÓÚÜ', 'AEIOUU') like translate(upper(?), 'ÁÉÍÓÚÜ', 'AEIOUU')",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_modulo')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.modulos.index', compact('modulos', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'modu_nombre' => ['required', 'string', 'max:100'],
        ]);

        Modulos::create($data);

        return back()->with('status', 'Modulo registrado correctamente.');
    }

    public function update(Request $request, Modulos $modulo): RedirectResponse
    {
        $data = $request->validate([
            'modu_nombre' => ['required', 'string', 'max:100'],
        ]);

        $modulo->update($data);

        return back()->with('status', 'Modulo actualizado correctamente.');
    }

    public function destroy(Modulos $modulo): RedirectResponse
    {
        $modulo->delete();

        return back()->with('status', 'Modulo eliminado correctamente.');
    }
}
