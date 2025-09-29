<?php

/**
 * Si el usuario no ha iniciado sesión, rediríjalo a la página de inicio de sesión.
 * 
 * @param mensaje El mensaje que se mostrará en la página de error.
 */
function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("SouthRural");
    finCabecera();
    inicioCuerpo("ERROR",$pg=false);
    finCuerpo($pg=true);
    echo "<div style='background-color: rgb(221, 245, 227); text-align:center;'><br />\n";
    echo "<label style=' color:red;font-weight:500;'>¡ ".$mensaje." !</label>";
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php' style='box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:1%; border-radius:20px; font-weight:700;'>Ir a la pagina principal</a></div>\n";
}

function obtener_url():void{
    $url = "";

    $url = $_SERVER["REQUEST_URI"];

    $_SESSION["url"] = $url;
} 

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">
        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame.
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">
        <meta name="viewport" content="width=device-width; initialscale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <script src="/js/func.js" defer></script>
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}


function inicioCuerpo($cabecera,$pg)
{
    global $acceso;
?>
    <?php
    
        echo "<body>";
    ?>
    <!-- CABECERA -->
    <header>
        <nav class="navbar navbar-light">
            <a class="navbar-brand" href="/index.php"><img src="/imagenes/fotos/log.png" alt="Logo Empresa" id="lEmpresa"></a>
            <?php
            if(!$pg){
                echo "<form class='form-inline' id='formHeader'>";

                
                        if ($acceso->hayUsuario()) {
                        
                            echo "<div class='btn-group'>
                                <button type='button' class='btn btn-success dropdown-toggle' data-bs-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                    ".$acceso->getNombre()."
                                </button>
                                <div class='dropdown-menu'>
                                    <a class='dropdown-item' href='/aplicacion/perfil/perfilUsuario.php'>Perfil</a>";
                                if ($acceso->puedePermiso(1)) {
                                   echo "<a class='dropdown-item' href='/aplicacion/reservas/reservasCliente.php'>Reservas</a>";
                                }
                                if ($acceso->puedePermiso(2)||$acceso->puedePermiso(3)) {
                                    echo "<a class='dropdown-item' href='/aplicacion/trabajador/ventanaTrabajador.php'>Trabajador</a>";
                                    
                                }

                            echo "</hr>
                                    <a class='dropdown-item' href='/aplicacion/acceso/cerrar_sesion.php'>Log Out <img src='/imagenes/iconos/logout.png' alt='' id='logoutIcon'></a>
                                </div>
                                </div>";
                        }else{
                            echo "<button id='bIniSes'><a href='/aplicacion/acceso/login.php'><img src='/imagenes/iconos/user_icon.png' alt='' id='logoutIcon'>Login</a></button>";
                        } // End if
                

                    echo  "<a href='' class='esp'>Contacto</a>
                        <a href='' class='ing'>Contact</a>
                        <a href='' class='fr'>Contact</a>";

                    echo "<select class='custom-select' id='sIdioma'>
                            <option value='es' selected>Español</option>
                            <option value='fr'>français</option>
                            <option value='en'>England</option>
                        </select></form>";
            }
                ?>
        </nav>
       
    </header>
    <?php
}

function finCuerpo($pg=false)
{
   
    if(!$pg){
       echo " <footer>
            <div id='fTexto'>

                <img src='/imagenes/fotos/log_footer.png' alt='Logo'>

                <div id='enlaces'>
                    <a href='' class='esp'>Contacto</a>
                    <a href='' class='fr'>Contact</a>
                    <a href='' class='ing'>Contact</a>

                    <a href='/aplicacion/reservas/reservasCliente.php' class='esp'>Zona Privada</a>
                    <a href='/aplicacion/reservas/reservasCliente.php' class='fr'>Lieu Privé</a>
                    <a href='/aplicacion/reservas/reservasCliente.php' class='ing'>Private Zone</a>
                </div>

                <div id='iSociales'>
                    <a href=''><img src='/imagenes/iconos/instagram.png' alt='Instagram'></a>
                    <a href=''><img src='/imagenes/iconos/facebook.png' alt='Facebook></a>
                    <a href=''><img src='/imagenes/iconos/gorjeo.png' alt='Twitter'></a>
                </div>
            </div>

            <div id='fFondo'>
                <label>SouthRural  © 2023 - <label class='esp'>Aviso legal</label><label class='ing'>Legal Notice</label><label class='fr'>Mentions légales</label></label>
            </div>

        </footer>";
    }
    ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        </body>

    </html>
<?php
}
