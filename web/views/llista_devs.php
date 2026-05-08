<?php
// views/llista_devs.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

include 'header.php'; 

// Obtenemos los datos pasando la conexión $pdo
$devs = get_all_devs($pdo); 
?>

<h2>Llistat de Desenvolupadors</h2>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom del Desenvolupador</th>
            <th>País d'Origen</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($devs) > 0): ?>
            <?php foreach ($devs as $d): ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><strong><?= htmlspecialchars($d['nom']) ?></strong></td>
                <td><?= htmlspecialchars($d['pais'] ?? 'No indicat') ?></td>
                <td>
                    <a href="formulari_dev.php?id=<?= $d['id'] ?>">Editar</a> | 
                    <a href="../actions/esborrar_dev.php?id=<?= $d['id'] ?>" 
                       onclick="return confirm('Segur que vols eliminar aquest desenvolupador?')">
                       Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No s'han trobat desenvolupadors a la base de dades.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="formulari_dev.php" class="boto">Afegir Nou Desenvolupador</a>

<?php include 'footer.php'; ?>
