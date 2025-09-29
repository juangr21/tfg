<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

$idReserva=0;

if (isset($_GET["ID"])) {
    $idReserva=intval($_GET["ID"]);
}

$reserva=datos_reserva($servidor,$usuario,$contrasena,$bd,$idReserva)->fetch_assoc();
$alojamiento=alojamiento($servidor,$usuario,$contrasena,$bd,$reserva["id_alojamiento"])->fetch_assoc();
$cliente=busca_id($servidor,$usuario,$contrasena,$bd,$reserva["id_cliente"])->fetch_assoc();

$numFactura=$cliente["id_cliente"].$alojamiento["id_alojamiento"].$reserva["id_reserva"];


$pdf = new FPDF();

$pdf->AddPage();

// add text
$pdf->SetFont('Arial', '', 12);

$pdf->Image(RUTABASE .'/imagenes/fotos/log.png', null, null, 50);

$pdf->Cell(0, 10, 'Factura:  FA_'.$numFactura, 0, 1,'R');
$pdf->Ln();
$pdf->Ln();

$pdf->Cell(0, 10, utf8_decode('Nombre Cliente: '.$cliente["nombre"].'       DNI: '.$cliente["dni"]), 0, 1,);
$pdf->Ln();

$pdf->Cell(0, 10, 'Alojamiento                              Fecha Entrada         Fecha Salida', 0, 1);


$pdf->Cell(0, 10, $alojamiento["nombre"].'                  '.cambiarFormatoInputFecha($reserva["fecha_entrada"],"d/m/Y").'               '.cambiarFormatoInputFecha($reserva["fecha_salida"],"d/m/Y"), 1, 1);
$pdf->Ln();

$pdf->Cell(0, 8, 'PRECIO SIN IVA         '.$reserva["precio_bruto"], 0, 1,'R');
$pdf->Cell(0, 8, 'IVA ('.$reserva["IVA_reserva"].'%)        '.($reserva["precio_bruto"]*($reserva["IVA_reserva"]/100)), 0, 1,'R');
$pdf->Cell(0, 8, 'TOTAL      '.$reserva["precio_total"], 0, 1,'R');
$pdf->Ln();

$pdf->Cell(0, 10, 'TOTAL PAGADO     '.$reserva["pagado_reserva"], 0, 1,'R');

if ($reserva["pagado_reserva"]!=$reserva["precio_total"]) {
    $pdf->SetTextColor(255,0,0);
    $pdf->Cell(0, 10, 'RESTO A PAGAR '.$reserva["pagado_reserva"], 0, 1,'R');
}



// output file
$pdf->Output('D', 'FAC_'.$numFactura.'.pdf');
?>