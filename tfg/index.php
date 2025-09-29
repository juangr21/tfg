<?php
include_once(dirname(__FILE__) . "/cabecera.php");
include_once(RUTABASE . "/scripts/libreria/libreria_bd.php");

$_SESSION["urlAnterior"]="/index.php";

$datosFiltros=["provincia"=>"","fechaInicio"=>"","fechaFin"=>"","numPerson"=>""];

$provincias=municipios($servidor,$usuario,$contrasena,$bd);

if(isset($_POST)){
    if (isset($_POST["filtrar"])) {

        if(isset($_POST["provincia"])){ 
            $datosFiltros["provincia"]=$_POST["provincia"];
        }else{
            $datosFiltros["provincia"]="";
        }

        if(isset($_POST["fechaEntrada"])){ 
            $datosFiltros["fechaInicio"]=$_POST["fechaEntrada"];
        }else{
            $datosFiltros["fechaInicio"]="";
        }

        if(isset($_POST["fechaSalida"])){ 
            $datosFiltros["fechaFin"]=$_POST["fechaSalida"];
        }else{
            $datosFiltros["fechaFin"]=""; 
        }

        if(isset($_POST["numPerson"])){ 
            if ($_POST["numPerson"]=="") {
                $datosFiltros["numPerson"]=0;
            }else{
                $datosFiltros["numPerson"]=$_POST["numPerson"];
            }
            
        }

        $_SESSION["datosFiltros"]=$datosFiltros;
        header("Location:/aplicacion/alojamientos/alojamientos.php");
   }
}

$a=getdate();

$fechaActual=$a["year"]."-".$a["mon"]."-".$a["mday"];

inicioCabecera("SouthRural | Inicio");
cabecera();
finCabecera();

inicioCuerpo("Inicio", false);
cuerpo( $acceso,$provincias,$fechaActual);
finCuerpo();


// **********************************************************

function cabecera()
{
}


function cuerpo($acceso,$provincias,$fechaActual)
{
?>


    <section id="bienvenida">
        <h1 class="esp">Bienvenido a SouthRural</h1>
        <h2 class="esp">Nos encargamos de buscar su alojamiento ideal</h3>
        <h2 class="esp">para pasar unas vacaciones de ensueño.</h3>

        <!--------Bienvenida en idioma frances-------->
        <h1 class="fr">Bienvenue à SouthRural</h1>
        <h2 class="fr">Nous nous occupons de trouver votre logement idéal</h3>
        <h2 class="fr">pour des vacances de rêve.</h3>

        <!--------Bienvenido en idioma ingles-------->
        <h1 class="ing">Welcome to SouthRural</h1>
        <h2 class="ing">We take care of finding your ideal accommodation</h3>
        <h2 class="ing">for a dream holiday.</h3>
    </section>



    <section id="filtros">
        <form action="" method="POST">
            <select name="provincia" id="">

                <option value="" >Provincia/Province</option>
            
                <?php
                while($auxP=$provincias->fetch_assoc()){
                    echo "<option value='{$auxP['id_municipio']}'>{$auxP['nombre']}</option>";
                }
                
                ?>
            </select>

            <?php
            echo "<input type='date' name='fechaEntrada' id='iFechaEntrada' min='$fechaActual'>
               <input type='date' name='fechaSalida' id='fechaSiFechaSalidaalida' min='$fechaActual'>";
            ?>

            <input type="number" name="numPerson" id="numPerson">

            <button name="filtrar" id="bFiltrar"><img src="/imagenes/iconos/lupa.webp" alt=""></button>

        </form>
    </section>


    <section id="sobreNosotros">

    <h1 class="esp">¿Porque elegirnos?</h1>
    <h2 class="esp">Somos la empresa mas puntera del sector de alojamiento rural, teniendo mas de 100 alojamientos para 
        poder elegir en nuestra página web y contamos con los mejores especialistas para poder elegir su alojamiento 
        de ensueño con <b>SouthRural</b>
    </h2>

    <!----Texto Traducido en Francés--->
    <h1 class="fr">Pourquoi nous choisir?</h1>
    <h2 class="fr">Nous sommes l'entreprise la plus avant-gardiste dans le secteur de l'hébergement rural, avec plus de 100 hébergements pour 
        vous pouvez choisir sur notre site web et nous avons les meilleurs spécialistes pour pouvoir choisir votre hébergement 
        rêveur avec <b>SouthRural</b>
    </h2>

    <!----Texto Traducido en Ingles--->
    <h1 class="ing">Why Choose Us?</h1>
    <h2 class="ing">We are the most cutting-edge company in the rural accommodation sector, having more than 100 accommodations for 
        you can choose on our website and we have the best specialists to be able to choose your accommodation 
        dreamy with <b>SouthRural</b>
    </h2>

    <div id="cajaDatos">
        <div id="cCasa">
            <img src="/imagenes/iconos/casa.png" alt="Icono Casa">
            <label class="esp">Texto Casa</label>
            <label class="fr">Texto Casa Frances</label>
            <label class="ing">Texto Casa Ingles</label>
        </div>

        <div id="cEmpleados">
            <img src="/imagenes/iconos/empleados.png" alt="Icono Empleados">
            <label class="esp">Texto Empleados</label>
            <label class="fr">Texto Empleados Frances</label>
            <label class="ing">Texto Empleados Ingles</label>
        </div>

        <div id="cValoracion">
            <img src="/imagenes/iconos/valora.png" alt="Icono Valoracion">
            <label class="esp">Texto Valoracion</label>
            <label class="fr">Texto  Valoracion Frances</label>
            <label class="ing">Texto Valoracion Ingles</label>
        </div>
    </div>

    <h1 class="esp">¿Quienes somos?</h1>
    <h2 class="esp">SouthRural, creada en 2008, nacida en la pequeña poblacion de La Higuera. Es una empresa que se dedica al alquiler de alojamientos rurales 
        buscando la mayor de facilidad y comodidad para el cliente para que encuentre su lugar de vaciones de ensueño y que nuestros alojamientos
        sean los mas reconocidos de España.
    </h2>

    <!----Texto Traducido en Francés--->
    <h1 class="ing">Who are we?</h1>
    <h2 class="ing">SouthRural, created in 2008, was born in the small town of La Higuera. It is a company that is dedicated to the rental of rural accommodation 
        looking for the greatest ease and comfort for the client to find their dream vacation place and that our accommodations
        are the most recognized in Spain.
    </h2>

    <!----Texto Traducido en Ingles--->
    <h1 class="fr">Qui sommes-nous ?</h1>
    <h2 class="fr">SouthRural, créée en 2008, est née dans la petite ville de La Higuera. Il s'agit d'une entreprise dédiée à la location d'hébergements ruraux 
        à la recherche de la plus grande facilité et du plus grand confort pour que le client trouve le lieu de vacances de ses rêves et que nos hébergements
        sont les plus reconnus en Espagne.
    </h2>





    <img src="/imagenes/fotos/laHiguera.jpg" alt="Imagen de La higuera" id="fHiguera">

    <h1 class="esp">Nuestro equipo</h1>
    <h2 class="esp">Contamos con una gran variedad de especialistas del sector para que el cliente encuentre el mejor alojamiento para 
        su necesidad, y tenga esas vaciones de ensueño que siempre anda buscando.
    </h2>

    <!----Texto Traducido en Frances--->
    <h1 class="fr">Notre équipe</h1>
    <h2 class="fr">Nous disposons d'une grande variété de spécialistes dans le secteur afin que le client puisse trouver le meilleur logement pour lui. 
        vos besoins, et passez ces vacances de rêve que vous recherchez toujours.
    </h2>

    <!----Texto Traducido en Ingles--->
    <h1 class="ing">Our Team</h1>
    <h2 class="ing">We have a wide variety of specialists in the sector so that the client can find the best accommodation for them. 
        your need, and have those dream vacations that you are always looking for.
    </h2>

    <img src="/imagenes/fotos/empleados.avif" alt="Grupo de Personas" id="fEmpleados">

    </section>
    </div>

<?php

}
