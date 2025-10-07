<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Lista de Profesores</h2>
                <a href="index.php?controlador=profesores&accion=crear" class="btn btn-primary">Nuevo Profesor</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Cursos</th>
                            <th>DNI</th>
                            <th>Años Experiencia</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($listaProfesores as $profesor): ?>
                        <tr>
                            <td><?php echo $profesor->getId(); ?></td>
                            <td><?php echo $profesor->getNombres(); ?></td>
                            <td><?php echo $profesor->getApellidos(); ?></td>
                            <td><?php echo $profesor->getDireccion(); ?></td>
                            <td><?php echo $profesor->getTelefono(); ?></td>
                            <td><?php echo $profesor->getEmail(); ?></td>
                            <td><?php echo $profesor->getCursos(); ?></td>
                            <td><?php echo $profesor->getDni(); ?></td>
                            <td><?php echo $profesor->getAniosExperiencia(); ?></td>
                            <td>
                                <a href="index.php?controlador=profesores&accion=editar&id=<?php echo $profesor->getId(); ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="index.php?controlador=profesores&accion=eliminar&id=<?php echo $profesor->getId(); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este profesor?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
