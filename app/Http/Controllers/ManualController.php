<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ManualController extends Controller
{
    /** Current user manual (HTML, kept in sync with the system). */
    public function index(): View
    {
        return view('modulos.manual.index');
    }

    /** Original 2019 thesis manual, kept for reference. */
    public function original(): BinaryFileResponse
    {
        return response()->file(base_path('legacy/manual.pdf'), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="manual-zeus-2019.pdf"',
        ]);
    }
}
