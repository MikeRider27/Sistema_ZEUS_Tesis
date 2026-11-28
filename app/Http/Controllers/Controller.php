<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

abstract class Controller
{
    /**
     * Free-text search from the query string (?buscar=...). Only a plain
     * string is accepted (?buscar[]=x would otherwise reach the query as an
     * array) and it is trimmed and capped in length.
     */
    protected function filtroTexto(Request $request, string $clave = 'buscar', int $max = 100): ?string
    {
        $valor = $request->query($clave);

        if (! is_string($valor)) {
            return null;
        }

        $valor = mb_substr(trim($valor), 0, $max);

        return $valor === '' ? null : $valor;
    }

    /**
     * Integer filter from the query string (e.g. ?estado=2). Anything that
     * is not a plain non-negative integer is ignored instead of being sent
     * to PostgreSQL, where it would raise a type error (HTTP 500).
     */
    protected function filtroEntero(Request $request, string $clave): ?int
    {
        $valor = $request->query($clave);

        return is_string($valor) && ctype_digit($valor) && strlen($valor) <= 9 ? (int) $valor : null;
    }

    /**
     * Date filter (Y-m-d) from the query string; invalid dates are ignored.
     */
    protected function filtroFecha(Request $request, string $clave): ?string
    {
        $valor = $request->query($clave);

        if (! is_string($valor) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        try {
            $fecha = Carbon::createFromFormat('!Y-m-d', $valor);
        } catch (\Throwable) {
            return null;
        }

        // createFromFormat rolls over impossible dates (2019-13-45), reject those
        return $fecha && $fecha->format('Y-m-d') === $valor ? $valor : null;
    }
}
