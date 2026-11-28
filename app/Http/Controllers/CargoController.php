<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CargoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $cargos = Cargo::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_cargo || upper(car_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_cargo')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.cargo.index', compact('cargos', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'car_des' => ['required', 'string', 'max:100', 'unique:cargo,car_des'],
        ]);

        Cargo::create($data);

        return back()->with('status', 'Cargo registrado correctamente.');
    }

    public function update(Request $request, Cargo $cargo): RedirectResponse
    {
        $data = $request->validate([
            'car_des' => ['required', 'string', 'max:100', 'unique:cargo,car_des,'.$cargo->id_cargo.',id_cargo'],
        ]);

        $cargo->update($data);

        return back()->with('status', 'Cargo actualizado correctamente.');
    }

    public function destroy(Cargo $cargo): RedirectResponse
    {
        $cargo->delete();

        return back()->with('status', 'Cargo eliminado correctamente.');
    }
}
