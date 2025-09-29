function borrar(Id, nombre_ruta) {
    if (confirm("¿Esta seguro de borrar el elemento?")) {
        location = nombre_ruta+"?ID="+Id;
    } // End if
    else{
        location = "index.php";
        return false;
    } // End else
} // End de la funcion de borrar


