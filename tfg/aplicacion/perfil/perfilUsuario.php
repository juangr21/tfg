<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()) {
    paginaError("Debe de haber iniciado sesión para entrar en esta página");
    exit;
}
$datosCliente = busca_nick($servidor,$usuario,$contrasena,$bd,$acceso->getNick())->fetch_assoc();
$errores=[];

if (isset($_POST)) {
    if (isset($_POST["guardar"])) {

        if (isset($_POST["nombre"])) {
       
            if (trim($_POST["nombre"]) == ""){
                $errores["Nombre"][] = "Error!! Debes introducir un nombre";
            }
        } 
    
        $datosCliente["nombre"] = $_POST["nombre"];
        
    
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

        if (!$errores) {
            try {
                update_cliente($servidor,$usuario,$contrasena,$bd,$datosCliente);
                header("Location: /aplicacion/perfil/perfilUsuario.php");
            } catch (Exception $e) {
                $errores["Correo"][] = "Error!! Este correo ya esta dado de alta";
            }
        }
    
    
    }

    if (isset($_POST["cancelar"])) {
        header("Location: /index.php");
        exit;
    }
}


inicioCabecera("Perfil de Usuario");
cabecera();
finCabecera();

inicioCuerpo("Perfil",false);
cuerpo($datosCliente,$errores);
finCuerpo(true);

// **********************************************************
function cabecera(){
}

function cuerpo($datosCliente,$errores){
?>
    <section id="puDatosClientes">
        <h1>Datos del Perfil</h1>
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
        <form action="" method="post">
            <?php
             echo "<div class='mb-3 col'>
                <label for='nombre' class='col-sm-2 col-form-label'><b class='esp'>Nombre</b><b class='fr'>Nom complet</b><b class='ing'>Full Name</b></label>
                <div class='col-sm-10'>
                <input type='text' name='nombre' class='form-control-plaintext' id='nombre' value='{$datosCliente["nombre"]}'>
                </div>
             </div>";
             echo "<div class='mb-3 col'>
                <label for='direccion' class='col-sm-2 col-form-label'><b class='esp'>Dirección</b><b class='fr'>Adresse</b><b class='ing'>Address</b></label>
                <div class='col-sm-10'>
                <input type='text' name='direccion' class='form-control-plaintext' id='direccion' value='{$datosCliente["direccion"]}'>
                </div>
             </div>";
             echo "<div class='mb-3 col'>
                <label for='fecha_nac' class='col-sm-2 col-form-label'><b class='esp'>Fecha Nacimiento</b><b class='fr'>Date de Naissance</b><b class='ing'>Birthdate</b></label>
                <div class='col-sm-10'>
                <input type='date' name='fecha_nac' class='form-control-plaintext' id='fecha_nac' value='{$datosCliente["fecha_nac"]}'>
                </div>
             </div>";
             echo "<div class='mb-3 col'>
                <label for='dni' class='col-sm-2 col-form-label'><b class='esp'>DNI</b><b class='fr'>Identifiant</b><b class='ing'>ID</b></label>
                <div class='col-sm-10'>
                <input type='text' readonly name='dni' class='form-control-plaintext' id='dni' value='{$datosCliente["dni"]}'>
                </div>
            </div>";

            echo "<div class='mb-3 col'>
                <label for='correo' class='col-sm-2 col-form-label'><b class='esp'>Correo Electronico</b><b class='fr'>Courrier Électronique</b><b class='ing'>Email</b></label>
                <div class='col-sm-10'>
                <input type='email' name='correo' class='form-control-plaintext' id='correo' value='{$datosCliente["correo"]}'>
                </div>
            </div>";

            echo "<div class='mb-3 col'>
                <label for='tlf' class='col-sm-2 col-form-label'><b class='esp'>Teléfono</b><b class='fr'>Téléphone</b><b class='ing'>Phone</b></label>
                <div class='col-sm-10'>
                <input type='number' name='tlf' class='form-control-plaintext' id='tlf' value='{$datosCliente["telefono"]}'>
                </div>
            </div>";
            ?>
            <div id="puCbotones">
                <button type="submit" class="btn btn-success" name="guardar">Guardar</button>
                <button type="submit" class="btn btn-danger" name="cancelar">Cancelar</button>
            </div>
        </form>
       
    </section>
<?php
}
