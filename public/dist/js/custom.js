//Vista de la contraseña
function Vista_form(){
    let pass = document.getElementById('pass');
    let ver = document.getElementById('ver');
    let ocultar = document.getElementById('ocultar');
    if(pass.type=='password'){
        pass.type='text';
        ver.style.display = 'none';
        ocultar.style.display = 'block';
    }else{
        pass.type='password';
        ver.style.display = 'block';
        ocultar.style.display = 'none';
    }
};
//animaciones de entrada
window.sr = ScrollReveal();
    sr.reveal('.log', {
        duration: 3000,
        origin: 'top',
        distance: '100px'
    });

window.sr = ScrollReveal();
    sr.reveal('.footer', {
        duration: 2000,
        origin: 'top',
        distance: '-100px'
    });

    window.sr = ScrollReveal();
    sr.reveal('.navbar', {
        duration: 2000,
        origin: 'bottom',
        distance: '-100px'
    });

    function ejecutarEnlace(){
        var enlace= document.getElementById('miEnlace');
        enlace.click();    
    }

    function cargarContenido(pagina){
        //Utiliz AJAX para cargar el contenido de la Pagina seleccionada
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                document.getElementById("content").innerHTML = this.responseText;
                alert("It's Work " + this.readyState+" "+this.status);
            }
        };
        xhttp.open("GET",pagina,true);
        xhttp.send();
    }

