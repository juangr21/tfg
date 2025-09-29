<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()||($acceso->puedePermiso(1))) {
    paginaError("Para entrar a esta página se necesita ser trabajador");
    exit;
    
}

$datosReservas=$_SESSION["datosReservas"];


$clientes=clientes($servidor,$usuario,$contrasena,$bd);
$alojamientos=alojamientos($servidor,$usuario,$contrasena,$bd);
$alojamientos2=alojamientos($servidor,$usuario,$contrasena,$bd);
$datosCliente=["nombre"=>"","direccion"=>"","fecha_nac"=>"","dni"=>"","nick"=>"","correo"=>"","tlf"=>"","id_municipio"=>"","baja"=>0];

$fechaActual=date('Y-m-d',strtotime("+1 day"));
$fechaH=date('Y-m-d',strtotime('now'));

$errores=[];

if (isset($_POST)) {
    if(isset($_POST["cComprobar"])){
        if (isset($_POST["nombre"])) {
       
            if (trim($_POST["nombre"]) == ""){
                $errores["Nombre"][] = "Error!! Debes introducir un nombre";
            }
        } 
    
        if (isset($_POST["apellidos"])) {
           
            if (trim($_POST["apellidos"]) == ""){
                $errores["apellidos"][] = "Error!! Debes introducir apellidos";
            }
        }
        
        $datosCliente["nombre"]="{$_POST['nombre']} {$_POST['apellidos']}";
    
        if (isset($_POST["fecha_nac"])) {
           
            if (trim($_POST["fecha_nac"]) == ""){
                $errores["Fecha Nacimiento"][] = "Error!! Debes introducir una fecha";
            } 
            $auxFecha = new DateTime($_POST["fecha_nac"]);
            $fechaHoy= new DateTime("now");
            if($auxFecha>=$fechaHoy){
                $errores["Fecha Nacimiento"][] = "Error!! Debes introducir una fecha correcta";
            }
        }
    
        $datosCliente["fecha_nac"]=$_POST["fecha_nac"];
    
        if (isset($_POST["direccion"])) {
           
            if (trim($_POST["direccion"]) == ""){
                $errores["Direccion"][] = "Error!! Debes introducir una dirección";
            }
        }
    
        $datosCliente["direccion"]=$_POST["direccion"];
    
        if (isset($_POST["dni"])) {
           
            if (trim($_POST["dni"]) == ""){
                $errores["DNI"][] = "Error!! Debes introducir un DNI";
            } 
            if(!preg_match('/^(\d{8})([A-Za-z])$/',strtoupper($_POST["dni"]))){
                $errores["DNI"][] = "Error!! Debes introducir un DNI correcto";
            }
        }
    
        $datosCliente["dni"]=$_POST["dni"];
    
        if (isset($_POST["correo"])) {
           
            if (trim($_POST["correo"]) == ""){
                $errores["Email"][] = "Error!! Debes introducir un Email";
            } 
            if(!filter_var($_POST["correo"], FILTER_VALIDATE_EMAIL)){
                $errores["Email"][] = "Error!! Debes introducir un email correcto";
            }
        }
    
        $datosCliente["correo"]=$_POST["correo"];
    
        if (isset($_POST["tlf"])) {
           
            if (trim($_POST["tlf"]) == ""){
                $errores["Teléfono"][] = "Error!! Debes introducir un Teléfono";
            } 
        }
    
        $datosCliente["tlf"]=$_POST["tlf"];
    
        if (isset($_POST["municipio"])) {
           
            if (trim($_POST["municipio"]) == ""){
                $errores["Municipio"][] = "Error!! Debes introducir un Municipio";
            } 
        }
    
        if (isset($_POST["provincia"])) {
           
            if (trim($_POST["provincia"]) == ""){
                $errores["Provincia"][] = "Error!! Debes introducir una Provincia";
            } 
        }
    
        if (isset($_POST["codigoPostal"])) {
           
            if (trim($_POST["codigoPostal"]) == ""){
                $errores["codigoPostal"][] = "Error!! Debes introducir un código postal";
            } 
        }

        if (isset($_POST["fechaEntradaN"])) {
            $datosReservas["fecha_entrada"]=$_POST["fechaEntradaN"];
        }else{
            $errores["Fecha Entrada"][] = "Error!! Debes seleccionar una fecha de Entrada";
        }

        if (isset($_POST["fechaSalidaN"])) {
            $datosReservas["fecha_salida"]=$_POST["fechaSalidaN"];
        }else{
            $errores["Fecha Salida"][] = "Error!! Debes seleccionar una fecha de salida";
        }
    
        $auxMuni=datos_municipio_nombre($servidor,$usuario,$contrasena,$bd,strtoupper($_POST["municipio"]))->fetch_assoc();
    
        $datosMunicipio["nombre"]=strtoupper($_POST["municipio"]);
        $datosMunicipio["codigo_postal"]=$_POST["codigoPostal"];
        $datosMunicipio["provincia"]= strtoupper($_POST["provincia"]);
    
        
    
    
        // En caso de que no haya ningun error
        if (!$errores) {
            $auxBool=true;
            try{
    
                if (!$auxMuni) {
                    create_municipio($servidor,$usuario,$contrasena,$bd,$datosMunicipio);
                    $aMuni= datos_municipio_nombre($servidor,$usuario,$contrasena,$bd,$datosMunicipio["nombre"])->fetch_assoc();
                    $datosCliente["id_municipio"]=$aMuni["id_municipio"];
                    
                }else{
                    $datosCliente["id_municipio"]=$auxMuni["id_municipio"];
                }
    
                $id_clienteNuevo=create_cliente($servidor,$usuario,$contrasena,$bd,$datosCliente);
                $datosReservas["id_cliente"]=$id_clienteNuevo;
            }catch( Exception $e){
                $errores["Correo/DNI"][]="Ya esta en uso este correo/DNI";
                $auxBool=false;
            };
    
            if ($auxBool) {
                $_SESSION["datosReservas"]=$datosReservas;
                header("Location: /aplicacion/reservas/reserva.php");
                exit;
            }
        } 
    }

    if (isset($_POST["Comprobar"])) {
        if (isset($_POST["cliente"])) {
            $datosReservas["id_cliente"]=$_POST["cliente"];
        }else{
            $errores["Cliente"][] = "Error!! Debes seleccionar un cliente";
        }

        if (isset($_POST["fechaEntrada"])) {
            $datosReservas["fecha_entrada"]=$_POST["fechaEntrada"];
        }else{
            $errores["Fecha Entrada"][] = "Error!! Debes seleccionar una fecha de Entrada";
        }

        if (isset($_POST["fechaSalida"])) {
            $datosReservas["fecha_salida"]=$_POST["fechaSalida"];
        }else{
            $errores["Fecha Salida"][] = "Error!! Debes seleccionar una fecha de salida";
        }

        if (isset($_POST["alojamientosE"])) {
            $datosReservas["id_alojamiento"]=$_POST["alojamientosE"];
        }else{
            $errores["alojamiento"][] = "Error!! Debes seleccionar un alojamiento";
        }

        if (!$errores) {
            $datosReservas["online"]=0;
            $_SESSION["datosReservas"]=$datosReservas;
            header("Location: /aplicacion/reservas/reserva.php");
            exit;
        }
    }
}




inicioCabecera("Nueva Reserva");
cabecera();
finCabecera();

inicioCuerpo("Reserva",false);
cuerpo($clientes,$alojamientos,$fechaActual,$fechaH,$alojamientos2,$errores);
finCuerpo(true);

// **********************************************************
function cabecera(){
}

function cuerpo($clientes,$alojamientos,$fechaActual,$fechaH,$alojamientos2,$errores){
?>
   <section id="nrContenido">
    <label id="btnCexistente">Cliente Existente</label>
    <label id="btnNcliente">Nuevo Cliente</label>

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

    <form action="" method="post" id="nrClienteExiste">
        <select name="cliente" id="">
                <?php
                while($auxC=$clientes->fetch_assoc()){
                    if($auxC['baja']!=1){
                        echo "<option value='{$auxC['id_cliente']}'>{$auxC['nombre']}</option>";
                    }
                }

                ?>
        </select>
        
        <label for="fechaEntrada"><b >Fecha Entrada</b></label>
        <input type="date" name="fechaEntrada" id="fechaEntrada" min='<?php echo $fechaActual?>'required><br>

        <label for="fechaSalida"><b>Fecha Salida</b></label>
        <input type="date" name="fechaSalida" id="fechaSalida" min='<?php echo $fechaActual?>'required><br>

        <select name="alojamientosE" id="">
                <?php
                while($auxA=$alojamientos->fetch_assoc()){
                    if($auxA['baja']!=1){
                        echo "<option value='{$auxA['id_alojamiento']}'>{$auxA['nombre']}</option>";
                    }
                }
                ?>
        </select>    
        
        <button type='submit' class='btn btn-success' name='Comprobar'>Comprobar</button>
    </form>

    <form action="" method="post" id="nrNuevoCliente" style="display: none;">
        <h3>Nuevo Cliente</h3>
        <div id="nrNuevo">
            <label for="nombre"><b>Nombre</b></label>
            <input type="text" name="nombre" id="nombre" required>

            <label for="apellidos"><b>Apellidos</b></label>
            <input type="text" name="apellidos" id="apellidos" required>

            <label for="fecha_nac"><b>Fecha Nacimiento</b></label>
            <input type="date" name="fecha_nac" id="fecha_nac" max ='<?php echo $fechaH?>' required>

            <label for="dni"><b>DNI</b></label>
            <input type="text" name="dni" id="dni" required>

            <label for="direccion"><b>Dirección</b></label>
            <input type="text" name="direccion" id="direccion">

            <label for="municpio"><b>Municipio</b></label>
            <input type="text" name="municipio" id="municipio" required>

            <label for="codigoPostal"><b>Código Postal</b></label>
            <input type="number" name="codigoPostal" id="codigoPostal" required>

            <label for="provincia"><b>Provincia</b></label>
            <input type="text" name="provincia" id="provincia" required>

            <label for="contra"><b>Correo Electrónico</b></label>
            <input type="email" name="correo" id="correo" required>

            <label for="tlf"><b>Teléfono</b></label>
            <input type="number" name="tlf" id="tlf">

        </div>

        <h3>Fechas</h3>
        <label for="fechaEntradaN"><b>Fecha Entrada</b></label>
        <input type="date" name="fechaEntradaN" id="fechaEntrada" min='<?php echo $fechaActual?>'required><br>

        <label for="fechaSalida"><b>Fecha Salida</b></label>
        <input type="date" name="fechaSalidaN" id="fechaSalida" min='<?php echo $fechaActual?>'required><br>

        <h3>Alojamiento</h3>
        <select name="alojamientosN" id="ssAloja">
                <?php
                
                while($auxAl=$alojamientos2->fetch_assoc()){
                    if($auxAl['baja']==0){
                        echo "<option value='{$auxAl['id_alojamiento']}'>{$auxAl['nombre']}</option>";
                    }
                }

                ?>
        </select> 

        <button type='submit' class='btn btn-success' name='cComprobar'>Crear y Comprobar</button>

    </form>

   </section>
<?php
}
