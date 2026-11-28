<?php

namespace App\Http\Controllers;

use App\Models\Nacionalidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NacionalidadController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $nacionalidades = Nacionalidad::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_nacionalidad || upper(nac_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_nacionalidad')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.nacionalidad.index', compact('nacionalidades', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nac_des' => ['required', 'string', 'max:100', 'unique:nacionalidad,nac_des'],
        ]);

        Nacionalidad::create($data);

        return back()->with('status', 'Nacionalidad registrada correctamente.');
    }

    public function update(Request $request, Nacionalidad $nacionalidad): RedirectResponse
    {
        $data = $request->validate([
            'nac_des' => ['required', 'string', 'max:100', 'unique:nacionalidad,nac_des,'.$nacionalidad->id_nacionalidad.',id_nacionalidad'],
        ]);

        $nacionalidad->update($data);

        return back()->with('status', 'Nacionalidad actualizada correctamente.');
    }

    public function destroy(Nacionalidad $nacionalidad): RedirectResponse
    {
        $nacionalidad->delete();

        return back()->with('status', 'Nacionalidad eliminada correctamente.');
    }
}
