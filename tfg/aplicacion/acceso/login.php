<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

$datos = [
    "nick" => "",
    "contrasena" => ""
];

$datosNuevoUsu=[
        "nick" => "",
        "contrasena" => "",
        "nombre"=>""
];

$datosMunicipio=[
        "nombre" => "",
        "codigo_postal"=>"",
        "provincia" => ""
];

$datosCliente=[
        "nombre" => "",
        "direccion" => "",
        "fecha_nac"=>"",
        "dni"=>"",
        "nick"=>"",
        "correo"=>"",
        "tlf"=>"",
        "id_municipio"=>"",
        "baja"=>"0"
];

$a=getdate();

$fechaActual=$a["year"]."-".$a["mon"]."-".$a["mday"];


$errores = [];

// Hacemos la validacion de datos del formulario
if (isset($_POST["iniciar"])) {

    // 1. Validamos los datos del Nick del Usuario
    if (isset($_POST["nick"])) {
        // Comprobamos si el cambio esta vacio o no
        if (trim($_POST["nick"]) == "")
            $errores["Nick"][] = "Error!! Debes Introducir un Nick. El Nick que has introducido esta vacio";
    } // End de la validacion de Nick

    $datos["nick"] = $_POST["nick"];

    // 2. Validamos los datos de la contraseña del Usuario
    if (isset($_POST["contra"])) {
        // Comprobamos si el cambio esta vacio o no
        if (trim($_POST["contra"]) == "")
            $errores["Contraseña"][] = "Error!! Debes Introducir una Contraseña. La Contraseña que has introducido esta vacio";
    } // End de la validacion de Contraseña

    $datos["contrasena"] = $_POST["contra"];

    // 3. Validamos si es un usuario valido o no
    if ($acl->esValido($datos["nick"], $datos["contrasena"])) {
        $acceso->registrarUsuario($datos["nick"], $acl->getNombre($acl->getCodUsuario($datos["nick"])), $acl->getPermisos($acl->getCodUsuario($datos["nick"])));
    } // End if de la validacion de usuario
    else {
        $errores["Usuario|Contrasena"][] = "Error!! El nick o la contraseña que has introducido no coinciden";
    } // End else

    // En caso de que no haya ningun error
    if (!$errores) {
        $url = "/index.php";
        if (isset($_SESSION["urlAnterior"])){
            $url = $_SESSION["urlAnterior"];
            unset($_SESSION["urlAnterior"]);
        } // End if 
        header("Location: ".$url);
        exit;
    } // End if de errores
} // End if de validacion de datos

/**
 * Validaciones para crear un nuevo usuario
 */
if (isset($_POST["crear"])) {

    
     if (isset($_POST["nick"])) {
       
        if (trim($_POST["nick"]) == "")
            $errores["Nick"][] = "Error!! Debes Introducir un Nick. El Nick que has introducido esta vacio";
    } 

    $datosNuevoUsu["nick"] = $_POST["nick"];
    $datosCliente["nick"]=  $_POST["nick"];


    if (isset($_POST["contra"])) {
       
        if (trim($_POST["contra"]) == ""){
            $errores["Contraseña"][] = "Error!! Debes Introducir una Contraseña. La Contraseña que has introducido esta vacio";
        }
        else if(trim($_POST["contra"])!=trim($_POST["contraRepe"])){
            $errores["Contraseña"][] = "Error!! Deben de coincidir las contraseñas";
        }
    } 

    $datosNuevoUsu["contrasena"] = $_POST["contra"];

    if (isset($_POST["nombre"])) {
       
        if (trim($_POST["nombre"]) == ""){
            $errores["Nombre"][] = "Error!! Debes introducir un nombre";
        }
    } 

    $datosNuevoUsu["nombre"] = $_POST["nombre"];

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

    $auxMuni=datos_municipio_nombre($servidor,$usuario,$contrasena,$bd,strtoupper($_POST["municipio"]))->fetch_assoc();

    $datosMunicipio["nombre"]=strtoupper($_POST["municipio"]);
    $datosMunicipio["codigo_postal"]=$_POST["codigoPostal"];
    $datosMunicipio["provincia"]= strtoupper($_POST["provincia"]);


    
    if ($acl->getCodUsuario($datosNuevoUsu["nick"])) {
        $errores["Usuario|Contrasena"][] = "Error!! El nick ya esta siendo utilizado";
    } 
    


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

            create_cliente($servidor,$usuario,$contrasena,$bd,$datosCliente);
        }catch( Exception $e){
            $errores["Correo/DNI"][]="Ya esta en uso este correo/DNI".$e;
            $auxBool=false;
        };

       if($auxBool){
            $acl->anadirUsuario($datosNuevoUsu["nombre"],$datosNuevoUsu["nick"],$datosNuevoUsu["contrasena"],2);
            $acceso->registrarUsuario($datosNuevoUsu["nick"], $acl->getNombre($acl->getCodUsuario($datosNuevoUsu["nick"])), $acl->getPermisos($acl->getCodUsuario($datosNuevoUsu["nick"])));
    
            $url = "/index.php";
            if (isset($_SESSION["urlAnterior"])){
                $url = $_SESSION["urlAnterior"];
                unset($_SESSION["urlAnterior"]);
            } // End if 
            header("Location: ".$url);
            exit;
        }
    } 
}

inicioCabecera("INICIAR SESION");
cabecera();
finCabecera();

inicioCuerpo("INICIAR SESION", false);
cuerpo($errores,$fechaActual);
finCuerpo(true);


// **********************************************************

function cabecera()
{
}


function cuerpo($errores,$fechaActual)
{

?> <section>
    </section>
    </div>
    <section id="contenido">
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
        <div id="cLabel">
            <label id="lLogin"><b class="esp">Iniciar Sesión</b><b class="fr">Commencer la Session</b><b class="ing">Log in</b></label>
            <label id="lResgistro" ><b class="esp">Registrarse</b><b class="fr">Enregistrement</b><b class="ing">Check in</b></label>
        </div>
        <h3 id="login">
            <form action="" method="post">
                <label for="nick">Usuario </label>
                <input type="text" name="nick" id="nick"><br>

                <label for="contra">Contraseña </label>
                <input type="password" name="contra" id="contra"><br>

                <button name="iniciar" id="bLogin">Entrar</button>
            </form>
        </h3>

        <h3 id="registro" style="display:none;">
            <form action="" method="post">
                <div>
                    <label for="nick"><b class="esp">Usuario</b><b class="fr">Utilisateur</b><b class="ing">User</b></label>
                    <input type="text" name="nick" id="nick"><br>

                    <label for="contraRepe"><b class="esp">Repite Contraseña</b><b class="fr">Répéter le Mot de Passe</b><b class="ing"> Repeat Password</b> </label>
                    <input type="password" name="contraRepe" id="contraRepe"><br>

                    <label for="nombre"><b class="esp">Nombre</b><b class="fr">Nom</b><b class="ing">Name</b></label>
                    <input type="text" name="nombre" id="nombre" required><br>

                    <label for="apellidos"><b class="esp">Apellidos</b><b class="fr">Noms de famille</b><b class="ing">Surnames</b></label>
                    <input type="text" name="apellidos" id="apellidos" required><br>

                    <label for="fecha_nac"><b class="esp">Fecha Nacimiento</b><b class="fr">Date de Naissance</b><b class="ing">Birth Date</b></label>
                    <input type="date" name="fecha_nac" id="fecha_nac" max ='<?php echo $fechaActual?>' required><br>

                    <label for="dni"><b class="esp">DNI</b><b class="fr">Identifiant</b><b class="ing">ID</b></label>
                    <input type="text" name="dni" id="dni" required><br>
                </div>
                <div>
                    <label for="contra"><b class="esp">Contraseña</b><b class="fr">Mot de Passe</b><b class="ing">Password</b></label>
                    <input type="password" name="contra" id="contra"><br>

                    <label for="direccion"><b class="esp">Dirección</b><b class="fr">Adresse</b><b class="ing">Address</b></label>
                    <input type="text" name="direccion" id="direccion"><br>

                    <label for="municpio"><b class="esp">Municipio</b><b class="fr">Municipalité</b><b class="ing">Municipality</b></label>
                    <input type="text" name="municipio" id="municipio" required><br>

                    <label for="codigoPostal"><b class="esp">Código Postal</b><b class="fr">Code Postal</b><b class="ing">Postal Code</b></label>
                    <input type="number" name="codigoPostal" id="codigoPostal" required><br>

                    <label for="provincia"><b class="esp">Provincia</b><b class="fr">Province</b><b class="ing">Province</b></label>
                    <input type="text" name="provincia" id="provincia" required><br>

                    

                    <label for="contra"><b class="esp">Correo Electrónico</b><b class="fr">Courrier électronique</b><b class="ing">E-mail</b></label>
                    <input type="email" name="correo" id="correo" required><br>

                    <label for="tlf"><b class="esp">Teléfono</b><b class="fr">Téléphone</b><b class="ing">Phone</b></label>
                    <input type="number" name="tlf" id="tlf"><br>
                </div>
                <button name="crear" id="bLogin">Crear</button>
            </form>
        </h3>
    </section>
<?php

}
