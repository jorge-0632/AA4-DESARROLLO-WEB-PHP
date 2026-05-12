/*
VALIDACIONES Y EFECTOS
*/

const formulario = document.querySelector("form");

const fila =
document.querySelector("input[name='fila']");

const puesto =
document.querySelector("input[name='puesto']");

/*
VALIDAR FORMULARIO
*/

formulario.addEventListener(
"submit",
function(e){

    let filaValor =
    parseInt(fila.value);

    let puestoValor =
    parseInt(puesto.value);

    /*
    VALIDAR FILA
    */

    if(
        filaValor < 1 ||
        filaValor > 5
    ){

        e.preventDefault();

        Swal.fire({

            icon:'error',

            title:'Fila inválida',

            text:
            'La fila debe estar entre 1 y 5',

            background:'#1e293b',

            color:'#ffffff',

            confirmButtonColor:'#38bdf8'
        });

        return;
    }

    /*
    VALIDAR ASIENTO
    */

    if(
        puestoValor < 1 ||
        puestoValor > 5
    ){

        e.preventDefault();

        Swal.fire({

            icon:'error',

            title:'Asiento inválido',

            text:
            'El asiento debe estar entre 1 y 5',

            background:'#1e293b',

            color:'#ffffff',

            confirmButtonColor:'#38bdf8'
        });

        return;
    }

});

/*
SELECCIONAR ASIENTO
*/

const asientos =
document.querySelectorAll(".asiento");

asientos.forEach(asiento => {

    asiento.addEventListener(
    "click",
    function(){

        /*
        QUITAR SELECCIÓN
        */

        asientos.forEach(a => {

            a.classList.remove(
                "seleccionado"
            );

        });

        /*
        AGREGAR SELECCIÓN
        */

        this.classList.add(
            "seleccionado"
        );

        /*
        OBTENER DATOS
        */

        let filaSeleccionada =
        this.dataset.fila;

        let puestoSeleccionado =
        this.dataset.puesto;

        /*
        LLENAR INPUTS
        */

        fila.value =
        filaSeleccionada;

        puesto.value =
        puestoSeleccionado;

    });

});