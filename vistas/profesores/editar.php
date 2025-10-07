<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Editar Profesor</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?controlador=profesores&accion=editar">
                        <input type="hidden" name="id" value="<?php echo $profesor->getId(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombres" class="form-label">Nombres *</label>
                                <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $profesor->getNombres(); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="apellidos" class="form-label">Apellidos *</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $profesor->getApellidos(); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección *</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $profesor->getDireccion(); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo $profesor->getTelefono(); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $profesor->getEmail(); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dni" class="form-label">DNI *</label>
                                <input type="text" class="form-control" id="dni" name="dni" value="<?php echo $profesor->getDni(); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="anios_experiencia" class="form-label">Años de Experiencia *</label>
                                <input type="number" class="form-control" id="anios_experiencia" name="anios_experiencia" value="<?php echo $profesor->getAniosExperiencia(); ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cursos" class="form-label">Cursos *</label>
                            <textarea class="form-control" id="cursos" name="cursos" rows="3" placeholder="Ingrese los cursos que imparte el profesor" required><?php echo $profesor->getCursos(); ?></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?controlador=profesores&accion=inicio" class="btn btn-secondary me-md-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar Profesor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
