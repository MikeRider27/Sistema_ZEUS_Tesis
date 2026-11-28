<?php

namespace App\Services\Sifen;

use App\Models\DetalleFactura;
use App\Models\Factura;

/**
 * Builds the data of an electronic invoice (Documento Electrónico) from a
 * ZEUS invoice. Keys follow the field names of the SIFEN technical manual
 * (groups gTimb, gDatGralOpe, gDatRec, gCamItem, ...) so the future client
 * only has to serialise them to the official XML, sign and send it.
 * Validate against the current official XSD when the integration is built.
 *
 * `faltantes` lists data the legacy schema doesn't have yet; SIFEN will
 * reject the document until they are configured.
 */
class ConstructorDocumento
{
    public function desdeFactura(Factura $factura): array
    {
        $factura->loadMissing(['cliente', 'timbrado', 'sucursal']);
        $emisor = config('sifen.emisor');

        $items = DetalleFactura::with('piezas.impuesto')
            ->where('id_factura', $factura->id_factura)
            ->get()
            ->map(fn (DetalleFactura $d) => $this->item($d))
            ->values()
            ->all();

        $cliente = $factura->cliente;
        $timbrado = $factura->timbrado;

        $documento = [
            'gTimb' => [
                'iTiDE' => 1, // 1 = Factura electrónica
                'dNumTim' => $timbrado?->tim_numero,
                'dEst' => $emisor['establecimiento'],
                'dPunExp' => $emisor['punto_expedicion'],
                'dNumDoc' => str_pad((string) $factura->nro_factura, 7, '0', STR_PAD_LEFT),
                'dFeIniT' => $timbrado?->tim_fechainicio,
            ],
            'gDatGralOpe' => [
                'dFeEmiDE' => $factura->fecha,
                'cMoneOpe' => 'PYG',
            ],
            'gEmis' => [
                'dRucEm' => $emisor['ruc'] ?: $timbrado?->tim_ruc,
                'dNomEmi' => $emisor['razon_social'],
                'cActEco' => $emisor['actividad_economica'],
                'dDirEmi' => $factura->sucursal?->suc_direccion,
            ],
            'gDatRec' => [
                // ZEUS customers have a cédula, not a RUC: receptor no contribuyente.
                'iNatRec' => 2,
                'iTiDocRec' => 1, // 1 = Cédula paraguaya
                'dNumIDRec' => $cliente?->cli_ci,
                'dNomRec' => trim(($cliente?->cli_nombre ?? '').' '.($cliente?->cli_apellido ?? '')),
                'dDirRec' => $cliente?->cli_direccion,
                'dTelRec' => $cliente?->cli_telefono,
            ],
            'gCamCond' => [
                'iCondOpe' => strcasecmp((string) $factura->tipo, 'Contado') === 0 ? 1 : 2, // 1 contado, 2 crédito
                'dCuotas' => (int) $factura->cantcuota,
            ],
            'gCamItem' => $items,
            'gTotSub' => [
                'dTotGralOpe' => (int) $factura->monto,
            ],
        ];

        $documento['faltantes'] = $this->faltantes($documento);

        return $documento;
    }

    private function item(DetalleFactura $detalle): array
    {
        $pieza = $detalle->piezas;
        $tasa = preg_match('/(\d+)\s*%/', (string) $pieza?->impuesto?->imp_des, $m) ? (int) $m[1] : 0;
        $precio = (int) $pieza?->pie_precio;

        return [
            'dCodInt' => (string) $detalle->id_piezas,
            'dDesProSer' => $pieza?->pie_descripcion,
            'cUniMed' => 77, // 77 = unidad
            'dCantProSer' => (int) $detalle->cantidad,
            'gValorItem' => [
                'dPUniProSer' => $precio,
                'dTotBruOpeItem' => $precio * (int) $detalle->cantidad,
            ],
            'gCamIVA' => [
                // 1 = gravado IVA, 3 = exento
                'iAfecIVA' => $tasa > 0 ? 1 : 3,
                'dTasaIVA' => $tasa,
            ],
        ];
    }

    /** @return list<string> */
    private function faltantes(array $d): array
    {
        $faltan = [];

        foreach ([
            'RUC del emisor (SIFEN_RUC)' => $d['gEmis']['dRucEm'],
            'Actividad económica (SIFEN_ACTIVIDAD_ECONOMICA)' => $d['gEmis']['cActEco'],
            'Número de timbrado' => $d['gTimb']['dNumTim'],
            'Documento del cliente' => $d['gDatRec']['dNumIDRec'],
            'Certificado de firma digital (SIFEN_CERTIFICADO)' => config('sifen.certificado'),
            'Código de seguridad CSC (SIFEN_CSC)' => config('sifen.csc'),
        ] as $dato => $valor) {
            if ($valor === null || $valor === '') {
                $faltan[] = $dato;
            }
        }

        if ($d['gCamItem'] === []) {
            $faltan[] = 'Ítems de la factura';
        }

        return $faltan;
    }
}
