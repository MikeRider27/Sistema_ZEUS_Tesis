<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * SIFEN (electronic invoicing) state per invoice. Kept in its own table so
 * the legacy `factura` table is untouched; one row per invoice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura_electronica', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('id_factura')->unique();
            $table->string('estado', 30)->index();
            // Código de Control: 44-digit unique id SIFEN assigns to each document.
            $table->string('cdc', 44)->nullable()->unique();
            $table->text('mensaje')->nullable();
            $table->unsignedSmallInteger('intentos')->default(0);
            $table->jsonb('respuesta')->nullable();
            $table->timestamp('enviado_at')->nullable();
            $table->timestamps();

            $table->foreign('id_factura')->references('id_factura')->on('factura');
        });

        // Existing invoices start as pending, so they are sent once the
        // integration is configured. Voided ones are never sent.
        DB::statement("
            insert into factura_electronica (id_factura, estado, mensaje, created_at, updated_at)
            select id_factura,
                   case when id_estado = 0 then 'cancelado' else 'pendiente_integracion' end,
                   case when id_estado = 0 then 'Factura anulada antes de enviarse a la SIFEN.'
                        else 'Pendiente de integración con la SIFEN.' end,
                   now(), now()
            from factura
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('factura_electronica');
    }
};
