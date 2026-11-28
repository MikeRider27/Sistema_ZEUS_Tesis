<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use App\Models\Funcionario;
use App\Models\Grupo;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $usuarios = Usuario::with(['funcionario', 'grupo', 'sucursal', 'estado'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_usu || upper(usu_nick)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_usu')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.usuario.index', compact('usuarios', 'buscar'));
    }

    public function create(): View
    {
        return $this->formData();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['usu_clave'] = Hash::make($request->input('password'));

        Usuario::create($data);

        return redirect()->route('usuario.index')->with('status', 'Usuario registrado correctamente.');
    }

    public function edit(Usuario $usuario): View
    {
        return $this->formData($usuario);
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $data = $this->validated($request, $usuario);

        if ($request->filled('password')) {
            $data['usu_clave'] = Hash::make($request->input('password'));
        }

        $usuario->update($data);

        return redirect()->route('usuario.index')->with('status', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        $usuario->delete();

        return redirect()->route('usuario.index')->with('status', 'Usuario eliminado correctamente.');
    }

    private function formData(?Usuario $usuario = null): View
    {
        return view($usuario ? 'modulos.usuario.edit' : 'modulos.usuario.create', [
            'usuario' => $usuario,
            'funcionarios' => Funcionario::orderBy('fun_nombre')->get(),
            'grupos' => Grupo::orderBy('gru_nombre')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'estados' => Estado::orderBy('est_des')->get(),
        ]);
    }

    private function validated(Request $request, ?Usuario $usuario = null): array
    {
        $ignoreId = $usuario?->id_usu;

        $data = $request->validate([
            'usu_nick' => [
                'required',
                'string',
                'max:50',
                Rule::unique('usuario', 'usu_nick')->ignore($ignoreId, 'id_usu'),
            ],
            'id_funcionario' => ['required', 'integer', 'exists:funcionario,id_funcionario'],
            'id_grupo' => ['required', 'integer', 'exists:grupo,id_grupo'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'password' => [$usuario ? 'nullable' : 'required', 'string', Password::min(8)->letters()->numbers()],
        ]);

        unset($data['password']);

        return $data;
    }
}
