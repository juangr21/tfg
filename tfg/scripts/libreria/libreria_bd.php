<?php

/**
 * ------------------------------------------------
 * -- Funciones para la tabla Clientes
 * ------------------------------------------------
 */



/**
 * Funcion que saca todos los datos de la tabla clientes
 */
function clientes($servidor, $usuario, $contra, $bd): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $sql = "SELECT * from clientes";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}




/**
 * Funcion que añade datos a la tabla clientes
 */
function create_cliente($servidor, $usuario, $contra, $bd, $arrayDatos): int|bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["nombre"]);
    $conexion->escape_string($arrayDatos["direccion"]);
    $conexion->escape_string($arrayDatos["fecha_nac"]);
    $conexion->escape_string($arrayDatos["dni"]);
    $conexion->escape_string($arrayDatos["nick"]);
    $conexion->escape_string($arrayDatos["correo"]);
    $conexion->escape_string($arrayDatos["tlf"]);
    $conexion->escape_string($arrayDatos["id_municipio"]);
    $conexion->escape_string($arrayDatos["baja"]);

    $sql = "INSERT INTO clientes(nombre, direccion, fecha_nac, dni, nick, correo,telefono,id_municipio,baja) VALUES
                                                             ('{$arrayDatos["nombre"]}', '{$arrayDatos["direccion"]}', '{$arrayDatos["fecha_nac"]}', '{$arrayDatos["dni"]}', '{$arrayDatos["nick"]}', '{$arrayDatos["correo"]}', '{$arrayDatos["tlf"]}', '{$arrayDatos["id_municipio"]}', '{$arrayDatos["baja"]}')";



    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $conexion->insert_id;
    }
}


/**
 * Funcion que actualiza los datos de un cliente
 */
function update_cliente($servidor, $usuario, $contra, $bd, $arrayDatos): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_cliente"]);
    $conexion->escape_string($arrayDatos["nombre"]);
    $conexion->escape_string($arrayDatos["direccion"]);
    $conexion->escape_string($arrayDatos["fecha_nac"]);
    $conexion->escape_string($arrayDatos["nick"]);
    $conexion->escape_string($arrayDatos["correo"]);
    $conexion->escape_string($arrayDatos["tlf"]);
    $conexion->escape_string($arrayDatos["id_municipio"]);
    $conexion->escape_string($arrayDatos["baja"]);

    $sql = "UPDATE clientes SET nombre='{$arrayDatos["nombre"]}', direccion ='{$arrayDatos["direccion"]}' , fecha_nac='{$arrayDatos["fecha_nac"]}', 
                                                    nick='{$arrayDatos["nick"]}', correo='{$arrayDatos["correo"]}',
                                                    telefono='{$arrayDatos["tlf"]}',id_municipio='{$arrayDatos["id_municipio"]}',baja='{$arrayDatos["baja"]}'
                                                    WHERE id_cliente='{$arrayDatos["id_cliente"]}'";



    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que da de baja a un cliente
 */
function baja_cliente($servidor, $usuario, $contra, $bd, $idCliente): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($idCliente);

    $sql = "UPDATE clientes SET baja='true' WHERE id_cliente='$idCliente'";

    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que saca un cliente segun su nick
 */

function busca_nick($servidor, $usuario, $contra, $bd, $nick){

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($nick);

    $sql = "SELECT * from clientes where nick='$nick'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca un cliente segun su nombre
 */

 function busca_nombre($servidor, $usuario, $contra, $bd, $nombre){

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($nombre);

    $sql = "SELECT * from clientes where nombre='$nombre'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca un cliente segun su nombre
 */

 function busca_id($servidor, $usuario, $contra, $bd, $id){

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id);

    $sql = "SELECT * from clientes where id_cliente ='$id'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}


/**
 * ---------------------------------------------------------
 * ---- Funciones para la tabla Alojamientos
 * ---------------------------------------------------------
 */

/**
 * Funcion que saca todos los datos de la tabla alojamientos
 */
function alojamientos($servidor, $usuario, $contra, $bd): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $sql = "SELECT * from alojamientos";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca todos los datos de un alojamiento
 */
function alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $sql = "SELECT * from alojamientos WHERE id_alojamiento = '$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}
/**
 * Funcion que añade datos a la tabla alojamiento
 */
function create_alojamiento($servidor, $usuario, $contra, $bd, $arrayDatos): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["nombre"]);
    $conexion->escape_string($arrayDatos["ubicacion"]);
    $conexion->escape_string($arrayDatos["num_banos"]);
    $conexion->escape_string($arrayDatos["num_hab"]);
    $conexion->escape_string($arrayDatos["num_personas"]);
    $conexion->escape_string($arrayDatos["num_registro"]);
    $conexion->escape_string($arrayDatos["id_municipio"]);
    $conexion->escape_string($arrayDatos["fecha_alta"]);
    $conexion->escape_string($arrayDatos["IVA"]);
    $conexion->escape_string($arrayDatos["baja"]);

    $sql = "INSERT INTO alojamientos(nombre, ubicacion, num_baños, num_hab, num_personas, num_personas, num_registro, id_municipio, fecha_alta, IVA, baja) VALUES
                                                             ('{$arrayDatos["nombre"]}', '{$arrayDatos["ubicacion"]}', '{$arrayDatos["num_banos"]}', '{$arrayDatos["num_hab"]}', 
                                                             '{$arrayDatos["num_personas"]}', '{$arrayDatos["num_registro"]}', '{$arrayDatos["id_municipio"]}', '{$arrayDatos["fecha_alta"]}', 
                                                             '{$arrayDatos["IVA"]}', '{$arrayDatos["baja"]}')";



    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que actualiza los datos de un alojamiento
 */
function update_alojamiento($servidor, $usuario, $contra, $bd, $arrayDatos): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["nombre"]);
    $conexion->escape_string($arrayDatos["ubicacion"]);
    $conexion->escape_string($arrayDatos["num_banos"]);
    $conexion->escape_string($arrayDatos["num_hab"]);
    $conexion->escape_string($arrayDatos["num_personas"]);
    $conexion->escape_string($arrayDatos["num_registro"]);
    $conexion->escape_string($arrayDatos["id_municipio"]);
    $conexion->escape_string($arrayDatos["fecha_alta"]);
    $conexion->escape_string($arrayDatos["IVA"]);
    $conexion->escape_string($arrayDatos["baja"]);

    $sql = "UPDATE alojamientos SET nombre='{$arrayDatos["nombre"]}',  ubicacion='{$arrayDatos["ubicacion"]}' , num_baños='{$arrayDatos["num_banos"]}', 
                                                    num_hab='{$arrayDatos["num_hab"]}', num_personas='{$arrayDatos["num_personas"]}', num_registro='{$arrayDatos["num_registro"]}',
                                                    id_municipio='{$arrayDatos["id_municipio"]}',fecha_alta='{$arrayDatos["fecha_alta"]}',IVA='{$arrayDatos["IVA"]}',baja='{$arrayDatos["baja"]}'
                                                    WHERE id_cliente='{$arrayDatos["id_cliente"]}'";



    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que da de baja a un alojamiento
 */
function baja_alojamiento($servidor, $usuario, $contra, $bd, $idAlojamiento): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($idAlojamiento);

    $sql = "UPDATE alojamientos SET baja='true' WHERE id_alojamiento='$idAlojamiento'";

    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que actualiza el IVA en un alojamiento
 */
function act_IVA_alojamiento($servidor, $usuario, $contra, $bd, $arrayDatos): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["IVA"]);

    $sql = "UPDATE alojamientos SET IVA='{$arrayDatos["IVA"]}' WHERE id_alojamiento='{$arrayDatos["id_alojamiento"]}'";

    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * ----------------------------------------
 * -- Funciones para la tabla Reservas
 * ----------------------------------------
 */

/**
 * Funcion que saca todos los datos de las reservas
 */
function reservas($servidor, $usuario, $contra, $bd): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $sql = "SELECT * from reservas";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca todas las reservas de un alojamiento
 */
function reservas_alojamientos($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);
    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT * from reservas WHERE id_alojamiento='$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca todas las reservas de un alojamiento
 */
function reservas_clientes($servidor, $usuario, $contra, $bd,$id_cliente): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);
    $conexion->escape_string($id_cliente);

    $sql = "SELECT * from reservas WHERE id_cliente='$id_cliente'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que saca todos los datos de una reserva
 */
function datos_reserva($servidor, $usuario, $contra, $bd,$id_reserva): mysqli_result|false
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);
    $conexion->escape_string($id_reserva);

    $sql = "SELECT * from reservas WHERE id_reserva='$id_reserva'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

/**
 * Funcion que añade datos a la tabla reservas
 */
function create_reserva($servidor, $usuario, $contra, $bd, $arrayDatos): int|string|bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_cliente"]);
    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["fecha_entrada"]);
    $conexion->escape_string($arrayDatos["fecha_salida"]);
    $conexion->escape_string($arrayDatos["IVA_reserva"]);
    $conexion->escape_string($arrayDatos["precio_bruto"]);
    $conexion->escape_string($arrayDatos["precio_total"]);
    $conexion->escape_string($arrayDatos["pagado_reserva"]);
    $conexion->escape_string($arrayDatos["online"]);
    

    $sql = "INSERT INTO reservas(id_cliente, id_alojamiento, fecha_entrada, fecha_salida, IVA_reserva, precio_bruto, precio_total, pagado_reserva, online,cancelada) VALUES
                                                             ('{$arrayDatos["id_cliente"]}', '{$arrayDatos["id_alojamiento"]}', '{$arrayDatos["fecha_entrada"]}', '{$arrayDatos["fecha_salida"]}', 
                                                             '{$arrayDatos["IVA_reserva"]}', '{$arrayDatos["precio_bruto"]}', '{$arrayDatos["precio_total"]}', '{$arrayDatos["pagado_reserva"]}', 
                                                             '{$arrayDatos["online"]}', '0')";



    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $conexion->insert_id;
    }
}


/**
 * Funcion que actualiza los datos de un alojamiento
 */
function update_reservas($servidor, $usuario, $contra, $bd, $arrayDatos): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_reserva"]);
    $conexion->escape_string($arrayDatos["id_cliente"]);
    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["fecha_entrada"]);
    $conexion->escape_string($arrayDatos["fecha_salida"]);
    $conexion->escape_string($arrayDatos["IVA_reserva"]);
    $conexion->escape_string($arrayDatos["precio_bruto"]);
    $conexion->escape_string($arrayDatos["precio_total"]);
    $conexion->escape_string($arrayDatos["pagado_reserva"]);
    $conexion->escape_string($arrayDatos["online"]);

    $sql = "UPDATE reservas SET id_cliente='{$arrayDatos["id_cliente"]}',  id_alojamiento='{$arrayDatos["id_alojamiento"]}' , fecha_entrada='{$arrayDatos["fecha_entrada"]}', 
                                                    fecha_salida='{$arrayDatos["fecha_salida"]}', IVA_reserva='{$arrayDatos["IVA_reserva"]}', precio_bruto='{$arrayDatos["precio_bruto"]}',
                                                    precio_total='{$arrayDatos["precio_total"]}',pagado_reserva='{$arrayDatos["pagado_reserva"]}',online='{$arrayDatos["online"]}',cancelada='0'
                                                    WHERE id_reserva='{$arrayDatos["id_reserva"]}'";
    $resultado = $conexion->query($sql);

     if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * Funcion que cancela una reserva
 */
function cancela_reserva($servidor, $usuario, $contra, $bd, $idReserva): bool
{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($idReserva);

    $sql = "UPDATE reservas SET cancelada=1 WHERE id_reserva='$idReserva'";

    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * ----------------------------------------
 * -- Funciones para la tabla Municipios
 * ----------------------------------------
 */

 /**
  * Funcion que saca todos los municipios
  */
 function municipios($servidor, $usuario, $contra, $bd): mysqli_result|false{
 
     $conexion = new mysqli($servidor, $usuario, $contra, $bd);
 
     $sql = "SELECT * from municipios";
 
 
     $resultado = $conexion->query($sql);
 
     if (is_null($resultado)) {
         return false;
     } else {
         return $resultado;
     }
 }

 /**
  * Funcion que saca todos los datos de un municipio por id 
  */
 function datos_municipio($servidor, $usuario, $contra, $bd,$idMunicipio): mysqli_result|false{
 
     $conexion = new mysqli($servidor, $usuario, $contra, $bd);

     $conexion->escape_string($idMunicipio);
 
     $sql = "SELECT * from municipios WHERE id_municipio='$idMunicipio'";
 
 
     $resultado = $conexion->query($sql);
 
     if (is_null($resultado)) {
         return false;
     } else {
         return $resultado;
     }
 }

 /**
  * Funcion que saca todos los datos de un municipio por nombre
  */
  function datos_municipio_nombre($servidor, $usuario, $contra, $bd,$nombreMuni): mysqli_result|false{
 
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($nombreMuni);

    $sql = "SELECT * from municipios WHERE nombre='$nombreMuni'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function create_municipio($servidor, $usuario, $contra, $bd,$datosMunicipio): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($datosMunicipio['nombre']);
    $conexion->escape_string($datosMunicipio['codigo_postal']);
    $conexion->escape_string($datosMunicipio['provincia']);

    $sql = "INSERT INTO municipios(nombre,cod_postal,provincia) values (
                                                  '{$datosMunicipio['nombre']}','{$datosMunicipio['codigo_postal']}','{$datosMunicipio['provincia']}')";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

 /**
 * ----------------------------------------
 * -- Funciones para la tabla Pagos
 * ----------------------------------------
 */

 
 /**
  * Funcion que muestra todos los pagos de una reserva
  */
  function pagos_reserva($servidor, $usuario, $contra, $bd,$id_reserva): mysqli_result|false{
  
      $conexion = new mysqli($servidor, $usuario, $contra, $bd);

      $conexion->escape_string($id_reserva);
  
      $sql = "SELECT * from pagos where id_reserva='$id_reserva'";
  
  
      $resultado = $conexion->query($sql);
  
      if (is_null($resultado)) {
          return false;
      } else {
          return $resultado;
      }
  }

  /**
   * Funcion que crea un pago para una reserva
   */
  function crea_pago($servidor, $usuario, $contra, $bd,$datosPagos): bool{
  
      $conexion = new mysqli($servidor, $usuario, $contra, $bd);

      $conexion->escape_string($datosPagos['metodo']);
      $conexion->escape_string($datosPagos['cantidad']);
      $conexion->escape_string($datosPagos['id_reserva']);
      $conexion->escape_string($datosPagos['fecha']);
  
      $sql = "INSERT INTO pagos(metodo,cantidad,id_reserva,fecha) values (
                                                    '{$datosPagos['metodo']}','{$datosPagos['cantidad']}','{$datosPagos['id_reserva']}','{$datosPagos['fecha']}')";
  
  
      $resultado = $conexion->query($sql);
  
      if (is_null($resultado)) {
          return false;
      } else {
          return $resultado;
      }
  }


  /**
   * --------------------------------------------------------
   * ----- Funciones para la tabla Comentarios
   * --------------------------------------------------------
   */

function comentarios($servidor, $usuario, $contra, $bd): mysqli_result|false{
  
      $conexion = new mysqli($servidor, $usuario, $contra, $bd);
  
      $sql = "SELECT * FROM comentarios";
  
  
      $resultado = $conexion->query($sql);
  
      if (is_null($resultado)) {
          return false;
      } else {
          return $resultado;
      }
}

function comentarios_alojamientos($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT c.*, cl.nombre as nombre_cliente FROM comentarios c INNER JOIN clientes cl WHERE id_alojamiento='$id_alojamiento' AND c.id_cliente=cl.id_cliente";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function valoracion_media($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT round(sum(valoracion)/count(*),0) as valor_medio FROM comentarios WHERE id_alojamiento='$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function comentario($servidor, $usuario, $contra, $bd, $idComentario): mysqli_result|false{
  
      $conexion = new mysqli($servidor, $usuario, $contra, $bd);
  
      $sql = "SELECT * FROM comentarios WHERE id_comentario = $idComentario";
  
  
      $resultado = $conexion->query($sql);
  
      if (is_null($resultado)) {
          return false;
      } else {
          return $resultado;
      }
}


function update_comentario($servidor, $usuario, $contra, $bd, $arrayDatos): bool{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_comentario"]);
    $conexion->escape_string($arrayDatos["comentario"]);
    $conexion->escape_string($arrayDatos["valoracion"]);


    $sql = "UPDATE comentarios SET comentario='{$arrayDatos["comentario"]}',valoracion='{$arrayDatos["valoracion"]}'
                                                    WHERE id_comentario='{$arrayDatos["id_comentario"]}'";
    $resultado = $conexion->query($sql);

     if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function crea_comentario($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
      $conexion = new mysqli($servidor, $usuario, $contra, $bd);

      $conexion->escape_string($arrayDatos["id_alojamiento"]);
      $conexion->escape_string($arrayDatos["id_cliente"]);
      $conexion->escape_string($arrayDatos["comentario"]);
      $conexion->escape_string($arrayDatos["valoracion"]);
  
      $sql = "INSERT INTO comentarios(id_alojamiento,id_cliente,comentario,valoracion) values (
                                                    '{$arrayDatos["id_alojamiento"]}','{$arrayDatos["id_cliente"]}','{$arrayDatos["comentario"]}','{$arrayDatos["valoracion"]}')";
  
  
      $resultado = $conexion->query($sql);
  
      if (is_null($resultado)) {
          return false;
      } else {
          return true;
      }
}


function borra_comentario($servidor, $usuario, $contra, $bd, $id_comentario): bool{

    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_comentario);

    $sql = "UPDATE comentarios SET borrado='true' WHERE id_comentario='$id_comentario'";

    $resultado = $conexion->query($sql);

     if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}



/**
 * ---------------------------------------------
 * --- Funciones para la tablas Fotos
 * ---------------------------------------------
 */
function fotos_alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT * FROM fotos WHERE id_alojamiento = '$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function foto_destacada_alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT * FROM fotos WHERE id_alojamiento = '$id_alojamiento' AND destacada='1'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function anade_foto($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["archivo"]);
    $conexion->escape_string($arrayDatos["descripcion"]);
    $conexion->escape_string($arrayDatos["destacada"]);

    $sql = "INSERT INTO fotos(id_alojamiento,archivo,descripcion,destacada) values (
                                                  '{$arrayDatos["id_alojamiento"]}','{$arrayDatos["archivo"]}','{$arrayDatos["descripcion"]}','{$arrayDatos["destacada"]}')";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}


function actualiza_foto($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_foto"]);
    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["archivo"]);
    $conexion->escape_string($arrayDatos["descripcion"]);
    $conexion->escape_string($arrayDatos["destacada"]);

    $sql = "UPDATE fotos SET id_alojamiento ='{$arrayDatos["id_alojamiento"]}', archivo = '{$arrayDatos["archivo"]}', 
                                            descripcion = '{$arrayDatos["descripcion"]}', destacada = '{$arrayDatos["destacada"]}' 
                                            WHERE id_foto='{$arrayDatos["id_foto"]}'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function borra_foto($servidor, $usuario, $contra, $bd,$id_foto): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_foto);

    $sql = "DELETE FROM fotos WHERE id_foto='$id_foto'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

/**
 * ------------------------------------------------
 * ----- Funciones para la tabla Precios
 * ------------------------------------------------
 */

function precios_alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT * FROM precios WHERE id_alojamiento = '$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function anade_precio($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["precio_dia"]);
    $conexion->escape_string($arrayDatos["fecha_empieza"]);
    $conexion->escape_string($arrayDatos["fecha_termina"]);

    $sql = "INSERT INTO precios(id_alojamiento,precio_dia,fecha_empieza,fecha_termina) values (
                                                  '{$arrayDatos["id_alojamiento"]}','{$arrayDatos["precio_dia"]}','{$arrayDatos["fecha_empieza"]}','{$arrayDatos["fecha_termina"]}')";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function actualiza_precios($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_precio"]);
    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["precio_dia"]);
    $conexion->escape_string($arrayDatos["fecha_empieza"]);
    $conexion->escape_string($arrayDatos["fecha_termina"]);

    $sql = "UPDATE precios SET id_alojamiento ='{$arrayDatos["id_alojamiento"]}', precio_dia = '{$arrayDatos["precio_dia"]}',
                                                 fecha_empieza = '{$arrayDatos["fecha_empieza"]}', fecha_termina = '{$arrayDatos["fecha_termina"]}' 
                                                 WHERE id_precio = '{$arrayDatos["id_precio"]}'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function borra_precio($servidor, $usuario, $contra, $bd,$id_precio): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_precio);

    $sql = "DELETE FROM precios WHERE id_precio='$id_precio'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function precio_medio_alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT round(SUM(precio_dia)/COUNT(*),2) AS precio_medio FROM precios WHERE id_alojamiento = '$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

;

/**
 * ----------------------------------------------------------
 * ------ Funciones para la tabla Disponibilidad
 * ----------------------------------------------------------
 */

 function disponibilidad_alojamiento($servidor, $usuario, $contra, $bd,$id_alojamiento): mysqli_result|false{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_alojamiento);

    $sql = "SELECT * FROM disponibilidad WHERE id_alojamiento = '$id_alojamiento'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return $resultado;
    }
}

function anade_disponibilidad($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["fecha_empieza"]);
    $conexion->escape_string($arrayDatos["fecha_termina"]);
    $conexion->escape_string($arrayDatos["cerrado"]);

    $sql = "INSERT INTO disponibilidad(id_alojamiento,fecha_empieza,fecha_termina,cerrado) values (
                                                  '{$arrayDatos["id_alojamiento"]}','{$arrayDatos["fecha_empieza"]}','{$arrayDatos["fecha_termina"]}','{$arrayDatos["cerrado"]}')";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function actualiza_disponibilidad($servidor, $usuario, $contra, $bd,$arrayDatos): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($arrayDatos["id_disponibilidad"]);
    $conexion->escape_string($arrayDatos["id_alojamiento"]);
    $conexion->escape_string($arrayDatos["fecha_empieza"]);
    $conexion->escape_string($arrayDatos["fecha_termina"]);
    $conexion->escape_string($arrayDatos["cerrado"]);

    $sql = "UPDATE disponibilidad SET id_alojamiento ='{$arrayDatos["id_alojamiento"]}',fecha_empieza = '{$arrayDatos["fecha_empieza"]}', 
                                                fecha_termina = '{$arrayDatos["fecha_termina"]}', cerrado = '{$arrayDatos["cerrado"]}' 
                                                WHERE id_disponibilidad = '{$arrayDatos["id_disponibilidad"]}'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}

function borra_disponibilidad($servidor, $usuario, $contra, $bd,$id_disponibilidad): bool{
  
    $conexion = new mysqli($servidor, $usuario, $contra, $bd);

    $conexion->escape_string($id_disponibilidad);

    $sql = "DELETE FROM disponibilidad WHERE id_disponibilidad='$id_disponibilidad'";


    $resultado = $conexion->query($sql);

    if (is_null($resultado)) {
        return false;
    } else {
        return true;
    }
}


/**
 * ----------------------------------------
 * ---- Funciones para comprobaciones
 * ----------------------------------------
 */

function compruebaFechas($servidor, $usuario, $contra, $bd,$datosComprueba) :bool{

    $conexionDispon = new mysqli($servidor, $usuario, $contra, $bd);
    $conexionReser = new mysqli($servidor, $usuario, $contra, $bd);

    $conexionDispon->escape_string($datosComprueba["id_alojamiento"]);
    $conexionDispon->escape_string($datosComprueba["fecha"]);

    $sqlDispon = "SELECT * FROM disponibilidad WHERE id_alojamiento = '{$datosComprueba["id_alojamiento"]}' AND
                                     ('{$datosComprueba["fecha"]}'>=fecha_empieza AND '{$datosComprueba["fecha"]}'<=fecha_termina) AND cerrado='0'";

    $sqlReser = "SELECT * FROM reservas WHERE id_alojamiento = '{$datosComprueba["id_alojamiento"]}' AND
                                    ('{$datosComprueba["fecha"]}'>=fecha_entrada AND '{$datosComprueba["fecha"]}'<=fecha_salida) AND cancelada='0'";

    $resultadoDispon = $conexionDispon->query($sqlDispon);    
    $resultadoReser = $conexionReser->query($sqlReser);                            

    if (($resultadoDispon->num_rows>=1) && ($resultadoReser->num_rows==0)) {
        return true;
    } else {
        return false;
    }
}


function precioDia($servidor, $usuario, $contra, $bd,$datosComprueba) :mysqli_result|false{

    $conexion= new mysqli($servidor, $usuario, $contra, $bd);
   

    $conexion->escape_string($datosComprueba["id_alojamiento"]);
    $conexion->escape_string($datosComprueba["fecha"]);

    $sql = "SELECT precio_dia FROM precios WHERE id_alojamiento = '{$datosComprueba["id_alojamiento"]}' AND
                                     ('{$datosComprueba["fecha"]}'>=fecha_empieza AND '{$datosComprueba["fecha"]}'<=fecha_termina)";

    

    $resultado = $conexion->query($sql);    
                               

    if (!is_null($resultado)) {
        return $resultado;
    } else {
        return false;
    }
}

