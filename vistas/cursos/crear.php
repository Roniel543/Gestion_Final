<div class="card mt-5">
  <div class="card-header">Crear Cursos</div>
  <div>
    <form action="" method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label for="nombre_curso" class="form-label">Nombre de Curso</label>
        <input 
          type="text" 
          class="form-control"
          name="nombre_curso"
          id="nombre_curso"
          aria-describedby="helpId"
          placeholder="Nombre de Curso"
        /> 
      </div>


      <button class="btn btn-primary" type="submit" name="crear_alumno">Guardar</button>
      <a href="?controlador=profesores&accion=inicio" class="btn btn-danger">Inicio</a>
    </form>
  </div>
  <div class="card-footer text-muted">Footer</div>
</div>






