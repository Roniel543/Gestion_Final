<?php
class Cursos{
    private $id;
    private $nombre_curso;


    public function __construct($id, $nombre_curso){
        $this->id = $id;
        $this->nombre_curso = $nombre_curso;
    }

    public function getID(){
        return $this->id;
    }

    public function getNombreCurso(){
        return $this->nombre_curso;
    }

    public function setNombreCurso($nombre_curso){
        $this->nombre_curso = $nombre_curso;
        return $this->nombre_curso;
    }

    public function setID($id){
        $this->id = $id;
    }
}



?>