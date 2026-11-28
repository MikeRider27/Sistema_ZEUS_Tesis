<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $marcas = Marca::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_marca || upper(mar_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_marca')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.marca.index', compact('marcas', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mar_des' => ['required', 'string', 'max:100', 'unique:marca,mar_des'],
        ]);

        Marca::create($data);

        return back()->with('status', 'Marca registrada correctamente.');
    }

    public function update(Request $request, Marca $marca): RedirectResponse
    {
        $data = $request->validate([
            'mar_des' => ['required', 'string', 'max:100', 'unique:marca,mar_des,'.$marca->id_marca.',id_marca'],
        ]);

        $marca->update($data);

        return back()->with('status', 'Marca actualizada correctamente.');
    }

    public function destroy(Marca $marca): RedirectResponse
    {
        $marca->delete();

        return back()->with('status', 'Marca eliminada correctamente.');
    }
}
