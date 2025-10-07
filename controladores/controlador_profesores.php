<?php 
include_once("./modelos/Profesores.php");
include_once("./conexion.php");

class ControladorProfesores{
    public function inicio(){
        $listaProfesores=[];
        $conexionBD= BD::crearInstancia();
        $sql= $conexionBD->query("SELECT * FROM profesores");

        foreach($sql->fetchAll() as $profesor){
            $listaProfesores[]= new Profesores($profesor['id'], $profesor['nombres'], $profesor['apellidos'], $profesor['direccion'], $profesor['telefono'], $profesor['email'], $profesor['cursos'], $profesor['dni'], $profesor['anios_experiencia'] );
        }

        require_once("./vistas/profesores/inicio.php");
    }

    public function crear(){
        $conexionBD= BD::crearInstancia();
        if($_POST){
            $nombres= $_POST['nombres'];
            $apellidos = $_POST['apellidos'];
            $direccion = $_POST['direccion'];
            $telefono = $_POST['telefono'];
            $email = $_POST['email'];
            $cursos = $_POST['cursos'];
            $dni = $_POST['dni'];
            $anios_experiencia = $_POST['anios_experiencia'];

            $sql = $conexionBD->prepare("INSERT INTO profesores (nombres, apellidos, direccion, telefono, email, cursos, dni, anios_experiencia) VALUES (?,?,?,?,?,?,?,?)");
            $sql->bindParam(1, $nombres);
            $sql->bindParam(2, $apellidos);
            $sql->bindParam(3, $direccion);
            $sql->bindParam(4, $telefono);
            $sql->bindParam(5, $email);
            $sql->bindParam(6, $cursos);
            $sql->bindParam(7, $dni);
            $sql->bindParam(8, $anios_experiencia);
            $sql->execute();
            header("Location: index.php?controlador=profesores&accion=inicio");
        }
        require_once("./vistas/profesores/crear.php");
    }

    public function editar(){

        if($_SERVER['REQUEST_METHOD']=== 'GET'){
            $id = $_GET['id'];
            $conexionBD = BD::crearInstancia();
            $sql = $conexionBD->prepare("SELECT * FROM profesores WHERE id=?");
            $sql->bindParam(1, $id);
            $sql->execute();
            $profesorBD = $sql->fetch();
            $profesor = new Profesores(
                $profesorBD['id'],
                $profesorBD['nombres'],
                $profesorBD['apellidos'],
                $profesorBD['direccion'],
                $profesorBD['telefono'],
                $profesorBD['email'],
                $profesorBD['cursos'],
                $profesorBD['dni'],
                $profesorBD['anios_experiencia']
            );
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $id=$_POST['id'];
            $nombres=$_POST['nombres'];
            $apellidos=$_POST['apellidos'];
            $direccion=$_POST['direccion'];
            $telefono=$_POST['telefono'];
            $email=$_POST['email'];
            $cursos=$_POST['cursos'];
            $dni=$_POST['dni'];
            $anios_experiencia=$_POST['anios_experiencia'];

            $conexionBD= BD::crearInstancia();
            
            $sql= $conexionBD->prepare("UPDATE profesores SET
            nombres=?,
            apellidos=?,
            direccion=?,
            telefono=?,
            email=?,
            cursos=?,
            dni=?,
            anios_experiencia=? WHERE id=?");

            $sql->bindParam(1, $nombres);
            $sql->bindParam(2, $apellidos);
            $sql->bindParam(3, $direccion);
            $sql->bindParam(4, $telefono);
            $sql->bindParam(5, $email);
            $sql->bindParam(6, $cursos);
            $sql->bindParam(7, $dni);
            $sql->bindParam(8, $anios_experiencia);
            $sql->bindParam(9, $id);
            $sql->execute();

            header("Location:./?controlador=profesores&accion=inicio");
        }

        require_once("./vistas/profesores/editar.php");
    }

    public function eliminar(){
        $id=$_GET['id'];
        $conexionBD= BD::crearInstancia();
        $sql= $conexionBD->prepare("DELETE FROM profesores WHERE id=?");
        $sql->bindParam(1, $id);
        $sql->execute();
        header("Location:./?controlador=profesores&accion=inicio");
    }
}
?>
