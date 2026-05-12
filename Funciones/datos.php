<?php

/*
Autor: Jorge Hernández
Programa: DESARROLO WEB CON PHP
Evidencia: AA4 - Uso de formularios para transferencia
Archivo: datos.php
*/

/*
CREAR TEATO
*/

function crearTeatro()
{
    $teatro = [];

    for ($i = 0; $i < 5; $i++) {

        for ($j = 0; $j < 5; $j++) {

            $teatro[$i][$j] = "L";
        }
    }

    return $teatro;
}

/*
=========================================
MATRIZ A CADENA
=========================================
*/

function convertirMatrizACadena($matriz)
{
    return serialize($matriz);
}

/*
CADENA A MATRIZ
*/

function convertirCadenaAMatriz($cadena)
{
    $matriz = unserialize(trim($cadena));

    if ($matriz === false) {

        return crearTeatro();
    }

    return $matriz;
}

/*
PROCESAR OPERACIONE
*/

function procesarOperacion(
    $teatro,
    $fila,
    $puesto,
    $accion
) {

    $mensaje = "";

    /*
    VALIDAR POSICIÓN
    */

    if (!isset($teatro[$fila][$puesto])) {

        $mensaje =
            "La fila o el asiento no existen.";

        return [

            "teatro" => $teatro,

            "mensaje" => $mensaje
        ];
    }

    /*
    ESTADO ACTUAL
    */

    $estadoActual = $teatro[$fila][$puesto];

    /*
    =========================================
    SILLA LIBRE
    =========================================
    */

    if ($estadoActual == "L") {

        if ($accion == "reservar") {

            $teatro[$fila][$puesto] = "R";

            $mensaje =
                "La silla fue reservada correctamente.";
        }

        elseif ($accion == "comprar") {

            $teatro[$fila][$puesto] = "V";

            $mensaje =
                "La silla fue comprada correctamente.";
        }

        elseif ($accion == "liberar") {

            $mensaje =
                "La silla ya está libre.";
        }
    }

    /*
    =========================================
    SILLA RESERVADA
    =========================================
    */

    elseif ($estadoActual == "R") {

        if ($accion == "comprar") {

            $teatro[$fila][$puesto] = "V";

            $mensaje =
                "La reserva fue convertida en compra.";
        }

        elseif ($accion == "liberar") {

            $teatro[$fila][$puesto] = "L";

            $mensaje =
                "La silla fue liberada correctamente.";
        }

        elseif ($accion == "reservar") {

            $mensaje =
                "La silla ya está reservada.";
        }
    }

    /*
   
    SILLA VENDID
    */

    elseif ($estadoActual == "V") {

        if ($accion == "comprar") {

            $mensaje =
                "La silla ya fue vendida.";
        }

        else {

            $mensaje =
                "Operación no válida. Una silla vendida no puede modificarse.";
        }
    }

    /*
    RETORNAR DATOS
    */

    return [

        "teatro" => $teatro,

        "mensaje" => $mensaje
    ];
}