<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ManualController extends Controller
{
    public function index(): BinaryFileResponse
    {
        return response()->file(base_path('legacy/manual.pdf'), [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
