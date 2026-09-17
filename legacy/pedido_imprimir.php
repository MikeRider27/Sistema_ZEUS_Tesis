<?php
include_once './tcpdf/tcpdf.php';
include_once 'clases/conexion.php';
// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0,0, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 
                false, 'R', 0, '', 0, false, 'T', 'M');
    }
}
// create new PDF document // CODIFICACION POR DEFECTO ES UTF-8
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Miguel Villalba');
$pdf->SetTitle('REPORTE DE PEDIDO');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
$pdf->setPrintHeader(false);
// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

//set margins POR DEFECTO
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
//$pdf->SetMargins(8,10, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

//set auto page breaks SALTO AUTOMATICO Y MARGEN INFERIOR
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);


// ---------------------------------------------------------

// TIPO DE LETRA
$pdf->SetFont('times', 'B', 14);

// AGREGAR PAGINA
$pdf->AddPage('P','LEGAL');
$pdf->SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 255)));
$pdf->SetFillColor(180,180,180);
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,"REPORTE DE PEDIDO",1,1,'C',1,0);
//SALTO DE LINEA
$pdf->Ln();
//COLOR DE TABLA
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(0);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.3);
        if (!empty(isset($_REQUEST['opcion']))) {
            if ($_REQUEST['opcion']==1) {
        //consulta para la cabecera
        $pedidos = consultas::get_datos("select * from vpedido "
        . "where fecha::date between '".$_REQUEST['vdesde']."' and '".$_REQUEST['vhasta']."'");                
            }
            if ($_REQUEST['opcion']==2) {
        //consulta para la cabecera
        $pedidos = consultas::get_datos("select * from vpedido "
        . "where cli_cod= ".$_REQUEST['vcli_cod']);                
            }
            if ($_REQUEST['opcion']==3) {
        //consulta para la cabecera
        $pedidos = consultas::get_datos("select * from vpedido "
        . "where id_pedido in(select id_pedido from detalle_pedido "
                . "where art_cod in (".$_REQUEST['vart_cod']."))");                
            }            
            if ($_REQUEST['opcion']==4) {
        //consulta para la cabecera
        $pedidos = consultas::get_datos("select * from vpedido "
        . "where id_funcionario= ".$_REQUEST['vemp_cod']);                
            }            
        }else{
        //consulta para la cabecera
        $pedidos = consultas::get_datos("select * from vpedido "
        . "where id_pedido =".$_REQUEST['vcod_ped']);            
        }        

        if (!empty($pedidos)) {
    
//Datos de la cabecera
        foreach ($pedidos as $pedido) {
        $pdf->SetFont('times', 'B', 10);
        $pdf->Cell(130,3,'PEDIDOS N°: '.$pedido['id_pedido'],0,'','L');
        $pdf->Cell(80,3,'FECHA: '.$pedido['fecha'],0,1);
        $pdf->Cell(80,3,'OBSERVACION: '.$pedido['observacion'],0,1);        
        $pdf->Cell(130,3,'EMPLEADO: '.$pedido['empleado'],0,'','L');
        $pdf->Cell(80,3,'ESTADO: '.$pedido['est_des'],0,1);
        $pdf->Cell(130,3,'SUCURSAL: '.$pedido['suc_des'],0,'','L');

        $detalles = consultas::get_datos("select * from v_detpedido "
        . "where id_pedido =".$pedido['id_pedido']);
if (!empty($detalles)) {
//columnas para el detalle
        $pdf->Cell(0,10,'', 0, 0, 'C', 1);
        $pdf->Ln();        
        $pdf->SetFont('times', '', 10);
        $pdf->SetFillColor(180, 180, 180);
        $pdf->Cell(25,5,'CODIGO', 1, 0, 'C', 1);
        $pdf->Cell(125,5,'DESCRIPCION', 1, 0, 'C', 1);
        
        $pdf->Cell(35,5,'CANTIDAD', 1, 0, 'C', 1);
        
        
    $pdf->Ln();
    $pdf->SetFont('', '');
    $pdf->SetFillColor(255, 255, 255);
    //detalles

        foreach ($detalles as $detalle) {
            $pdf->Cell(25,5,$detalle['id_material'], 0, 0, 'C', 1);
            $pdf->Cell(125,5,$detalle['mat_descri'], 0, 0, 'L', 1);
            $pdf->Cell(35,5,$detalle['cantidad'], 0, 0, 'C', 1);
          
            $pdf->Ln();
        }
$pdf->SetFillColor(180, 180, 180);
        $pdf->SetFont('times', 'B', 10);
$pdf->Cell(150,3,'TOTAL: ',1,0,'L',1);
$pdf->Cell(35,3,number_¡format($pedidos[0]['total'],0,',','.'),1,0,'C',1);
}else{
$pdf->Ln();
$pdf->SetFillColor(180, 180, 180);
$pdf->SetFont('times', 'B', 10);
$pdf->Cell(150,3,'EL PEDIDO NO POSEE DETALLES ',0,0,'L',1);    
}        
$pdf->SetFillColor(255, 255, 255);
$pdf->Ln();        
$pdf->Cell(0,10,'', 0, 0, 'C', 1);
$pdf->Ln();        
}
}else{
$pdf->Ln();
$pdf->SetFillColor(180, 180, 180);
$pdf->SetFont('times', 'B', 10);
$pdf->Cell(150,3,'NO SE ENCONTRARON REGISTROS ',0,0,'L',1);    
}

//SALIDA AL NAVEGADOR
$pdf->Output('reporte_pedidos.pdf', 'I');
?>
