<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Ciudad;
use App\Models\Funcionario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FuncionarioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $funcionarios = Funcionario::with(['cargo', 'ciudad'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_funcionario || upper(fun_nombre) || upper(fun_apellido) || upper(fun_ci)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_funcionario')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.funcionario.index', compact('funcionarios', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.funcionario.create', [
            'cargos' => Cargo::orderBy('car_des')->get(),
            'ciudades' => Ciudad::orderBy('ciu_des')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Funcionario::create($this->validated($request));

        return redirect()->route('funcionario.index')->with('status', 'Funcionario registrado correctamente.');
    }

    public function edit(Funcionario $funcionario): View
    {
        return view('modulos.funcionario.edit', [
            'funcionario' => $funcionario,
            'cargos' => Cargo::orderBy('car_des')->get(),
            'ciudades' => Ciudad::orderBy('ciu_des')->get(),
        ]);
    }

    public function update(Request $request, Funcionario $funcionario): RedirectResponse
    {
        $funcionario->update($this->validated($request));

        return redirect()->route('funcionario.index')->with('status', 'Funcionario actualizado correctamente.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        $funcionario->delete();

        return redirect()->route('funcionario.index')->with('status', 'Funcionario eliminado correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'fun_nombre' => ['required', 'string', 'max:100'],
            'fun_apellido' => ['required', 'string', 'max:100'],
            'fun_ci' => ['required', 'string', 'max:20'],
            'fun_telefono' => ['required', 'numeric'],
            'fun_direccion' => ['required', 'string', 'max:150'],
            'fun_fecha_nacimieto' => ['required', 'date'],
            'id_cargo' => ['required', 'integer', 'exists:cargo,id_cargo'],
            'id_ciudad' => ['required', 'integer', 'exists:ciudad,id_ciudad'],
        ]);
    }
}
