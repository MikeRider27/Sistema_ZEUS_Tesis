<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Marca;
use App\Models\Material;
use App\Models\Modelo;
use App\Models\Piezas;
use App\Models\Proveedor;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\View\View;

class InformesReferencialesController extends Controller
{
    public function index(): View
    {
        $conteos = [
            'cliente' => ['label' => 'Clientes', 'icono' => 'ion-person', 'color' => 'bg-aqua', 'total' => Cliente::count()],
            'vehiculo' => ['label' => 'Vehículos', 'icono' => 'ion-car', 'color' => 'bg-green', 'total' => Vehiculo::count()],
            'proveedor' => ['label' => 'Proveedores', 'icono' => 'ion-briefcase', 'color' => 'bg-yellow', 'total' => Proveedor::count()],
            'material' => ['label' => 'Materiales', 'icono' => 'ion-cube', 'color' => 'bg-red', 'total' => Material::count()],
            'piezas' => ['label' => 'Piezas', 'icono' => 'ion-wrench', 'color' => 'bg-purple', 'total' => Piezas::count()],
            'marca' => ['label' => 'Marcas', 'icono' => 'ion-pricetag', 'color' => 'bg-navy', 'total' => Marca::count()],
            'modelo' => ['label' => 'Modelos', 'icono' => 'ion-android-car', 'color' => 'bg-maroon', 'total' => Modelo::count()],
            'usuario' => ['label' => 'Usuarios', 'icono' => 'ion-key', 'color' => 'bg-teal', 'total' => Usuario::count()],
        ];

        return view('modulos.informes_referenciales.index', compact('conteos'));
    }
}
