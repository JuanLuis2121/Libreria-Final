<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$query = $pdo->query("SELECT titulo, tipo, fecha_pub, precio FROM titulos LIMIT 20");
$libros = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Libros Disponibles</h2>

<div class="table-responsive">
    <table class="table catalog-table align-middle">
        <thead>
            <tr>
                <th>Título</th>
                <th>Tipo</th>
                <th>Fecha de Publicación</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($libros as $libro): ?>
                <tr>
                    <td class="fw-semibold">
                        <?= htmlspecialchars($libro['titulo']); ?>
                    </td>

                    <td>
                        <span class="tag"><?= htmlspecialchars($libro['tipo']); ?></span>
                    </td>

                    <td>
                        <?= htmlspecialchars($libro['fecha_pub']); ?>
                    </td>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
