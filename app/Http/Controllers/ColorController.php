<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ColorController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $colores = Color::query()
            ->when($buscar, fn ($q) => $q->whereRaw(
                "(id_color || upper(col_des)) like upper(?)",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_color')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.color.index', compact('colores', 'buscar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'col_des' => ['required', 'string', 'max:100', 'unique:color,col_des'],
        ]);

        Color::create($data);

        return back()->with('status', 'Color registrado correctamente.');
    }

    public function update(Request $request, Color $color): RedirectResponse
    {
        $data = $request->validate([
            'col_des' => ['required', 'string', 'max:100', 'unique:color,col_des,'.$color->id_color.',id_color'],
        ]);

        $color->update($data);

        return back()->with('status', 'Color actualizado correctamente.');
    }

    public function destroy(Color $color): RedirectResponse
    {
        $color->delete();

        return back()->with('status', 'Color eliminado correctamente.');
    }
}
