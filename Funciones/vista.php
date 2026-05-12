<?php

/*
Funciones de presentación visual
*/

function mostrarTeatro($teatro)
{
    echo "<table class='teatro'>";

    /*
    ENCABEZADOS
    */

    echo "<tr>";

    echo "<th></th>";

    for ($i = 1; $i <= 5; $i++) {

        echo "<th>Asiento $i</th>";
    }

    echo "</tr>";

    /*
    FILAS
    */

    for ($i = 0; $i < 5; $i++) {

        echo "<tr>";

        echo "<th>Fila " . ($i + 1) . "</th>";

        for ($j = 0; $j < 5; $j++) {

            $estado = $teatro[$i][$j];

            $clase = "";

            /*
            CLASE SEGÚN ESTADO
            */

            if ($estado == "L") {

                $clase = "libre";
            }

            elseif ($estado == "R") {

                $clase = "reservado";
            }

            else {

                $clase = "vendido";
            }

            echo "

            <td
            class='$clase asiento'

            data-fila='" . ($i + 1) . "'

            data-puesto='" . ($j + 1) . "'>

            $estado

            </td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}