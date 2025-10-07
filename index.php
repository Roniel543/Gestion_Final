
<?php
// index.php
// Aquí se definen controlador y acción por defecto (si no vienen en la URL)

// Este archivo es el punto de entrada de la app.
// Lee los parámetros GET "controlador" y "accion" desde la URL, por ejemplo:
//   index.php?controlador=alumnos&accion=inicio
// Si no vienen (o vienen vacíos), usa valores por defecto: paginas/inicio

if (isset($_GET["controlador"]) && isset($_GET["accion"])) {

    if ($_GET["controlador"] != "" && $_GET["accion"] != "") {

        // Caso 1: Vienen controlador y acción válidos desde la URL
        // Ej.: controlador=alumnos, accion=inicio
        $controlador = $_GET["controlador"];
        $accion = $_GET["accion"];

    } else {

        // Caso 2: Los parámetros existen pero están vacíos → usar valores por defecto
        $controlador = "paginas";
        $accion = "inicio";
        echo $controlador . $accion;
    }
} else {
    // Caso 3: No vienen parámetros en la URL → usar valores por defecto
    $controlador = "paginas";
    $accion = "inicio";
}

// Cargamos la plantilla principal
// La plantilla incluirá el ruteador, que usará $controlador y $accion
require_once("./vistas/template.php");
