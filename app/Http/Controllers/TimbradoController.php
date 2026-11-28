<?php

namespace App\Http\Controllers;

use App\Models\TipoDocumento;
use App\Models\Timbrado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimbradoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $timbrados = Timbrado::with('tipoDocumento')
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_timbrado || upper(tim_numero)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_timbrado')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.timbrado.index', [
            'timbrados' => $timbrados,
            'buscar' => $buscar,
            'tiposDocumento' => TipoDocumento::orderBy('tipo_des')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['tim_actual'] = $data['tim_inicio'];

        Timbrado::create($data);

        return back()->with('status', 'Timbrado registrado correctamente.');
    }

    public function update(Request $request, Timbrado $timbrado): RedirectResponse
    {
        $timbrado->update($this->validated($request));

        return back()->with('status', 'Timbrado actualizado correctamente.');
    }

    public function destroy(Timbrado $timbrado): RedirectResponse
    {
        $timbrado->delete();

        return back()->with('status', 'Timbrado eliminado correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tim_numero' => ['required', 'string', 'max:20'],
            'tim_fechainicio' => ['required', 'date'],
            'tim_fechavecimiento' => ['required', 'date', 'after_or_equal:tim_fechainicio'],
            'tim_inicio' => ['required', 'string', 'max:20'],
            'tim_ultimo' => ['required', 'string', 'max:20'],
            'tim_ruc' => ['nullable', 'string', 'max:20'],
            'id_tipo' => ['nullable', 'integer', 'exists:tipo_documento,id_tipo'],
        ]);
    }
}
