<?php

namespace App\Http\Controllers;

use App\Models\Modulos;
use App\Models\Paginas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginasController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $this->filtroTexto($request);

        $paginas = Paginas::with('modulos')
            ->when($buscar, fn ($q) => $q->whereRaw(
                // accent-insensitive: "credito" also finds "Nota de Crédito"
                "translate(id_pag || upper(pag_nombre) || upper(pag_direc), 'ÁÉÍÓÚÜ', 'AEIOUU') like translate(upper(?), 'ÁÉÍÓÚÜ', 'AEIOUU')",
                ['%'.$buscar.'%']
            ))
            ->orderBy('id_pag')
            ->paginate(20)
            ->withQueryString();

        return view('modulos.paginas.index', compact('paginas', 'buscar'));
    }

    public function create(): View
    {
        return view('modulos.paginas.create', [
            'modulos' => Modulos::orderBy('modu_nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Paginas::create($this->validated($request));

        return redirect()->route('paginas.index')->with('status', 'Pagina registrada correctamente.');
    }

    public function edit(Paginas $pagina): View
    {
        return view('modulos.paginas.edit', [
            'pagina' => $pagina,
            'modulos' => Modulos::orderBy('modu_nombre')->get(),
        ]);
    }

    public function update(Request $request, Paginas $pagina): RedirectResponse
    {
        $pagina->update($this->validated($request, $pagina));

        return redirect()->route('paginas.index')->with('status', 'Pagina actualizada correctamente.');
    }

    public function destroy(Paginas $pagina): RedirectResponse
    {
        $pagina->delete();

        return redirect()->route('paginas.index')->with('status', 'Pagina eliminada correctamente.');
    }

    private function validated(Request $request, ?Paginas $pagina = null): array
    {
        $ignoreId = $pagina?->id_pag;

        return $request->validate([
            'pag_nombre' => ['required', 'string', 'max:100'],
            'pag_direc' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9_]+$/',
                function ($attribute, $value, $fail) use ($ignoreId) {
                    $existe = Paginas::whereRaw('lower(pag_direc) = ?', [strtolower($value)])
                        ->when($ignoreId, fn ($q) => $q->where('id_pag', '!=', $ignoreId))
                        ->exists();

                    if ($existe) {
                        $fail('Ya existe una pagina con esa direccion.');
                    }
                },
            ],
            'id_modulo' => ['required', 'integer', 'exists:modulos,id_modulo'],
        ], [
            'pag_direc.regex' => 'La direccion solo puede contener letras, numeros y guion bajo (sin espacios ni extensiones).',
        ]);
    }
}
