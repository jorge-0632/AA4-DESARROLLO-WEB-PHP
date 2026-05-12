<?php
/*
Autor: Jorge Hernández
Programa: DESARROLO WEB CON PHP
Evidencia: AA4 - Uso de formularios para transferencia
Archivo principal: index.php
*/

require_once "Funciones/datos.php";
require_once "Funciones/vista.php";

/*
Si es la primera vez que se abre la página,
se crea el teatro completamente libre.
*/

if (!isset($_POST["datosTeatro"])) {

    $teatro = crearTeatro();

} else {

    $teatro = convertirCadenaAMatriz(
        $_POST["datosTeatro"]
    );
}

$mensaje = "";

/*
Procesar operación
*/

if (
    isset($_POST["fila"]) &&
    isset($_POST["puesto"]) &&
    isset($_POST["accion"])
) {

    $fila = intval($_POST["fila"]) - 1;

    $puesto = intval($_POST["puesto"]) - 1;

    $accion = $_POST["accion"];

    $resultado = procesarOperacion(
        $teatro,
        $fila,
        $puesto,
        $accion
    );

    $teatro = $resultado["teatro"];

    $mensaje = $resultado["mensaje"];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Teatro Virtual</title>

    <!-- CSS -->
    <link rel="stylesheet" href="estilos.css">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

    <div class="contenedor">

        <h1>🎭 TEATRO VIRTUAL</h1>

        <div class="pantalla">

            PANTALLA

        </div>

        <!-- MOSTRAR TEATRO -->
        <?php mostrarTeatro($teatro); ?>

        <!-- FORMULARIO -->

        <form method="POST">

            <div class="grupo">

                <label>Fila:</label>

                <input
                    type="number"
                    name="fila"
                    min="1"
                    max="5"
                    placeholder="Ingrese fila"
                    required>

            </div>

            <div class="grupo">

                <label>Puesto:</label>

                <input
                    type="number"
                    name="puesto"
                    min="1"
                    max="5"
                    placeholder="Ingrese asiento"
                    required>

            </div>

            <div class="grupo">

                <label>Acción:</label>

                <select name="accion" required>

                    <option value="reservar">
                        Reservar
                    </option>

                    <option value="comprar">
                        Comprar
                    </option>

                    <option value="liberar">
                        Liberar
                    </option>

                </select>

            </div>

            <!-- TEXTAREA OCULTO -->

            <textarea
                name="datosTeatro"
                style="display:none;"><?php echo convertirMatrizACadena($teatro); ?></textarea>

            <button type="submit">

                Procesar Operación

            </button>

        </form>

    </div>

    <!-- ALERTAS -->

    <?php if ($mensaje != "") { ?>

        <script>

            let icono = "info";

            <?php

            if (
                strpos($mensaje, "correctamente") !== false ||
                strpos($mensaje, "compra") !== false ||
                strpos($mensaje, "reservada") !== false
            ) {

                echo 'icono = "success";';
            }

            elseif (
                strpos($mensaje, "no válida") !== false ||
                strpos($mensaje, "vendida") !== false
            ) {

                echo 'icono = "error";';
            }

            ?>

            Swal.fire({

                title: 'Teatro Virtual',

                text: '<?php echo $mensaje; ?>',

                icon: icono,

                confirmButtonText: 'Aceptar',

                background: '#1e293b',

                color: '#ffffff',

                confirmButtonColor: '#38bdf8',

                backdrop: `
                    rgba(15,23,42,0.8)
                `
            });

        </script>

    <?php } ?>

    <!-- ENLACE A JAVASCRIPT -->
    <script src="script.js"></script>

</body>

</html>