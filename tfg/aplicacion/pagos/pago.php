<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()) {
    paginaError("Debe de haber iniciado sesión para entrar en esta página");
    exit;
}

//Inicializamos variables
$primerPago=true;
$idReserva=0;
$dReserva=[];
$datosReser=[];
$prPago=0;
$errores=[];
$datosCliente=[];
$datosAloja=[];

$a=getdate();
$fechaActual=$a["year"]."-".$a["mon"]."-".$a["mday"];


if (isset($_GET["ID"])) {
    $primerPago=false;
    $idReserva=intval($_GET["ID"]);
    $dReserva=datos_reserva($servidor,$usuario,$contrasena,$bd,$idReserva)->fetch_assoc();
    $datosCliente=busca_id($servidor,$usuario,$contrasena,$bd,$dReserva["id_cliente"])->fetch_assoc();
    $datosAloja=alojamiento($servidor,$usuario,$contrasena,$bd,$dReserva["id_alojamiento"])->fetch_assoc();
}else{
    $datosReser=$_SESSION["datosReservas"];
    $datosCliente=busca_id($servidor,$usuario,$contrasena,$bd,$datosReser["id_cliente"])->fetch_assoc();
    $datosAloja=alojamiento($servidor,$usuario,$contrasena,$bd,$datosReser["id_alojamiento"])->fetch_assoc();
}

//Validaciones

if (isset($_POST)) {
    if (isset($_POST["pagar"])) {

        if (isset($_POST["pago"])) {
            switch (trim($_POST["pago"])) {

                case 'completo':$datosReser["pagado_reserva"]= $datosReser["precio_total"]; break;

                case 'mitad':$datosReser["pagado_reserva"]= ($datosReser["precio_total"] / 2); break;

                case 'pagoResto':$prPago= ($dReserva["precio_total"] - $dReserva["pagado_reserva"]); break;
            }
        }else {
            $errores["Pago"][]="Error!! Debe de seleccionar un tipo pago";
        }

        if (isset($_POST["titTarjeta"])) {
            if (trim($_POST["titTarjeta"])=="") {

                $errores["Titular"][]="Error!! Debe de indicar un Titular de la tarjeta";

            }
        }

        if (isset($_POST["numTarjeta"])) {

            if (trim($_POST["numTarjeta"])=="") {

                $errores["Número"][]="Error!! Debe de indicar un número de tarjeta";
            }
            if (!preg_match('/^(\d{16})$/',trim($_POST["numTarjeta"]))) {

                $errores["Número"][]="Error!! Debe de indicar un número de tarjeta válido";
            }
        }

        if (isset($_POST["mesCad"])) {
            if (trim($_POST["mesCad"])=="") {

                $errores["Mes"][]="Error!! Debe de indicar un mes de la fecha de caducidad";

            }
            if (!(trim($_POST["mesCad"])>=1 && trim($_POST["mesCad"])<=12)) {

                $errores["Mes"][]="Error!! Debe de indicar un mes válido";

            }
        }

        if (isset($_POST["anCad"])) {
            if (trim($_POST["anCad"])=="") {

                $errores["Año"][]="Error!! Debe de indicar un mes de la fecha de caducidad";

            }
            if (!(trim($_POST["anCad"])>=23 && trim($_POST["anCad"])<=99)) {

                $errores["Año"][]="Error!! Debe de indicar un año válido";

            }
        }

        if (isset($_POST["CVC"])) {
            if (trim($_POST["CVC"])=="") {

                $errores["CVC"][]="Error!! Debe de indicar un CVC";

            }
            if (!preg_match('/^(\d{3})$/',trim($_POST["CVC"]))) {

                $errores["CVC"][]="Error!! Debe de indicar un CVC válido";

            }
        }



        if (!$errores) {
            if ($primerPago) {
                $auxID=create_reserva($servidor,$usuario,$contrasena,$bd,$datosReser);

                $para      = $datosCliente["correo"];
                $titulo    = 'Reserva';
                $mensaje   = 'Se ha realizado correctamente la reserva'.$datosAloja["nombre"]." para las fechas ".cambiarFormatoInputFecha($datosReser["fecha_entrada"],"d/m/Y")
                                .' al '.cambiarFormatoInputFecha($datosReser["fecha_salida"],"d/m/Y");
                $cabeceras = 'From: jgr292257@gmail.com' . "\r\n" .
                    'Reply-To: jgr292257@gmail.com' . "\r\n" .
                    'X-Mailer: PHP/' . phpversion();

                mail($para, $titulo, $mensaje, $cabeceras);

                

                crea_pago($servidor,$usuario,$contrasena,$bd,["metodo"=>"tarjeta","cantidad"=>$datosReser["pagado_reserva"],"id_reserva"=>$auxID,"fecha"=>$fechaActual]);

                $para      = $datosCliente["correo"];
                $titulo    = 'Pago Reserva ';
                $mensaje   = 'Se ha realizado correctamente un pago con cuantia de '.$datosReser["pagado_reserva"].'€ de la reserva de '.$datosAloja["nombre"];
                $cabeceras = 'From: jgr292257@gmail.com' . "\r\n" .
                'Reply-To: jgr292257@gmail.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();

                if(mail($para, $titulo, $mensaje, $cabeceras)){
                    echo "no";
                }

            }else{

                crea_pago($servidor,$usuario,$contrasena,$bd,["metodo"=>"tarjeta","cantidad"=>$prPago,"id_reserva"=>$dReserva["id_reserva"],"fecha"=>$fechaActual]);
                $dReserva["pagado_reserva"]=$dReserva["pagado_reserva"]+$prPago;
                update_reservas($servidor,$usuario,$contrasena,$bd,$dReserva);

                $para      = $datosCliente["correo"];
                $titulo    = 'Pago Reserva ';
                $mensaje   = 'Se ha realizado correctamente un pago con cuantia de '.$$datosReser["pagado_reserva"].'€ de la reserva de '.$datosAloja["nombre"];
                $cabeceras = 'From: jgr292257@gmail.com' . "\r\n" .
                'Reply-To: jgr292257@gmail.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();

                if(mail($para, $titulo, $mensaje, $cabeceras)){
                    echo "no";
                }
            }
            header("Location: /index.php");
            exit;
        }
    }
}




inicioCabecera("Pago Reserva");
cabecera();
finCabecera();

inicioCuerpo("Pago",true);
cuerpo($datosReser,$primerPago,$dReserva,$errores);
finCuerpo(true);

// **********************************************************
function cabecera(){
}

function cuerpo($datosReser,$primerPago,$dReserva,$errores){
?>
    <section id="cPago">

        <div id="errores">

            <?php
                if ($errores) { //mostrar los errores
                    echo "<div class='error'>";
                    foreach ($errores as $clave => $valor) {
                        foreach ($valor as $error)
                            echo "$clave => $error<br>" . PHP_EOL;
                    }
                    echo "</div>";
                }
                ?>

        </div>

         <form action='' method='post'>
            <h5>Tipo de Pago:</h5>
            <?php
            if ($primerPago) {
                $aMitadPrecio=$datosReser['precio_total']/2;
                echo" <input type='radio' id='customRadio2' name='pago' class='custom-control-input' value='completo'>
                <label class='custom-control-label' for='customRadio2'>Pago completo(<b>{$datosReser['precio_total']} € </b>)</label>
    
                <input type='radio' id='customRadio2' name='pago' class='custom-control-input' value='mitad'>
                <label class='custom-control-label' for='customRadio2'>Pago de la mitad( <b>$aMitadPrecio € </b>)</label>";
            }
            else{
                $restoPagar=$dReserva["precio_total"]-$dReserva["pagado_reserva"];

                echo" <input type='radio' id='customRadio2' name='pago' class='custom-control-input' value='pagoResto'>
                <label class='custom-control-label' for='customRadio2'>Resto a pagar(<b> $restoPagar € </b>)</label>";
            }

            ?>
            <div id='pagoTarjeta'>
            <?php
            if(isset($datosReser["online"])){
                if($datosReser["online"]==1){
                echo "<input type='text' class='form-control' id='inlineFormInputGroup' name='titTarjeta' placeholder='TITULAR DE LA TARJETA'>
                    <input type='text' class='form-control' id='inlineFormInputGroup' name='numTarjeta' placeholder='NUMERO DE LA TARJETA'>

                    <div id='cFechaCad'>
                        <label>Fecha Caducidad</label>
                        <input type='number' class='form-control' id='inlineFormInputGroup' name='mesCad' min='1' max='12' placeholder='MM'>
                        <input type='number' class='form-control' id='inlineFormInputGroup' name='anCad' min='23' max='99' placeholder='YY'>
                    </div>

                    <input type='number' class='form-control' id='inlineFormInputGroup' name='CVC' max='999' placeholder='CVC'>";
                }
            }else{
                    echo "<input type='text' class='form-control' id='inlineFormInputGroup' name='titTarjeta' placeholder='TITULAR DE LA TARJETA'>
                        <input type='text' class='form-control' id='inlineFormInputGroup' name='numTarjeta' placeholder='NUMERO DE LA TARJETA'>
    
                        <div id='cFechaCad'>
                            <label>Fecha Caducidad</label>
                            <input type='number' class='form-control' id='inlineFormInputGroup' name='mesCad' min='1' max='12' placeholder='MM'>
                            <input type='number' class='form-control' id='inlineFormInputGroup' name='anCad' min='23' max='99' placeholder='YY'>
                        </div>
    
                        <input type='number' class='form-control' id='inlineFormInputGroup' name='CVC' max='999' placeholder='CVC'>";
            }
            
            ?>
                <button type='submit' name='pagar' class='btn btn-success'>Pagar</button>
            </div>
            
        </form>
    </section>
<?php
}
