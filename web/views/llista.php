<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';
include 'header.php';

$jocs = get_all_videojocs($pdo);
?>

<h2>Catàleg complet de videojocs</h2>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Gènere</th>
            <th>Preu</th>
            <th>Llançament</th>
            <th>Desenvolupador</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jocs as $j): ?>
        <tr>
            <td><?= $j['id'] ?></td>
            <td><?= htmlspecialchars($j['titol']) ?></td>
            <td><?= htmlspecialchars($j['genere']) ?></td>
            <td><?= number_format($j['preu'], 2) ?>€</td>
            <td><?= date('d/m/Y', strtotime($j['data_llancament'])) ?></td>
            <td><?= htmlspecialchars($j['dev_nom'] ?? 'Desconegut') ?></td>
            <td>
                <a href="formulari_joc.php?id=<?= $j['id'] ?>">Editar</a> | 
                <a href="../actions/esborrar_joc.php?id=<?= $j['id'] ?>" onclick="return confirm('Segur?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
