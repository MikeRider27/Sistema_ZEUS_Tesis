<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\DetModelo;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Seguro;
use App\Models\TipoVehiculo;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehiculoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $vehiculos = Vehiculo::with(['color', 'seguro'])
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_vehiculo || upper(veh_chapa) || upper(veh_chasis)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_vehiculo')
            ->paginate(20)
            ->withQueryString();

        // Enriquecer con marca/modelo/tipo via det_modelo (relacion compuesta,
        // sin FK directa en el modelo Vehiculo).
        $detModelos = DetModelo::with('tipoVehiculo')->get()->keyBy(fn ($d) => $d->id_modelo.'-'.$d->id_marca.'-'.$d->id_tipvehiculo);
        $modelos = Modelo::with('marca')->get()->keyBy(fn ($m) => $m->id_modelo.'-'.$m->id_marca);

        foreach ($vehiculos as $vehiculo) {
            $modeloKey = $vehiculo->id_modelo.'-'.$vehiculo->id_marca;
            $modelo = $modelos->get($modeloKey);
            $detKey = $vehiculo->id_modelo.'-'.$vehiculo->id_marca.'-'.$vehiculo->id_tipvehiculo;
            $det = $detModelos->get($detKey);

            $vehiculo->marca_des = $modelo->marca->mar_des ?? '';
            $vehiculo->modelo_des = $modelo->mod_des ?? '';
            $vehiculo->tipo_des = $det->tipoVehiculo->tipo_des ?? '';
        }

        return view('modulos.vehiculo.index', compact('vehiculos', 'buscar'));
    }

    public function create(): View
    {
        return $this->formData();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DetModelo::firstOrCreate([
            'id_modelo' => $data['id_modelo'],
            'id_marca' => $data['id_marca'],
            'id_tipvehiculo' => $data['id_tipvehiculo'],
        ]);

        Vehiculo::create($data);

        return redirect()->route('vehiculo.index')->with('status', 'Vehiculo registrado correctamente.');
    }

    public function edit(Vehiculo $vehiculo): View
    {
        return $this->formData($vehiculo);
    }

    public function update(Request $request, Vehiculo $vehiculo): RedirectResponse
    {
        $data = $this->validated($request, $vehiculo);

        DetModelo::firstOrCreate([
            'id_modelo' => $data['id_modelo'],
            'id_marca' => $data['id_marca'],
            'id_tipvehiculo' => $data['id_tipvehiculo'],
        ]);

        $vehiculo->update($data);

        return redirect()->route('vehiculo.index')->with('status', 'Vehiculo actualizado correctamente.');
    }

    public function destroy(Vehiculo $vehiculo): RedirectResponse
    {
        $vehiculo->delete();

        return redirect()->route('vehiculo.index')->with('status', 'Vehiculo eliminado correctamente.');
    }

    private function formData(?Vehiculo $vehiculo = null): View
    {
        return view($vehiculo ? 'modulos.vehiculo.edit' : 'modulos.vehiculo.create', [
            'vehiculo' => $vehiculo,
            'colores' => Color::orderBy('col_des')->get(),
            'seguros' => Seguro::orderBy('seg_descripcion')->get(),
            'marcas' => Marca::orderBy('mar_des')->get(),
            'modelos' => Modelo::orderBy('mod_des')->get(),
            'tipos' => TipoVehiculo::orderBy('tipo_des')->get(),
        ]);
    }

    private function validated(Request $request, ?Vehiculo $vehiculo = null): array
    {
        $ignoreId = $vehiculo?->id_vehiculo;

        $data = $request->validate([
            'id_color' => ['required', 'integer', 'exists:color,id_color'],
            'veh_amo' => ['required', 'string', 'max:10'],
            'veh_chapa' => ['required', 'string', 'max:20'],
            'veh_chasis' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vehiculo', 'veh_chasis')->ignore($ignoreId, 'id_vehiculo'),
            ],
            'id_seguro' => ['required', 'integer', 'exists:seguro,id_seguro'],
            'id_marca' => ['required', 'integer', 'exists:marca,id_marca'],
            'id_modelo' => ['required', 'integer'],
            'id_tipvehiculo' => ['required', 'integer', 'exists:tipo_vehiculo,id_tipvehiculo'],
        ]);

        $modeloExiste = Modelo::where('id_modelo', $data['id_modelo'])
            ->where('id_marca', $data['id_marca'])
            ->exists();

        if (! $modeloExiste) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'id_modelo' => 'El modelo seleccionado no corresponde a la marca indicada.',
            ]);
        }

        return $data;
    }
}
