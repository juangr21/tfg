/**
 * Funcion para dejar el header sticky
 */

var sticky = document.getElementsByTagName('header')[0].offsetTop+250;

document.onscroll = headerSticky;


function headerSticky() {

  if (window.scrollY > sticky) {

    document.getElementsByTagName('header')[0].style.position="fixed";

  } else {

    document.getElementsByTagName('header')[0].style.position="inherit";

  }

}
//--------------------------------------------------------------------------

if(document.getElementById("sIdioma")){
    document.getElementById("sIdioma").onchange = ()=>{

        fr(document.getElementById("sIdioma").value);
        
        
    }
}

function fr(idioma) {
    idiomaSelec=[];

    switch (idioma) {
        case "fr": idiomaSelec=["fr","esp","ing"]; break;
        case "es":idiomaSelec=["esp","fr","ing"];break;
        case "en":idiomaSelec=["ing","esp","fr"];break;
    }
    
    var listaIdioma = document.getElementsByClassName(idiomaSelec[0]);

    for (let index = 0; index < listaIdioma.length; index++) {
        listaIdioma[index].style.display="flex";
    }

    for (let index = 0; index < document.getElementsByClassName(idiomaSelec[1]).length; index++) {
        document.getElementsByClassName(idiomaSelec[1])[index].style.display="none";
    }

    for (let index = 0; index < document.getElementsByClassName(idiomaSelec[2]).length; index++) {
        document.getElementsByClassName(idiomaSelec[2])[index].style.display="none";
    }
}

if(document.getElementById("lLogin")){

    document.getElementById("lLogin").onclick= ()=>{
        document.getElementById("registro").style.display="none";
        document.getElementById("login").style.display="flex";
    }
    
}

if(document.getElementById("lResgistro")){
    document.getElementById("lResgistro").onclick= ()=>{
        document.getElementById("registro").style.display="flex";
        document.getElementById("login").style.display="none";
    }
}

if(document.getElementById("btnCexistente")){

    document.getElementById("btnCexistente").onclick = ()=>{

        document.getElementById("nrClienteExiste").style.display="flex";
        document.getElementById("btnCexistente").style.color="green";

        document.getElementById("nrNuevoCliente").style.display="none";
        document.getElementById("btnNcliente").style.color="black";
    }
}

if(document.getElementById("btnNcliente")){

    document.getElementById("btnNcliente").onclick = ()=>{
        
        document.getElementById("nrClienteExiste").style.display="none";
        document.getElementById("btnCexistente").style.color="black";
        
        document.getElementById("nrNuevoCliente").style.display="flex";
        document.getElementById("btnNcliente").style.color="green";
    }
}
