<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()) {
    paginaError("Debe de haber iniciado sesión para entrar en esta página");
    exit;
}

$_SESSION["urlAnterior"]="/aplicacion/reservas/reservasCliente.php";

$cliente = busca_nick($servidor,$usuario,$contrasena,$bd,$acceso->getNick())->fetch_assoc();
$reservasCliente = reservas_clientes($servidor,$usuario,$contrasena,$bd,$cliente["id_cliente"]);


inicioCabecera("Reservas de {$cliente['nombre']}");
cabecera();
finCabecera();

inicioCuerpo("Reservas",false);
cuerpo($reservasCliente,$servidor,$usuario,$contrasena,$bd);
finCuerpo(true);

// **********************************************************
function cabecera(){
}

function cuerpo($reservasCliente,$servidor,$usuario,$contrasena,$bd){
?>
    <section id="rcReservas">
        <h3 class="esp">Próximas Reservas</h3><h3 class="fr">Réservations à venir</h3><h3 class="ing">Upcoming Reservations</h3>
        <section id="rcProxRes">
            <?php
            while($auxR=$reservasCliente->fetch_assoc()){

                $fechaC=new DateTime($auxR["fecha_entrada"]);
                $fechaH=new DateTime();

                $fechaFormatoBarra=["fechaEntrada"=>cambiarFormatoInputFecha($auxR["fecha_entrada"],"d/m/Y"),"fechaSalida"=>cambiarFormatoInputFecha($auxR["fecha_salida"],"d/m/Y")];

                $aloja=alojamiento($servidor,$usuario,$contrasena,$bd,$auxR["id_alojamiento"])->fetch_assoc();

                if ($fechaC>$fechaH && $auxR["cancelada"]!=1) {
                    echo "<div id='{$auxR['id_reserva']}' class='rCajReserva'>
                                <h4>{$aloja['nombre']}</h4>
                                <label>{$fechaFormatoBarra['fechaEntrada']} - {$fechaFormatoBarra['fechaSalida']}</label>
                                
                                <a href='/aplicacion/reservas/cancelarReserva.php?ID={$auxR['id_reserva']}''><button type='disabled' class='btn btn-danger' name='cancelar'>Cancelar</button></a>
                                <a href='/aplicacion/facturas/factura.php?ID={$auxR['id_reserva']}'><button type='disabled' class='btn btn-success' name='factura'>Factura</button></a>
                                ";

                    if ($auxR["precio_total"]!=$auxR["pagado_reserva"]) {
                            echo "<a href='/aplicacion/pagos/pago.php?ID={$auxR['id_reserva']}'><button type='disabled' class='btn btn-primary' name='cancelar'>Pagar</button></a>";
                    }

                    echo "</div>";
                }
            }

            ?>
        </section>

        
        <h3 class="esp">Reservas Pasadas</h3><h3 class="fr">Réservations passées</h3><h3 class="ing">Past Reservations</h3>
        <section id="rcProxRes">
            <?php
            while($auxRes=$reservasCliente->fetch_assoc()){
                $fechaC=new DateTime($auxR["fecha_salida"]);
                $fechaH=new DateTime();

                $fechaFormatoBarra=["fechaEntrada"=>cambiarFormatoInputFecha($auxR["fecha_entrada"],"d/m/Y"),"fechaSalida"=>cambiarFormatoInputFecha($auxR["fecha_salida"],"d/m/Y")];

                $aloja=alojamiento($servidor,$usuario,$contrasena,$bd,$auxR["id_alojamiento"])->fetch_assoc();

                if ($fechaC<$fechaH && $auxR["cancelada"]!=1) {
                    echo "<div id='{$auxR['id_reserva']}' class='rCajReserva'>
                                <h4>{$aloja['nombre']}</h4>
                                <label>{$fechaFormatoBarra['fechaEntrada']} -</label> <label>{$fechaFormatoBarra['fechaSalida']}</label>
                                <a href='/aplicacion/facturas/factura.php?ID={$auxR['id_reserva']}'><button type='disabled' class='btn btn-success' name='factura'>Factura</button></a>
                            </div>
                                ";
                }
                
            }
            ?>
        </section>

    </section>
<?php
}
