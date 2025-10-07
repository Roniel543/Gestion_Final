<div class="d-flex justify-content-end mb-3 mt-5">
    <a href="?controlador=alumnos&accion=crear" class="btn btn-success">
        ➕ Nuevo Alumno
    </a>
</div>
<div class="table-responsive mt-5">
    <table class="table border">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombres</th>
                <th scope="col">Apellidos</th>
                <th scope="col">Dirección</th>
                <th scope="col">Telefono</th>
                <th scope="col">Email</th>
                <th scope="col">Foto</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($listaAlumnos as $alumnos) { ?>    
            <tr class="">
                <td scope="row"><?php echo $alumnos->getID(); ?></td>
                <td><?php echo $alumnos->getNombre(); ?></td>
                <td><?php echo $alumnos->getApellidos(); ?></td>
                <td><?php echo $alumnos->getDireccion(); ?></td>
                <td><?php echo $alumnos->getTelefono(); ?></td>
                <td><?php echo $alumnos->getEmail(); ?></td>
                <td><?php if(!empty($alumnos->getFoto())):?>
                    <img width="30%" src="imagenes/<?php echo $alumnos->getFoto(); ?>" />
                    <?php else: ?>
                    <img width="30%" src="imagenes/sinfoto.png" alt=""/>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if(!empty($alumnos->cursos)): ?>
                    <ul>
                        <?php foreach($alumnos->cursos as $cuso):?>
                            <li><?php echo $cuso['nombre_curso']; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p>No hay cursos asignados</p>
                    <?php endif; ?>
                </td>
                <td>
                    <a 
                        href="?controlador=alumnos&accion=editar&id=<?php echo $alumnos->getID(); ?>"
                        class="btn btn-warning"    
                        >Editar
                    </a>
                </td>
                <td>
                    <a 
                        href="?controlador=alumnos&accion=eliminar&id=<?php echo $alumnos->getID(); ?>"
                        class="btn btn-danger"    
                        >Eliminar
                    </a>
                </td>
            </tr>
        <?php } ?>    
        </tbody>
    </table>
</div>