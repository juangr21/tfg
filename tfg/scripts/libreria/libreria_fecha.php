<?php

/**
 * Estamos cambiando el formato de recoger la fecha de un campo date, con formato
 * AÑO/MES/DIA a un formato establecido.
 * 
 * @param $fecha ----> De tipo String. Estamos recibiendo una fecha
 * @param $formato ----> De tipo String. Estamos estableciendo formato fecha
 * 
 * @return String ----> Devolvemos la fecha establecida con el formato establecido
 * @return False ----> En caso de que la fecha no existe
 */
function cambiarFormatoInputFecha(string $fecha, string $formato):string|false{
    // Dividimos la fecha 
    $dividir_fecha = explode("-", $fecha);

    // Comprobamos si la fecha existe
    if (checkdate($dividir_fecha[1], $dividir_fecha[2], $dividir_fecha[0]) == true){
        return date($formato, strtotime($fecha));
    } // End if
    else{
        return false;
    } // End else
} // End del metodo cambiar formato fecha

/**
 * Funcion que comprueba si una fecah se ncuentra en un rango de dos fechas
 * @return bool
 */
function comprueba_fecha_rango(string $fechaInicio, string $fechaFinal, string $fechaComprobar):bool{
    if (($fechaComprobar >= $fechaInicio) && ($fechaComprobar <= $fechaFinal))
	   return true;
    else
        return false;
}

/**
 * Funcion para cambiar el formato fecha para insertar en la base de datos
 */
function cambiarFormatoAMysql(string $fecha):string{

    preg_match( '/([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{2,4})/', $fecha, $mifecha);

    $fechaCambiada=$mifecha[3]."-".$mifecha[2]."-".$mifecha[1];

    return $fechaCambiada;
}

