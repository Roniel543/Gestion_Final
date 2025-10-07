<?php
include_once("./modelos/Cursos.php");
include_once("./conexion.php");

class ControladorCursos{

    public function inicio(){
        $listaCursos = [];
        $conexionBD= BD::crearInstancia();
        $sql= $conexionBD->query("SELECT * FROM cursos");

        foreach($sql->fetchAll() as $cuso){
            $listaCursos[]= new Cursos($cuso['id'], $cuso['nombre_curso']);

        }
        require_once("./vistas/cursos/inicio.php");

    }

    public function crear(){
        $conexionBD= BD::crearInstancia();
        if($_POST){
            $nombre_curso= $_POST['nombre_curso'];
            $sql= $conexionBD->prepare("INSERT INTO cursos (nombre_curso) VALUES (?)");
            $sql->bindParam(1, $nombre_curso);
            $sql->execute();
            header("Location: index.php?controlador=cursos&accion=inicio");

        }
        require_once("./vistas/cursos/crear.php");
    }

    public function editar(){

        if($_SERVER['REQUEST_METHOD']=== 'GET'){
        $id=$_GET['id'];
        $conexionBD= BD::crearInstancia();
        $sql= $conexionBD->prepare("SELECT * FROM cursos WHERE id=?");
        $sql->bindParam(1, $id);
        $sql->execute();
        $cursoBD= $sql->fetch();
        $cuso= new Cursos($cursoBD['id'], $cursoBD['nombre_curso']);
        require_once("./vistas/cursos/editar.php");
    }
    
    if($_SERVER['REQUEST_METHOD']=== 'POST'){
        $id=$_POST['id'];
        $nombre_curso=$_POST['nombre_curso'];
        $conexionBD= BD::crearInstancia();
            $sql= $conexionBD->prepare("UPDATE cursos SET nombre_curso=? WHERE id=?");
            $sql->bindParam(1, $nombre_curso);
            $sql->bindParam(2, $id);
            $sql->execute();
            header("Location: index.php?controlador=cursos&accion=inicio");
        }
        require_once("./vistas/cursos/editar.php");
    }

    public function eliminar(){
        $id=$_GET['id'];
        $conexionBD= BD::crearInstancia();
        $sql= $conexionBD->prepare("DELETE FROM cursos WHERE id=?");
        $sql->bindParam(1, $id);
        $sql->execute();
        header("Location: index.php?controlador=cursos&accion=inicio");
    }

}




?>