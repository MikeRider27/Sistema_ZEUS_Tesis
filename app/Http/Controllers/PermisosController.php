<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Modulos;
use App\Models\Permisos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Legacy permisos_index.php only ever displayed the leer/insertar/editar/borrar
 * matrix read-only: its "Guardar Cambios" button called a persistir() JS
 * function that was never implemented and there was no permisos_control.php
 * to receive it. This rebuilds it as an actual editable matrix.
 */
class PermisosController extends Controller
{
    public function index(Request $request): View
    {
        $grupos = Grupo::orderBy('gru_nombre')->get();
        $grupoSeleccionado = (int) $request->query('id_grupo', $grupos->first()->id_grupo ?? 0);

        $modulos = Modulos::with(['paginas' => fn ($q) => $q->orderBy('pag_nombre')])
            ->orderBy('id_modulo')
            ->get();

        $permisos = Permisos::where('id_grupo', $grupoSeleccionado)
            ->get()
            ->keyBy('id_pag');

        return view('modulos.permisos.index', compact('grupos', 'grupoSeleccionado', 'modulos', 'permisos'));
    }

    public function update(Request $request, Grupo $grupo): RedirectResponse
    {
        $data = $request->validate([
            'paginas' => ['array'],
            'paginas.*' => ['array'],
        ]);

        DB::transaction(function () use ($grupo, $data) {
            $marcados = $data['paginas'] ?? [];

            foreach (Modulos::with('paginas')->get() as $modulo) {
                foreach ($modulo->paginas as $pagina) {
                    $flags = $marcados[$pagina->id_pag] ?? [];

                    Permisos::updateOrCreate(
                        ['id_grupo' => $grupo->id_grupo, 'id_pag' => $pagina->id_pag],
                        [
                            'leer' => in_array('leer', $flags),
                            'insertar' => in_array('insertar', $flags),
                            'editar' => in_array('editar', $flags),
                            'borrar' => in_array('borrar', $flags),
                        ]
                    );
                }
            }
        });

        return redirect()->route('permisos.index', ['id_grupo' => $grupo->id_grupo])
            ->with('status', 'Permisos actualizados para el grupo '.$grupo->gru_nombre.'.');
    }
}
