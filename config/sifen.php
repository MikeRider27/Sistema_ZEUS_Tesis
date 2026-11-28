<?php

/*
|--------------------------------------------------------------------------
| SIFEN — Sistema Integrado de Facturación Electrónica Nacional (SET, Paraguay)
|--------------------------------------------------------------------------
|
| Invoices are always created locally first. Each one gets a row in
| `factura_electronica` and is sent to SIFEN in the background (queue).
|
| While SIFEN_DRIVER=pendiente there is no integration: invoices are marked
| "Pendiente de integración con la SIFEN". When a real client is written
| (a class implementing App\Services\Sifen\Contracts\ClienteSifen),
| register it under `drivers`, set SIFEN_DRIVER to its key and run
| `php artisan sifen:enviar-pendientes` to send the backlog.
|
*/

return [

    'driver' => env('SIFEN_DRIVER', 'pendiente'),

    'drivers' => [
        'pendiente' => \App\Services\Sifen\ClientePendiente::class,
        // 'set' => \App\Services\Sifen\ClienteSet::class,
    ],

    // test | produccion
    'ambiente' => env('SIFEN_AMBIENTE', 'test'),

    // Web service endpoints (check them against the current SET technical manual).
    'url' => [
        'test' => env('SIFEN_URL_TEST', 'https://sifen-test.set.gov.py/de/ws'),
        'produccion' => env('SIFEN_URL_PRODUCCION', 'https://sifen.set.gov.py/de/ws'),
    ],

    // Digital signature certificate (.p12) issued for the taxpayer.
    'certificado' => env('SIFEN_CERTIFICADO'),
    'certificado_clave' => env('SIFEN_CERTIFICADO_CLAVE'),

    // Código de Seguridad del Contribuyente, used for the KuDE QR code.
    'csc_id' => env('SIFEN_CSC_ID'),
    'csc' => env('SIFEN_CSC'),

    // Issuer data not stored in the legacy schema.
    'emisor' => [
        'ruc' => env('SIFEN_RUC'),
        'razon_social' => env('SIFEN_RAZON_SOCIAL', env('APP_NAME')),
        'actividad_economica' => env('SIFEN_ACTIVIDAD_ECONOMICA'),
        'establecimiento' => env('SIFEN_ESTABLECIMIENTO', '001'),
        'punto_expedicion' => env('SIFEN_PUNTO_EXPEDICION', '001'),
    ],

    // Queue used for the background sends and retry policy.
    'cola' => env('SIFEN_COLA', 'default'),
    'reintentos' => (int) env('SIFEN_REINTENTOS', 5),
];
