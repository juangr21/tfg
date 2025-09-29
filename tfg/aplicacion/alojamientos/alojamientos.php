<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

$_SESSION["urlAnterior"]="/aplicacion/alojamientos/alojamientos.php";

$alojamientos= alojamientos($servidor, $usuario, $contrasena, $bd);

$datosFiltros=$_SESSION["datosFiltros"];

inicioCabecera("Búsqueda alojamientos");
cabecera();
finCabecera();

inicioCuerpo("Alojamientos",false);
cuerpo($alojamientos,$datosFiltros,$servidor, $usuario, $contrasena, $bd);
finCuerpo();

// **********************************************************
function cabecera(){
}

function cuerpo($alojamientos,$datosFiltros,$servidor, $usuario, $contrasena, $bd){
?>
    <h2 id="txtAlojamientos">Alojamientos</h2>
    <div id="alojamientos">
        
        <?php
        if (!is_null($alojamientos)) {
            while($aux = $alojamientos->fetch_assoc()){
                $imgDestacada="";
                $precioMedio="";
                $direccion="";
                $valoraMedio="";
                $id=$aux["id_alojamiento"];

                $img=foto_destacada_alojamiento($servidor, $usuario, $contrasena, $bd,$id);
                while($auxIMG=$img->fetch_assoc()){
                    $imgDestacada= $auxIMG["archivo"];
                }
                $prMedio=precio_medio_alojamiento($servidor, $usuario, $contrasena, $bd,$id);

                while($auxPr=$prMedio->fetch_assoc()){
                    $precioMedio= $auxPr["precio_medio"];
                }

                $provincia=datos_municipio($servidor, $usuario, $contrasena,$bd,$aux["id_municipio"]);


                while($auxProvi=$provincia->fetch_assoc()){
                    $direccion= "{$auxProvi['nombre']} - {$auxProvi['provincia']}";
                }

                $valoracion=valoracion_media($servidor, $usuario, $contrasena, $bd,$id);

                while($auxValor=$valoracion->fetch_assoc()){
                    $valoraMedio=$auxValor['valor_medio'];
                }

                if ($datosFiltros["provincia"]=="" && $datosFiltros["fechaInicio"]=="" && $datosFiltros["fechaFin"]=="") {
                    if ($aux["num_personas"]>=$datosFiltros["numPerson"]) {
                        echo "<div id='$id'>
                            <a href='/aplicacion/alojamientos/verAlojamiento.php?ID=$id'>
                            <img src='/imagenes/alojamientos/$imgDestacada' alt=''>        
                            <label >{$aux['nombre']}</label>
                            <div id='cDatos'>
                                <label>$direccion | {$aux['num_registro']}</label>
                                <label>{$aux['num_personas']} personas - {$aux['num_hab']} Hab - {$aux['num_baños']} baños </label>
                                <h5>$valoraMedio/5</h5><h5>$precioMedio €</h5>
                            </div>
                            </a>
                        </div>";
                    }
                }else{
                    if(!$datosFiltros["fechaInicio"]=="" && !$datosFiltros["fechaFin"]==""){

                        if ($aux["num_personas"]>=$datosFiltros["numPerson"]) {
                            
                            if ($datosFiltros["provincia"]=="") {

                                $datosFechaEntrada=["id_alojamiento"=>$aux["id_alojamiento"],"fecha"=>$datosFiltros["fechaInicio"]];
                                $datosFechaSalida=["id_alojamiento"=>$aux["id_alojamiento"],"fecha"=>$datosFiltros["fechaFin"]];

                                if(compruebaFechas($servidor, $usuario, $contrasena, $bd,$datosFechaEntrada) && compruebaFechas($servidor, $usuario, $contrasena, $bd,$datosFechaSalida)){
                                    echo "<div id='$id'>
                                        <a href='/aplicacion/alojamientos/verAlojamiento.php?ID=$id'>
                                        <img src='/imagenes/alojamientos/$imgDestacada' alt=''>        
                                        <label >{$aux['nombre']}</label>
                                        <div id='cDatos'>
                                            <label>$direccion | {$aux['num_registro']}</label>
                                            <label>{$aux['num_personas']} personas - {$aux['num_hab']} Hab - {$aux['num_baños']} baños </label>
                                            <h5>$valoraMedio/5</h5><h5>$precioMedio €</h5>
                                        </div>
                                        </a>
                                    </div>";
                                }
                            }else if($datosFiltros["provincia"]==$aux["id_municipio"]){
                                $datosFechaEntrada=["id_alojamiento"=>$id,"fecha"=>cambiarFormatoAMysql($datosFiltros["fechaInicio"])];
                                $datosFechaSalida=["id_alojamiento"=>$id,"fecha"=>cambiarFormatoAMysql($datosFiltros["fechaFin"])];

                                if(compruebaFechas($servidor, $usuario, $contrasena, $bd,$datosFechaEntrada) && compruebaFechas($servidor, $usuario, $contrasena, $bd,$datosFechaSalida)){
                                    echo "<div id='$id'>
                                        <a href='/aplicacion/alojamientos/verAlojamiento.php?ID=$id'>
                                        <img src='/imagenes/alojamientos/$imgDestacada' alt=''>        
                                        <label >{$aux['nombre']}</label>
                                        <div id='cDatos'>
                                            <label>$direccion | {$aux['num_registro']}</label>
                                            <label>{$aux['num_personas']} personas - {$aux['num_hab']} Hab - {$aux['num_baños']} baños </label>
                                            <h5>$valoraMedio/5</h5><h5>$precioMedio €</h5>
                                        </div>
                                        </a>
                                    </div>";
                                }
                            }
                        }
                    }else{
                        if ($datosFiltros["provincia"]=="") {

                           
                                echo "<div id='$id'>
                                    <a href='/aplicacion/alojamientos/verAlojamiento.php?ID=$id'>
                                    <img src='/imagenes/alojamientos/$imgDestacada' alt=''>        
                                    <label >{$aux['nombre']}</label>
                                    <div id='cDatos'>
                                        <label>$direccion | {$aux['num_registro']}</label>
                                        <label>{$aux['num_personas']} personas - {$aux['num_hab']} Hab - {$aux['num_baños']} baños </label>
                                        <h5>$valoraMedio/5</h5><h5>$precioMedio €</h5>
                                    </div>
                                    </a>
                                </div>";
                            
                        }else if($datosFiltros["provincia"]==$aux["id_municipio"]){
                                echo "<div id='$id'>
                                    <a href='/aplicacion/alojamientos/verAlojamiento.php?ID=$id'>
                                    <img src='/imagenes/alojamientos/$imgDestacada' alt=''>        
                                    <label >{$aux['nombre']}</label>
                                    <div id='cDatos'>
                                        <label>$direccion | {$aux['num_registro']}</label>
                                        <label>{$aux['num_personas']} personas - {$aux['num_hab']} Hab - {$aux['num_baños']} baños </label>
                                        <h5>$valoraMedio/5</h5><h5>$precioMedio €</h5>
                                    </div>
                                    </a>
                                </div>";
                            
                        }else{
                            echo "<div id='aCajVacio'>
                                        <label>Lo siento, no se han encontrado alojamientos con su requirimiento</label>
                                        <a href='/index.php'>Volver al inicio</a>
                                  </div>";
                        }
                    }
                }
                

            }
        }else{
            echo "<div id='aCajVacio'>
                        <label>Lo siento, no se han encontrado alojamientos con su requirimiento</label>
                        <a href='/index.php'>Volver al inicio</a>
                  </div>";
        }
        ?>
    </div>
<?php
}
