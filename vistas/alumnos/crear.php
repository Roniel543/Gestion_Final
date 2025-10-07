<div class="card mt-5">
  <div class="card-header">Crear Alumnos</div>
  <div>
    <form action="" method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input 
          type="text" 
          class="form-control"
          name="nombres"
          id="nombres"
          aria-describedby="helpId"
          placeholder="Nombres"
        /> 
      </div>

      <div class="mb-3">
        <label for="apellidos" class="form-label">Apellidos</label> 
        <input 
          type="text"   
          name="apellidos" 
          class="form-control"
          id="apellidos"
          placeholder="Apellidos"
        />
      </div>

      <div class="mb-3">
        <label for="direccion" class="form-label">Direccion</label>
        <input 
          type="text" 
          name="direccion" 
          class="form-control"
          id="direccion"
          placeholder="Direccion"
        />
      </div>

      <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input 
          type="text" 
          name="telefono" 
          class="form-control"
          id="telefono"
          placeholder="Telefono"
        />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input 
          type="email" 
          name="email" 
          class="form-control"
          id="email"
          placeholder="Email"
        />
      </div>

      <div>
        <label for="foto" class="form-label">Foto</label>
        <input 
            type="file"
            class="form-control"
            name="foto"
            id="foto"
            placeholder="Foto"
            accept="image/*"
        >
      </div>
      
      <div>
        <label for="cursos" class="form-label">Cursos del alumno</label>
        <select multiple class="form-select" name="cursos[]" id="listaCursos"> 
          <?php foreach($todoslosCursos as $cuso):?>
            <option value="<?php echo $cuso['id']; ?>"><?php echo $cuso['nombre_curso']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button class="btn btn-primary" type="submit" name="crear_alumno">Guardar</button>
      <a href="?controlador=alumnos&accion=inicio" class="btn btn-danger">Inicio</a>
    </form>
  </div>
  <div class="card-footer text-muted">Footer</div>
</div>






