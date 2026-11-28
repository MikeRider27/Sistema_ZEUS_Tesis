<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $proveedores = Proveedor::with('ciudad')
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_proveedor || upper(prov_razon_social) || upper(prov_ruc)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_proveedor')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.proveedor.index', [
            'proveedores' => $proveedores,
            'buscar' => $buscar,
            'ciudades' => Ciudad::orderBy('ciu_des')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['prov_digito'] = $this->digitoVerificador($data['prov_ruc']);

        Proveedor::create($data);

        return back()->with('status', 'Proveedor registrado correctamente.');
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $data = $this->validated($request, $proveedor);
        $data['prov_digito'] = $this->digitoVerificador($data['prov_ruc']);

        $proveedor->update($data);

        return back()->with('status', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return back()->with('status', 'Proveedor eliminado correctamente.');
    }

    private function validated(Request $request, ?Proveedor $proveedor = null): array
    {
        $rucRule = 'unique:proveedor,prov_ruc';
        if ($proveedor) {
            $rucRule .= ','.$proveedor->id_proveedor.',id_proveedor';
        }

        return $request->validate([
            'prov_razon_social' => ['required', 'string', 'max:150'],
            'prov_ruc' => ['required', 'string', 'max:20', $rucRule],
            'prov_direccion' => ['required', 'string', 'max:150'],
            'prov_telefono' => ['required', 'numeric'],
            'id_ciudad' => ['required', 'integer', 'exists:ciudad,id_ciudad'],
        ]);
    }

    private function digitoVerificador(string $ruc): ?string
    {
        try {
            $resultado = DB::selectOne('select digito_veri(?) as digito', [$ruc]);

            return $resultado?->digito !== null ? (string) $resultado->digito : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
