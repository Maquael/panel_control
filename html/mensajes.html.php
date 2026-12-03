<h1>Mensajes</h1>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Nombre Completo</th>
            <th>Email</th>
            <th>Asunto</th>
            <th>Mensaje</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($mensajes as $mensaje): ?>
            <tr>
                <td><?= $mensaje['nombre_completo'] ?></td>
                <td><?= $mensaje['email'] ?></td>
                <td><?= $mensaje['asunto'] ?></td>
                <td><?= $mensaje['mensaje'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>