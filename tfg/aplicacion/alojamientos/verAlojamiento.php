<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");


$_SESSION["urlAnterior"]="/aplicacion/alojamientos/verAlojamiento.php?ID={$_GET['ID']}";

// Creamos nuestras variables locales
$id_alojamiento = 0;


if (isset($_GET["ID"])){
    $id_alojamiento = intval($_GET["ID"]);
}

$aloja = alojamiento($servidor,$usuario,$contrasena,$bd,$id_alojamiento)->fetch_assoc();
$fotos = fotos_alojamiento($servidor,$usuario,$contrasena,$bd,$id_alojamiento);
$fotoDestacada= foto_destacada_alojamiento($servidor,$usuario,$contrasena,$bd,$id_alojamiento)->fetch_assoc();
$comentarios = comentarios_alojamientos($servidor,$usuario,$contrasena,$bd,$id_alojamiento);
$preciosMedio= precio_medio_alojamiento($servidor,$usuario,$contrasena,$bd,$id_alojamiento)->fetch_assoc();
$disponibilidad =disponibilidad_alojamiento($servidor,$usuario,$contrasena,$bd,$id_alojamiento);
$reservas=  reservas_alojamientos($servidor,$usuario,$contrasena,$bd,$id_alojamiento);
$municipio = datos_municipio($servidor,$usuario,$contrasena,$bd,$aloja["id_municipio"])->fetch_assoc();
$valoraMedia=valoracion_media($servidor,$usuario,$contrasena,$bd,$id_alojamiento)->fetch_assoc();
$usuActual=busca_nick($servidor,$usuario,$contrasena,$bd,$acceso->getNick())->fetch_assoc();

$errores=[];
$datosReserva=["fecha_entrada"=>"","fecha_salida"=>"","id_alojamiento"=>"","id_cliente"=>"","IVA_reserva"=>"","precio_bruto"=>"","precio_total"=>"","pagado_reserva"=>"","online"=>""];
$datosC=["id_cliente"=>$usuActual["id_cliente"],"id_alojamiento"=>$aloja["id_alojamiento"],"comentario"=>"","valoracion"=>""];

if (isset($_POST)) {
   if (isset($_POST['calcular'])) {

        if (isset($_POST['fechaEntrada']) && isset($_POST['fechaSalida'])) {

            if ($_POST['fechaEntrada']=="" || $_POST['fechaSalida']=="") {

                $errores['español']="<label id='error' class='esp' style='color:red;'>No se pueden dejar fechas vacias</label>";
                $errores['ingles']="<label id='error' class='ing' style='color:red;'>No se pueden dejar fechas vacias</label>";
                $errores['frances']="<label id='error' class='fr' style='color:red;'>No se pueden dejar fechas vacias</label>";
            }else{
                $datosReserva["fecha_entrada"]=$_POST['fechaEntrada'];
                $datosReserva["fecha_salida"]=$_POST['fechaSalida'];
                $datosReserva["id_alojamiento"]=$aloja["id_alojamiento"];
                $_SESSION["datosReservas"]=$datosReserva;
            }
        }

        if (!$errores) {
            header("Location: /aplicacion/reservas/reserva.php");
        }

    }

    if (isset($_POST['comentar'])) {
        
        if (isset($_POST['valora'])) {
            if (trim($_POST['valora'])==""||(trim($_POST['valora'])<0||trim($_POST['valora'])>5)) {
                $errores['valoracion']="<label id='error'>Debe seleccionar una opción válida</label>";
            }
        }

        $datosC["valoracion"]=$_POST['valora'];

        if (isset($_POST['comentario'])) {
            if (trim($_POST['comentario'])=="") {
                $errores['comentario']="<label id='error'>Debe escribir algún comentario</label>";
            }
        }

        $datosC["comentario"]=$_POST['comentario'];

        if (!$errores) {
            crea_comentario($servidor,$usuario,$contrasena,$bd,$datosC);
            header("Location: /aplicacion/alojamientos/verAlojamiento.php?ID=$id_alojamiento");
        }
    }
    
}

$fechaActual=date('Y-m-d',strtotime("+1 day"));


inicioCabecera("{$aloja['nombre']}");
cabecera();
finCabecera();

inicioCuerpo("Alojamiento",false);
cuerpo($aloja,$fotos ,$fotoDestacada,$comentarios,$preciosMedio,$disponibilidad,$reservas,$municipio,$valoraMedia,$errores,$usuActual,$fechaActual);
finCuerpo();


// **********************************************************

function cabecera()
{
}


function cuerpo($aloja,$fotos ,$fotoDestacada,$comentarios,$preciosMedio,$disponibilidad,$reservas,$municipio,$valoraMedia,$errores,$usuActual,$fechaActual)
{

?>
    </div>
    <section id="contenidoVA">
        <form action="" method="POST">
        <?php
        echo "<div id='vaCajPrec'><label>Precio Medio: <b style='color:green;'>{$preciosMedio['precio_medio']} €</b>/día</label>";
        
         echo "<input type='date' name='fechaEntrada' id='fechaEntrada' min='$fechaActual'>
               <input type='date' name='fechaSalida' id='fechaSalida' min='$fechaActual'>";
        ?>
            <label class="esp" style='color:green;'>Haz tu reserva aqui</label>
            <label class="fr" style='color:green;'>Faites votre réservation ici</label>
            <label class="ing" style='color:green;'>Make your reservation here</label>
            <input type="submit" name="calcular" value="Calcular">
            <?php
            if ($errores) {
                echo $errores["español"];
                echo $errores["ingles"];
                echo $errores["frances"];
            }
            
            ?>
            
        </div>

        <div id="imgDestacadaAlojamiento">
            <?php
                echo "<img src='/imagenes/alojamientos/{$fotoDestacada['archivo']}'  alt='Foto destacada'>"
            ?>
        </div>
        <div id="contAloja">
            <?php
                echo "<h1>{$aloja['nombre']}</h1>
                    <div id='dtCnt'>
                      <label> {$aloja["ubicacion"]},{$municipio["nombre"]} - {$municipio["provincia"]}</label>
                      <label>{$aloja["num_registro"]}</label>
                      <label>Puntuación: {$valoraMedia["valor_medio"]}</label>
                      <label>{$aloja["num_personas"]} prs. - {$aloja["num_hab"]} hab. - {$aloja["num_baños"]} wc </label>
                    <d/iv>";
            ?>
        </div>

        <h2 class="esp">Descripción</h2>
        <h2 class="fr">Description</h2>
        <h2 class="ing">Description</h2>

        <?php
        echo "<p>{$aloja['descripcion']}</p>"
        ?>


            <h2 class="esp">Galería</h2>
            <h2 class="fr">Galerie</h2>
            <h2 class="ing">Gallery</h2>

        <div id="galeriaAlojamiento">

            <?php
                while($auxG=$fotos->fetch_assoc()){
                    $clasDestacada="";
                    if ($auxG['destacada']==1) {
                        $clasDestacada="Gdestaca";
                    }
                    echo "<img src='/imagenes/alojamientos/{$auxG['archivo']}' class='$clasDestacada' alt='{$auxG['descripcion']}'>";
                }

            ?>
        </div>
        
            <h2 class="esp">Condiciones</h2>
            <h2 class="fr">Conditions</h2>
            <h2 class="ing">Conditions</h2>

            <div id="cCond" class="esp">
                <b>Fianza</b> <label>Se debe de abonar una fianza de 200€</label>
                <b>Grupos de Jovenes</b><label>Permitidos pero con subida de fianza</label>
                <b>Pólitica de Cancelaciones</b><label>Cancelación gratuita hasta 10 días antes de la entrada</label>
                <b>¡Aviso!</b><label>*El dueño del alojamiento se aguarda al derecho de admisión.*</label>
            </div>
            <div id="cCond" class="fr" style="display: none;">
                <b>Dépôt </b> <label>Une caution de 200 € doit être versée</label>
                <b>Groupes de jeunes</b><label>Autorisés mais avec caution augmentée</label>
                <b>Politique d'annulation</b><label>Annulation gratuite jusqu'à 10 jours avant l'entrée</label>
                <b>Avis!</b><label>*Le propriétaire du logement attend le droit d'entrée.*</label>
            </div>
            <div id="cCond" class="ing" style="display: none;">
                <b>Deposit </b> <label>A deposit of €200 must be paid</label>
                <b>Youth Groups</b><label>Allowed but with increased deposit</label>
                <b>Cancellation Policy</b><label>Free cancellation up to 10 days before entry</label>
                <b>Notice!</b><label>*The owner of the accommodation awaits the right of admission.*</label>
            </div>
        
        <div id="SComenta">
            <h2 class="esp">Comentarios</h2>
            <h2 class="fr">Comentaire</h2>
            <h2 class="ing">Comment</h2>
            <?php
            while($auxComent= $comentarios->fetch_assoc()){
                echo"<div class='cComentario'>
                        <label>{$auxComent['nombre_cliente']}</label> 
                        <p>{$auxComent['comentario']}</p>
                        <label>{$auxComent['valoracion']}/5 estrellas</label>
                </div>";
            }
            ?>
        </div>

        <?php

        while($auxReser= $reservas->fetch_assoc()){

            $fechaHoy=new DateTime();
            $fechaD= new DateTime($auxReser["fecha_salida"]);
                if (($usuActual["id_cliente"]==$auxReser["id_cliente"])&&($fechaD<$fechaHoy)) {

                    echo "<h2 class='esp'>Deje su comentario aquí</h2>";
                    echo "<h2 class='fr'>Laissez votre commentaire ici</h2>";
                    echo "<h2 class='ing'>Leave your comment here</h2>";
                
                    echo " <div id='dComentario'>";
                    
                    if (isset($errores["valoracion"])) {
                        echo $errores["valoracion"];
                    }
                    if (isset($errores["comentario"])) {
                        echo $errores["comentario"];
                    }
                        echo "<div class='form-floating'>
                            <textarea class='form-control' placeholder='Deje su comentario' name='comentario' id='taComentario'></textarea>
                            <label for='taComentario'><b class='esp'>Comentario</b><b class='fr'>Commentaire</b><b class='ing'>Comment</b></label>
                        </div>
                        <div class='form-floating'>
                                <select class='form-select' id='floatingSelect' aria-label='Valoración' name='valora'>
                                    <option value='0' selected>0</option>
                                    <option value='1'>1</option>
                                    <option value='2'>2</option>
                                    <option value='3'>3</option>
                                    <option value='4'>4</option>
                                    <option value='5'>5</option>
                                </select>
                                <label for='floatingSelect'><b class='esp'>Valoración</b><b class='fr'>Évaluation</b><b class='ing'>Assessment</b></label>
                        </div>
                        <input type='submit' class='btn' style='background-color:rgb(39, 124, 39);color: white;' name='comentar' value='Enviar'>
                        </div>
                        </form>";
                }
        }
        ?>
        
    </section>
<?php

}