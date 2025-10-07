<?php 
include_once("./modelos/Alumnos.php");
include_once("./conexion.php");

class ControladorAlumnos{
    public function inicio(){
        $listaAlumnos=[];
        $conexionBD= BD::crearInstancia();



        $sql= $conexionBD->query("SELECT * FROM alumnos");

        foreach($sql->fetchAll() as $alumno){
            $alumnoObj= new Alumnos(
                $alumno['id'], 
                $alumno['nombre'], 
                $alumno['apellidos'], 
                $alumno['direccion'], 
                $alumno['telefono'], 
                $alumno['email'], 
                $alumno['foto'],
                [] // Array vacío para cursos inicialmente
            );

            //Cursos del estudiante
            $sqlCursos = $conexionBD->prepare("SELECT c. * FROM cursos c INNER JOIN alumnos_cursos ac ON c.id = ac.id_curso WHERE ac.id_alumno = :id_alumno");
            $sqlCursos->bindParam(':id_alumno' , $alumno['id']);
            $sqlCursos->execute();
            $cursosAlumno = $sqlCursos->fetchAll();

            //Asigna cursos al objeto 
            $alumnoObj->setCursos($cursosAlumno);
            $listaAlumnos[] = $alumnoObj;
        }

        require_once("./vistas/alumnos/inicio.php");
    }

    public function crear(){
        $conexionBD= BD::crearInstancia();
        
        // Obtener todos los cursos para el formulario
        $sqlCursos = $conexionBD->query("SELECT * FROM cursos");
        $todoslosCursos = $sqlCursos->fetchAll(PDO::FETCH_ASSOC);
        
        if($_POST){
            $nombre= $_POST['nombres'];
            $apellidos = $_POST['apellidos'];
            $direccion = $_POST['direccion'];
            $telefono = $_POST['telefono'];
            $email = $_POST['email'];

            $foto = isset($_FILES['foto']['name'] )? $_FILES['foto']['name'] : "";
            $fechaActual = new DateTime();
            $nombreFoto = ($fechaActual->getTimestamp()). "_".$foto;
            var_dump($nombreFoto);
            $tmp_nombre=$_FILES['foto']['tmp_name'];
            if(isset($tmp_nombre) && !empty($tmp_nombre)){
                move_uploaded_file($tmp_nombre, "imagenes/". $nombreFoto);
            }
           


            $sql = $conexionBD->prepare("INSERT INTO alumnos (nombre, apellidos, direccion, telefono, email, foto) VALUES (?,?,?,?,?,?)");
            $sql->bindParam(1, $nombre);
            $sql->bindParam(2, $apellidos);
            $sql->bindParam(3, $direccion);
            $sql->bindParam(4, $telefono);
            $sql->bindParam(5, $email);
            $sql->bindParam(6, $nombreFoto);
            $sql->execute();

        $idAlumno = $conexionBD->lastInsertId();            
        if (!empty($_POST['cursos'])) {
            foreach ($_POST['cursos'] as $idCurso) {
            $sqlCurso = $conexionBD->prepare("INSERT INTO alumnos_cursos (id_alumno, id_curso)
            VALUES (?, ?)");
            $sqlCurso->bindParam(1, $idAlumno);
            $sqlCurso->bindParam(2, $idCurso);
            $sqlCurso->execute();
            }
        }
            header("Location: index.php?controlador=alumnos&accion=inicio");
        }
        require_once("./vistas/alumnos/crear.php");
    }

    public function editar(){
        $conexionBD = BD::crearInstancia();
        
        // Obtener todos los cursos para el formulario
        $sqlCursos = $conexionBD->query("SELECT * FROM cursos");
        $todoslosCursos = $sqlCursos->fetchAll(PDO::FETCH_ASSOC);

        if($_SERVER['REQUEST_METHOD']=== 'GET'){
            $id = $_GET['id'];
            $sql = $conexionBD->prepare("SELECT * FROM alumnos WHERE id=?");
            $sql->bindParam(1, $id);
            $sql->execute();
            $alumnoBD = $sql->fetch();
            $alumno = new Alumnos(
                $alumnoBD['id'],
                $alumnoBD['nombre'],
                $alumnoBD['apellidos'],
                $alumnoBD['direccion'],
                $alumnoBD['telefono'],
                $alumnoBD['email'],
                $alumnoBD['foto'],
                [] // Array vacío para cursos inicialmente
            );

            // 2. obtener todos los cursos
            $sqlCursos = $conexionBD->query("SELECT * FROM cursos"); 
            $todosLosCursos = $sqlCursos->fetchAll(PDO::FETCH_ASSOC);

            // 3. Obtener los cursos del alumno (solo los ID's)
            $sqlCursosAlumno = $conexionBD->prepare("SELECT id_curso FROM alumnos_cursos WHERE id_alumno = ?"); 
            $sqlCursosAlumno->bindParam(1, $id);
            $sqlCursosAlumno->execute();
            $cursosAlumno = $sqlCursosAlumno->fetchAll(PDO::FETCH_COLUMN, 0); // array de ID's
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $id=$_POST['id'];
            $nombre=$_POST['nombres'];
            $apellidos=$_POST['apellidos'];
            $direccion=$_POST['direccion'];
            $telefono=$_POST['telefono'];
            $email=$_POST['email'];

            $conexionBD= BD::crearInstancia();
            
            $sql= $conexionBD->prepare("UPDATE alumnos SET
            nombre=?,
            apellidos=?,
            direccion=?,
            telefono=?,
            email=? WHERE id=?");

            $sql->bindParam(1, $nombre);
            $sql->bindParam(2, $apellidos);
            $sql->bindParam(3, $direccion);
            $sql->bindParam(4, $telefono);
            $sql->bindParam(5, $email);
            $sql->bindParam(6, $id);
            $sql->execute();

            $foto=isset($_FILES['foto']['name'])? $_FILES['foto']['name']: "" ;
            $tmp_nombre=$_FILES['foto']['tmp_name'];
            if($tmp_nombre!=""){
                $fechaActual = new DateTime();
                $nombreFoto = ($fechaActual->getTimestamp())."_". $foto;

                $tmp_nombre=$_FILES['foto']['tmp_name'];
                    if(isset($tmp_nombre) && !empty($tmp_nombre)){

                        move_uploaded_file($tmp_nombre, "imagenes/" .$nombreFoto);

                    }

                    $sql= $conexionBD->prepare("UPDATE alumnos SET
                    foto=? WHERE id=?");
                    $sql->bindParam(1, $nombreFoto);

                    $sql->bindparam(2, $id);
                    $sql->execute();
            }

            
            // Actualizar cursos del alumno
            // 1. Eliminar todos los cursos actuales del alumno
            $sqlEliminarCursos = $conexionBD->prepare("DELETE FROM alumnos_cursos WHERE id_alumno = ?");
            $sqlEliminarCursos->bindParam(1, $id);
            $sqlEliminarCursos->execute();

            // 2. Insertar los nuevos cursos seleccionados
            if (!empty($_POST['cursos'])) {
                foreach ($_POST['cursos'] as $idCurso) {
                    $sqlCurso = $conexionBD->prepare("INSERT INTO alumnos_cursos (id_alumno, id_curso) VALUES (?, ?)");
                    $sqlCurso->bindParam(1, $id);
                    $sqlCurso->bindParam(2, $idCurso);
                    $sqlCurso->execute();
                }
            }

            header("Location:./?controlador=alumnos&accion=inicio");
        }

        require_once("./vistas/alumnos/editar.php");
    }

    public function eliminar(){
        $id=$_GET['id'];
        $conexionBD= BD::crearInstancia();

        
        $sqlCursos = $conexionBD->prepare("DELETE FROM alumnos_cursos
        WHERE id_alumno=?");
        $sqlCursos->bindParam(1, $id);
        $sqlCursos->execute();


        $sql= $conexionBD->prepare("DELETE FROM alumnos WHERE id=?");
        $sql->bindParam(1, $id);
        $sql->execute();
        header("Location:./?controlador=alumnos&accion=inicio");
    }
}
?>
