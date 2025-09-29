<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()) {
    paginaError("Para reservar se necesita iniciar sesión");
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

$_SESSION["urlAnterior"]="/aplicacion/reservas/reserva.php";

$datosReserva= $_SESSION["datosReservas"];
$_SESSION["auxFechas"]=false;
$cliente=[];


$precioDiaEmpieza=precioDia($servidor, $usuario, $contrasena, $bd,["id_alojamiento"=>$datosReserva["id_alojamiento"],"fecha"=>$datosReserva["fecha_entrada"]]);

$precioDiaSalida=precioDia($servidor, $usuario, $contrasena, $bd,["id_alojamiento"=>$datosReserva["id_alojamiento"],"fecha"=>$datosReserva["fecha_salida"]]);

$auxPrecios=["precioEntrada"=>0,"precioSalida"=>0];

if (!is_null($precioDiaEmpieza) && !is_null($precioDiaSalida)) {
    while($a = $precioDiaEmpieza->fetch_assoc()){
        $auxPrecios["precioEntrada"]=$a["precio_dia"];
    }

    while($b = $precioDiaSalida->fetch_assoc()){
        $auxPrecios["precioSalida"]=$b["precio_dia"];
    }
}

$precioDiaFinal=0;

if ($auxPrecios["precioEntrada"]==$auxPrecios["precioSalida"]) {
   $precioDiaFinal=$auxPrecios["precioEntrada"];
}
else{
    $precioDiaFinal=($auxPrecios["precioEntrada"]+$auxPrecios["precioSalida"])/2;
}






$alojamiento = alojamiento($servidor, $usuario, $contrasena, $bd,$datosReserva["id_alojamiento"])->fetch_assoc();
$precios = precios_alojamiento($servidor, $usuario, $contrasena, $bd,$datosReserva["id_alojamiento"]);
$municipio= datos_municipio($servidor, $usuario, $contrasena, $bd,$alojamiento["id_municipio"])->fetch_assoc();

$fechaEntrada= new DateTime($datosReserva["fecha_entrada"]);
$fechaSalida=new DateTime($datosReserva["fecha_salida"]);

$diasReserva=$fechaEntrada->diff($fechaSalida);
$diasReserva=$diasReserva->days;


/**
 * Calculos para precios finales
 */

$precioBruto=$precioDiaFinal*$diasReserva;
$IVA=$precioBruto*($alojamiento["IVA"]/100);
$precio_total=$precioBruto+$IVA;


if($datosReserva["id_cliente"]==""){
    $cliente = busca_nick($servidor,$usuario,$contrasena,$bd,$acceso->getNick())->fetch_assoc();
    $datosReserva["online"]="1";
}else{
    $cliente = busca_id($servidor,$usuario,$contrasena,$bd,$datosReserva["id_cliente"])->fetch_assoc();
    $datosReserva["online"]="0";
}


if (isset($_POST)) {
    if (isset($_POST["actualizar"])) {

        if (isset($_POST["fechaEntrada"])&&isset($_POST["fechaSalida"])) {
            $datosReserva["fecha_entrada"]=$_POST["fechaEntrada"];
            $datosReserva["fecha_salida"]=$_POST["fechaSalida"];
        }
        
    }

    if (isset($_POST["reserva"])) {
    
            /**
             * Guardamos los datos en la Session
             */
    
            $datosReserva["id_cliente"]=$cliente["id_cliente"];
            $datosReserva["IVA_reserva"]=$alojamiento["IVA"];
            $datosReserva["precio_bruto"]=$precioBruto;
            $datosReserva["precio_total"]=$precio_total;
            $datosReserva["pagado_reserva"]=0;
            $_SESSION["datosReservas"]=$datosReserva;
    
            
    
            header("Location: /aplicacion/pagos/pago.php");
            exit;
            
    }
}

if((compruebaFechas($servidor, $usuario, $contrasena, $bd,["id_alojamiento"=>$datosReserva["id_alojamiento"],"fecha"=>$datosReserva["fecha_entrada"]]) )&& 
    (compruebaFechas($servidor, $usuario, $contrasena, $bd,["id_alojamiento"=>$datosReserva["id_alojamiento"],"fecha"=>$datosReserva["fecha_salida"]]))){
        $_SESSION["auxFechas"]=true;
}

$auxFechas= $_SESSION["auxFechas"];




$fechasReserva=["fechaEntrada"=>cambiarFormatoInputFecha($datosReserva["fecha_entrada"],"d/m/Y"),"fechaSalida"=>cambiarFormatoInputFecha($datosReserva["fecha_salida"],"d/m/Y")];


inicioCabecera("Reserva {$alojamiento['nombre']}");
cabecera();
finCabecera();

inicioCuerpo("Reserva",false);
cuerpo($cliente,$alojamiento,$fechasReserva,$diasReserva,$precioDiaFinal,$municipio,$precioBruto,$IVA,$precio_total,$auxFechas,$datosReserva);
finCuerpo();

// **********************************************************
function cabecera(){
}

function cuerpo($cliente,$alojamiento,$fechasReserva,$diasReserva,$precioDiaFinal,$municipio,$precioBruto,$IVA,$precio_total,$auxFechas,$datosReserva){
?>
    <section id="DatosReserva">
        <h1>Reserva</h1>

        <div id="cPrecios">
            <?php
            echo "<div class='mb-1 row'>
                <label for='precioBruto' class='col-sm-1 col-form-label'><b class='esp'>Precio sin IVA </b><b class='fr'>Prix sans TVA</b><b class='ing'>Price without VAT</b></label>
                <div class='col-sm-2'>
                <input type='text' readonly class='form-control-plaintext' id='precioBruto' value='$precioBruto €'>
                </div>
            </div>";

            echo "<div class='mb-1 row'>
                <label for='pIVA' class='col-sm-1 col-form-label'><b class='esp'>IVA ({$alojamiento['IVA']}%)</b><b class='fr'>TVA ({$alojamiento['IVA']}%)</b><b class='ing'>VAT ({$alojamiento['IVA']}%)</b></label>
                <div class='col-sm-2'>
                <input type='text' readonly class='form-control-plaintext' id='pIVA' value='$IVA €'>
                </div>
            </div>";

            echo "<div class='mb-1 row'>
                <label for='pFinal' class='col-sm-1 col-form-label'><b class='esp'>Total a pagar</b><b class='fr'>Total a payer</b><b class='ing'>Total to pay</b></label>
                <div class='col-sm-2'>
                <input type='text' readonly class='form-control-plaintext' id='pFinal' value='$precio_total €'>
                </div>
            </div><form method='post'>";
            
            if($auxFechas)
                echo "<input type='submit' class='btn' style='background-color:rgb(39, 124, 39);color: white;' name='reserva' value='calcular'></form>";
            else{
                echo "<input type='submit' class='btn' style='background-color:rgb(39, 124, 39);color: white;' name='actualizar' value='Actualizar Fechas'>";
                echo "<div style='color:red;margin-top:2%;margin-bottom:2%;'><label class='esp' style='color:red;'>Estas fechas no están disponibles,por favor cambia de fechas</label>";
                echo "<label class='fr' style='color:red;'>Ces dates ne sont pas disponibles, veuillez modifier les dates</label>";
                echo "<label class='ing' style='color:red;'>These dates are not available, please change dates</label></div>";
            }
            ?>
        </div>

        <h2 id="rtitDC">Datos Cliente</h2>
        <div id="dCliente">
            <?php

            echo "<div class='mb-3 col'>
                <label for='nombreCliente' class='col-sm-2 col-form-label'><b class='esp'>Nombre del Cliente</b><b class='fr'>Nom du client</b><b class='ing'>Customer Name</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='nombreCliente' value='{$cliente["nombre"]}'>
                </div>
            </div>";

           if($auxFechas){
                echo "<div class='mb-3 col'>
                    <label for='fechaEntrada' class='col-sm-2 col-form-label'><b class='esp'>Fecha Entrada</b><b class='fr'>Date d'entrée</b><b class='ing'>Entry Date</b></label>
                    <div class='col-sm-10'>
                    <input type='text' readonly class='form-control-plaintext' id='fechaEntrada' value='{$fechasReserva["fechaEntrada"]}'>
                    </div>
                </div>";
                echo "<div class='mb-3 col'>
                    <label for='fechaSalida' class='col-sm-2 col-form-label'><b class='esp'>Fecha Salida</b><b class='fr'>Date de Sortie</b><b class='ing'>Departure Date</b></label>
                    <div class='col-sm-10'>
                    <input type='text' readonly class='form-control-plaintext' id='fechaSalida' value='{$fechasReserva["fechaSalida"]}'>
                    </div>
                </div>";

           }else{
            
                echo "<div class='mb-3 col'>
                    <label for='fechaEntrada' class='col-sm-2 col-form-label'><b class='esp'>Fecha Entrada</b><b class='fr'>Date d'entrée</b><b class='ing'>Entry Date</b></label>
                    <div class='col-sm-10'>
                    <input type='date' name='fechaEntrada' class='form-control-plaintext' id='fechaEntrada' value='{$datosReserva["fecha_entrada"]}'>
                    </div>
                </div>";
                echo "<div class='mb-3 col'>
                        <label for='fechaSalida' class='col-sm-2 col-form-label'><b class='esp'>Fecha Salida</b><b class='fr'>Date de Sortie</b><b class='ing'>Departure Date</b></label>
                        <div class='col-sm-10'>
                        <input type='date' name='fechaSalida' class='form-control-plaintext' id='fechaSalida' value='{$datosReserva["fecha_salida"]}'>
                        </div>
                    </div></form>";

           }

            echo "<div class='mb-3 col'>
                <label for='diasReserva' class='col-sm-2 col-form-label'><b class='esp'>Días Reserva</b><b class='fr'>Jours de Réservation</b><b class='ing'>Days Reservation</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='diasReserva' value='$diasReserva'>
                </div>
            </div>";
            echo "<div class='mb-3 col'>
                <label for='precioDia' class='col-sm-2 col-form-label'><b class='esp'>Precio por día</b><b class='fr'>Prix par Jour</b><b class='ing'>Price per Day</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='precioMedio' value='$precioDiaFinal €'>
                </div>
            </div>";
            ?>
        </div>
        <h2>Datos Alojamiento</h2>
        <div id="dAlojamiento">
            <?php
        echo "<div class='mb-3 col'>
                <label for='nombreAlojamiento' class='col-sm-2 col-form-label'><b class='esp'>Nombre del Alojamiento</b><b class='fr'>Nom de l'hébergement </b><b class='ing'>Accommodation Name</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='nombreAlojamiento' value='{$alojamiento["nombre"]}'>
                </div>
            </div>";

        echo "<div class='mb-3 col'>
                <label for='ubicacionAlojamiento' class='col-sm-2 col-form-label'><b class='esp'>Ubicación del Alojamiento</b><b class='fr'>Lieu d'hébergement </b><b class='ing'>Accommodation Location</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='ubicacionAlojamiento' value='{$alojamiento["ubicacion"]}'>
                </div>
            </div>";
        echo "<div class='mb-3 col'>
                <label for='lugarAlojamiento' class='col-sm-2 col-form-label'><b class='esp'>Lugar del Alojamiento</b><b class='fr'>Lieu</b><b class='ing'>Place</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly class='form-control-plaintext' id='lugarAlojamiento' value='{$municipio["nombre"]},{$municipio["provincia"]}'>
                </div>
            </div>";

            ?>
        </div>
    </section>
<?php
}
