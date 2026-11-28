<?php

namespace App\Http\Controllers;

use App\Models\Barrio;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\Nacionalidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $clientes = Cliente::with(['ciudad', 'barrio', 'nacionalidad'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_cliente || upper(cli_nombre) || upper(cli_apellido) || cli_ci) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_cliente')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.cliente.index', [
            'clientes' => $clientes,
            'buscar' => $buscar,
            'ciudades' => Ciudad::orderBy('ciu_des')->get(),
            'barrios' => Barrio::orderBy('barr_des')->get(),
            'nacionalidades' => Nacionalidad::orderBy('nac_des')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Cliente::create($this->validated($request));

        return back()->with('status', 'Cliente registrado correctamente.');
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($this->validated($request));

        return back()->with('status', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->delete();

        return back()->with('status', 'Cliente eliminado correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'cli_nombre' => ['required', 'string', 'max:100'],
            'cli_apellido' => ['required', 'string', 'max:100'],
            'cli_ci' => ['required', 'string', 'max:20'],
            'cli_telefono' => ['required', 'string', 'max:30'],
            'cli_direccion' => ['required', 'string', 'max:150'],
            'cli_fecha_nacimiento' => ['required', 'date'],
            'id_nacionalidad' => ['required', 'integer', 'exists:nacionalidad,id_nacionalidad'],
            'id_ciudad' => ['required', 'integer', 'exists:ciudad,id_ciudad'],
            'id_barrio' => ['required', 'integer', 'exists:barrio,id_barrio'],
        ]);
    }
}
