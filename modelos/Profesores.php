<?php

class Profesores{
    private $id;
    private $nombres;
    private $apellidos;
    private $direccion;
    private $telefono;
    private $email;
    private $cursos;
    private $dni;
    private $anios_experiencia;

    public function __construct($id, $nombres, $apellidos, $direccion, $telefono, $email, $cursos, $dni, $anios_experiencia){
        $this->id = $id;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->cursos = $cursos;
        $this->dni = $dni;
        $this->anios_experiencia = $anios_experiencia;
    }

    public function getId(){
        return $this->id;
    }

    public function getNombres(){
        return $this->nombres;
    }

    public function getApellidos(){
        return $this->apellidos;
    }

    public function getDireccion(){
        return $this->direccion;
    }

    public function getTelefono(){
        return $this->telefono;
    }

    public function getEmail(){
        return $this->email;
    }

    public function getCursos(){
        return $this->cursos;
    }

    public function getDni(){
        return $this->dni;
    }

    public function getAniosExperiencia(){
        return $this->anios_experiencia;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function setNombres($nombres){
        $this->nombres = $nombres;
    }

    public function setApellidos($apellidos){
        $this->apellidos = $apellidos;
    }

    public function setDireccion($direccion){
        $this->direccion = $direccion;
    }

    public function setTelefono($telefono){
        $this->telefono = $telefono;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function setCursos($cursos){
        $this->cursos = $cursos;
    }

    public function setDni($dni){
        $this->dni = $dni;
    }

    public function setAniosExperiencia($anios_experiencia){
        $this->anios_experiencia = $anios_experiencia;
    }
}

?>
