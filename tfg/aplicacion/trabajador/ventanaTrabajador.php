<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

if (!$acceso->hayUsuario()||($acceso->puedePermiso(1))) {
    paginaError("Para entrar a esta página se necesita ser trabajador");
    exit;
    
}


$us=busca_nick($servidor,$usuario,$contrasena,$bd,$acceso->getNick())->fetch_assoc();


$alojamientos = alojamientos($servidor,$usuario,$contrasena,$bd);



inicioCabecera("Trabajador: {$us['nombre']}");
cabecera();
finCabecera();

inicioCuerpo("Trabajador",false);
cuerpo($alojamientos,$servidor,$usuario,$contrasena,$bd);
finCuerpo();

// **********************************************************
function cabecera(){
}

function cuerpo($alojamientos,$servidor,$usuario,$contrasena,$bd){
?>
    <div id="vtContenido">
        <div id="vtBotones">
            <form action="" method="post">
                <a href="/aplicacion/reservas/nuevaReserva.php"><img src="/imagenes/iconos/nuevo.png" alt="Nuevo"> Nueva Reserva</a>
            </form>
        </div>

        <div id="vtDatosAR">

        <?php
        while ($auxA=$alojamientos->fetch_assoc()) {

            echo "<div id='{$auxA['id_alojamiento']}'>
            <h3>{$auxA['nombre']}</h3>
            <table>
            <tr>
                <th>Id_reserva</th>
                <th>Cliente</th>
                <th>Fecha Entrada</th>
                <th>Fecha Salida</th>
                <th>Precio total</th>
                <th>Total pagado</th>
                <th>Cancelada</th>
                <th>CANCELAR</th>
                <th>FACTURA</th>
            </tr>";

        $auxReservas=reservas_alojamientos($servidor,$usuario,$contrasena,$bd,$auxA["id_alojamiento"]);

            while ($a= $auxReservas->fetch_assoc()) {
                $auxCliente =busca_id($servidor,$usuario,$contrasena,$bd,$a["id_cliente"])->fetch_assoc();

                $auxFechaEntra=cambiarFormatoInputFecha($a["fecha_entrada"],"d/m/Y");
                $auxFechaSal=cambiarFormatoInputFecha($a["fecha_salida"],"d/m/Y");
                echo "<tr>
                            <td>{$a['id_reserva']}</td>
                            <td>{$auxCliente['nombre']}</td>
                            <td>$auxFechaEntra</td>
                            <td>$auxFechaSal</td>
                            <td>{$a['precio_total']}</td>
                            <td>{$a['pagado_reserva']}</td>";

                            if($a["cancelada"]==1){
                                echo "<td>SI</td>";
                            }else{
                                echo "<td>NO</td>";
                                echo "<td><a id='vTbBorrar' href='/aplicacion/reservas/cancelarReserva.php?ID={$a['id_reserva']}'>Cancelar</a></td>";
                                echo "<td><a id='vTbFactura' href='/aplicacion/facturas/factura.php?ID={$a['id_reserva']}'>Factura</a></td>";
                            }
                echo "</tr>";
            }
            }
            echo "</table></div>"
            
        ?>
        
        </div>

    </div>
   
<?php
}


 
 