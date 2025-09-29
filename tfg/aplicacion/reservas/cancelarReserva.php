<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()) {
    paginaError("Para reservar se necesita iniciar sesión");
    header("Location: /aplicacion/acceso/login.php");
}


// Creamos nuestras variables locales
$id_reserva = 0;


if (isset($_GET["ID"])){
    $id_reserva = intval($_GET["ID"]);
}




if (isset($_POST)) {
   if (isset($_POST['cancelar'])) {

        if(cancela_reserva($servidor,$usuario,$contrasena,$bd,$id_reserva)){
            header("Location: ".$_SESSION["urlAnterior"]);
        }
    }

    if (isset($_POST['volver'])) {
        header("Location: ".$_SESSION["urlAnterior"]);
    }
    
}




inicioCabecera("Cancelar Reserva");
cabecera();
finCabecera();

inicioCuerpo("Cancelar",true);
cuerpo();
finCuerpo();


// **********************************************************

function cabecera()
{
}


function cuerpo()
{

?>
    </div>
    <div id="sBorradoReserva">
        <form action="" method="post">
            <label class="esp">¿Desea realmente cancelar la reserva?</label>
            <label class="fr">Voulez-vous vraiment annuler la réservation?</label>
            <label class="ing">Do you really want to cancel the reservation?</label>

            <p class="esp">No habrá devolución en caso de que no se haya cancelado con 7 días previos a la fecha de la entrada</p>
            <p class="fr">Il n'y aura aucun remboursement s'il n'a pas été annulé 7 jours avant la date d'arrivée</p>
            <p class="ing">There will be no refund if it has not been canceled 7 days prior to the check-in date</p>

            <button type='disabled' class='btn btn-danger' name='cancelar'>Cancelar</button>
            <button type='disabled' class='btn btn-success' name='volver'>Volver</button>

        </form>

    </div>
<?php

}