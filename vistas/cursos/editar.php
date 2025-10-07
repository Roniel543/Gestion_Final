<div class="card">
  <div class="card-header">
    Editar Curso
  </div>
  <div class="card-body">

    <form action="" method="POST" class="border p-4" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="id" class="form-label">ID</label>
        <input 
            type="text"
            class="form-control"
            value="<?php echo $cuso->getID(); ?>"
            name="id"
            id="id"
            placeholder="ID"
        />
      </div>

      <div class="mb-3">
        <label for="nombres" class="form-label">Nombre de Curso</label>
        <input 
            type="text"
            class="form-control"
            value="<?php echo $cuso->getNombreCurso(); ?>"
            name="nombre_curso"
            id="nombre_curso"
            placeholder="Nombre de Curso"
        />
      </div>

      <button type="submit" class="btn btn-primary">Guardar</button>
      <a href="?controlador=cursos&accion=inicio" class="btn btn-danger">Cancelar</a>

    </form>

  </div>

</div>