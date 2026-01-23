<?php include "formulario.php"; ?>

<?php if (isset($_SESSION['mensaje'])): ?>
    <script>alert("<?= $_SESSION['mensaje'] ?>");</script>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Peligro</th>
    <th>Salud</th>
    <th>Extra</th>
    <th>Acción</th>
</tr>

<?php foreach ($criaturas as $id => $c): ?>
<tr style="background: <?= $c->getPeligrosidad() > 7 ? '#f88' : '#8f8' ?>">
    <td><?= $c->getNombre() ?></td>
    <td><?= $c->getPeligrosidad() ?></td>
    <td><?= $c->getSalud() ?></td>
    <td><?= $c->getExtra() ?></td>
    <td><a href="?eliminar=<?= $id ?>">Liberar</a></td>
</tr>
<?php endforeach; ?>
</table>
