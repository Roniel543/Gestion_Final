<?php

// Carga dinámica del archivo del controlador según el nombre recibido
// Ej.: si $controlador = "alumnos" → incluye controladores/controlador_alumnos.php
include_once("controladores/controlador_".$controlador.".php");

// Construye el nombre de la clase: "Controlador" + ucfirst($controlador)
// Ej.: "alumnos" → "ControladorAlumnos"
$objControlador= "Controlador".ucfirst($controlador);

// Crea una instancia del controlador calculado
// Ej.: new ControladorAlumnos()
$controlador= new $objControlador();

// Invoca el método (acción) solicitado dinámicamente
// Ej.: $accion = "inicio" → $controlador->inicio();
$controlador->$accion();

?>
