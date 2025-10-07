<div class="card">
  <div class="card-header">
    Editar Alumno
  </div>
  <div class="card-body">

    <form action="" method="POST" class="border p-4" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="id" class="form-label">ID</label>
        <input 
            type="text"
            class="form-control"
            value="<?php echo $alumno->getID(); ?>"
            name="id"
            id="id"
            placeholder="Nombres"
        />
      </div>

      <div class="mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input 
            type="text"
            class="form-control"
            value="<?php echo $alumno->getNombre(); ?>"
            name="nombres"
            id="nombres"
            placeholder="Nombres"
        />
      </div>

      <div class="mb-3">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input 
            type="text"
            class="form-control"
            name="apellidos"
            id="apellidos"
            value="<?php echo $alumno->getApellidos(); ?>"
            placeholder="Apellidos"
        />
      </div>

      <div class="mb-3">
        <label for="direccion" class="form-label">Direccion</label>
        <input 
            type="text"
            class="form-control"
            name="direccion"
            id="direccion"
            value="<?php echo $alumno->getDireccion(); ?>"
            placeholder="Direccion"
        />
      </div>
      
      <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input 
            type="text"
            class="form-control"
            name="telefono"
            id="telefono"
            value="<?php echo $alumno->getTelefono(); ?>"
            placeholder="Telefono"
        />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input 
            type="email"
            class="form-control"
            name="email"
            id="email"
            value="<?php echo $alumno->getEmail(); ?>"
            placeholder="Email"
        />
      </div>

      <div class="mb-3">
        <label for="foto" class="form-label">Foto</label>
        <img  alt="asd" src="imagenes/<?php echo $alumno->getFoto();  ?>"
              width="100" height="100"
        />
        <br/>
        
        <input 
          type="file"
          class="form-control"
          name="foto"
          id="foto"
          placeholder="Foto"
          accept="imagenes/*"
        >

      </div>
      
      <div class="mb-3">
        <label for="cursos" class="form-label">Cursos del alumno</label>
        <select multiple class="form-select" name="cursos[]" id="listaCursos"> 
          <?php foreach($todoslosCursos as $cuso):?>
            <option value="<?= $cuso['id']; ?>" 
              <?php echo (in_array($cuso['id'], $cursosAlumno)) ? 'selected' : ''; ?>>
              <?php echo $cuso['nombre_curso']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Guardar</button>
      <a href="?controlador=alumnos&accion=inicio" class="btn btn-danger">Cancelar</a>

    </form>

  </div>

</div>