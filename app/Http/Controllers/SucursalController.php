<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SucursalController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $sucursales = Sucursal::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_sucursal || upper(suc_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_sucursal')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.sucursal.index', compact('sucursales', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        Sucursal::create($this->validated($request));

        return back()->with('status', 'Sucursal registrada correctamente.');
    }

    public function update(Request $request, Sucursal $sucursal): RedirectResponse
    {
        $sucursal->update($this->validated($request));

        return back()->with('status', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Sucursal $sucursal): RedirectResponse
    {
        $sucursal->delete();

        return back()->with('status', 'Sucursal eliminada correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'suc_des' => ['required', 'string', 'max:100'],
            'suc_telefono' => ['required', 'string', 'max:30'],
            'suc_direccion' => ['required', 'string', 'max:150'],
            'suc_mail' => ['required', 'string', 'email', 'max:100'],
        ]);
    }
}
