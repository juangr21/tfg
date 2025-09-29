<?php
define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);


spl_autoload_register(function ($clase) {
    // Cargamos todos los archivos de la ruta SCRIPTS/CLASES/
    $ruta = RUTABASE . "/scripts/clases/";
    $fichero = $ruta . "$clase.php";

    // Comprobamos de que si existe el fichero
    if (file_exists($fichero)) {
        require_once($fichero);
        return;
    }
});

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include(RUTABASE."/scripts/libreria/libreria_fecha.php");
include(RUTABASE."/aplicacion/config/acceso_bd.php");

// Vamos a iniciar la sesion de la cabecera
session_start();
$acceso = new Acceso();

$acl = new ACLBaseDatos($servidor, $usuario, $contrasena, $bd);
