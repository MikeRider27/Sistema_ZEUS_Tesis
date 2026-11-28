<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use App\Models\Garantia;
use App\Models\MotivoGarantia;
use App\Models\Recepcion;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GarantiaController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        // NOTE: motivoGarantia is intentionally NOT eager-loaded here, and
        // we key/compare by getRawOriginal() below instead of the plain
        // ->id_motgar accessor. Its primary key (motivo_garantia.id_motgar)
        // is anomalously typed `date` in the DB, and Laravel's Eloquent
        // (HasAttributes::getCasts()) implicitly casts every primary key
        // attribute to its declared $keyType (default 'int') -- so on the
        // (shared, off-limits) MotivoGarantia model, every ->id_motgar read
        // silently intval()s the date (e.g. '2024-01-01' -> 2024). The same
        // default also makes belongsTo eager-loading pick whereIntegerInRaw()
        // and corrupt the bound value the same way, producing invalid SQL.
        // getRawOriginal() bypasses the cast and returns the true DB value.
        $garantias = Garantia::with(['estado', 'recepcion', 'sucursal', 'usuario'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                'id_garantia::text like ?',
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_garantia')
            ->paginate(20)
            ->withQueryString();

        $motivos = MotivoGarantia::all()->keyBy(fn ($m) => $m->getRawOriginal('id_motgar'));

        foreach ($garantias as $garantia) {
            $motivo = $motivos->get($garantia->id_motgar);
            $garantia->motivo_des = $motivo->motg_descripcion ?? '';
        }

        return view('modulos.garantia.index', compact('garantias', 'buscar'));
    }

    public function create(): View
    {
        return $this->formData();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Garantia::create($data);

        return redirect()->route('garantia.index')->with('status', 'Garantia registrada correctamente.');
    }

    public function edit(Garantia $garantia): View
    {
        return $this->formData($garantia);
    }

    public function update(Request $request, Garantia $garantia): RedirectResponse
    {
        $garantia->update($this->validated($request));

        return redirect()->route('garantia.index')->with('status', 'Garantia actualizada correctamente.');
    }

    public function destroy(Garantia $garantia): RedirectResponse
    {
        $garantia->delete();

        return redirect()->route('garantia.index')->with('status', 'Garantia eliminada correctamente.');
    }

    private function formData(?Garantia $garantia = null): View
    {
        return view($garantia ? 'modulos.garantia.edit' : 'modulos.garantia.create', [
            'garantia' => $garantia,
            'estados' => Estado::orderBy('est_des')->get(),
            'recepciones' => Recepcion::with('cliente')->orderBy('id_recepcion')->get(),
            'sucursales' => Sucursal::orderBy('suc_des')->get(),
            'usuarios' => Usuario::orderBy('usu_nick')->get(),
            'motivos' => MotivoGarantia::orderBy('id_motgar')->get(),
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'id_estado' => ['required', 'integer', 'exists:estado,id_estado'],
            'fecha' => ['required', 'date'],
            'id_recepcion' => ['required', 'integer', 'exists:recepcion,id_recepcion'],
            'id_sucursal' => ['required', 'integer', 'exists:sucursal,id_sucursal'],
            'id_usu' => ['required', 'integer', 'exists:usuario,id_usu'],
            'id_motgar' => ['required', 'date', 'exists:motivo_garantia,id_motgar'],
            'aall_car' => ['nullable', 'boolean'],
            'otro_taller' => ['nullable', 'boolean'],
            'costo' => ['required', 'integer', 'min:0'],
        ]);

        $data['aall_car'] = $request->boolean('aall_car');
        $data['otro_taller'] = $request->boolean('otro_taller');

        return $data;
    }
}
