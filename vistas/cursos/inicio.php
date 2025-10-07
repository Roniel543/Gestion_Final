<div class="d-flex justify-content-end mb-3 mt-5">
    <a href="?controlador=cursos&accion=crear" class="btn btn-success">
        ➕ Nuevo Curso
    </a>
</div>
<div class="table-responsive mt-5">
    <table class="table border">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre de Curso</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($listaCursos as $cuso) { ?>    
            <tr class="">
                <td scope="row"><?php echo $cuso->getID(); ?></td>
                <td><?php echo $cuso->getNombreCurso(); ?></td>
                <td>
                    <a 
                        href="?controlador=cursos&accion=editar&id=<?php echo $cuso->getID(); ?>"
                        class="btn btn-warning"    
                        >Editar
                    </a>
                </td>
                <td>
                    <a 
                        href="?controlador=cursos&accion=eliminar&id=<?php echo $cuso->getID(); ?>"
                        class="btn btn-danger"    
                        >Eliminar
                    </a>
                </td>
            </tr>
        <?php } ?>    
        </tbody>
    </table>
</div>