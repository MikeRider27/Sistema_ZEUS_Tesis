<?php

namespace Tests\Unit;

use App\Services\Sifen\ClientePendiente;
use App\Services\Sifen\Contracts\ClienteSifen;
use App\Services\Sifen\EstadoSifen;
use Tests\TestCase;

class SifenTest extends TestCase
{
    public function test_without_integration_the_pending_client_is_used(): void
    {
        config(['sifen.driver' => 'pendiente']);

        $cliente = $this->app->make(ClienteSifen::class);

        $this->assertInstanceOf(ClientePendiente::class, $cliente);
        $this->assertFalse($cliente->integrado());
    }

    public function test_pending_client_marks_invoices_as_pending_integration(): void
    {
        $resultado = (new ClientePendiente)->enviar(['gTimb' => []]);

        $this->assertSame(EstadoSifen::PendienteIntegracion, $resultado->estado);
        $this->assertSame('Pendiente de integración con la SIFEN.', $resultado->mensaje);
        $this->assertSame('Pendiente de integración con la SIFEN', EstadoSifen::PendienteIntegracion->etiqueta());
    }

    public function test_unknown_driver_fails_loudly(): void
    {
        config(['sifen.driver' => 'no-existe']);

        $this->expectException(\InvalidArgumentException::class);
        $this->app->make(ClienteSifen::class);
    }

    public function test_states_that_must_be_sent_later(): void
    {
        $this->assertTrue(EstadoSifen::PendienteIntegracion->debeEnviarse());
        $this->assertTrue(EstadoSifen::Error->debeEnviarse());
        $this->assertFalse(EstadoSifen::Aprobado->debeEnviarse());
        $this->assertFalse(EstadoSifen::Cancelado->debeEnviarse());
        $this->assertTrue(EstadoSifen::AprobadoConObservacion->aceptadoPorSifen());
    }
}
