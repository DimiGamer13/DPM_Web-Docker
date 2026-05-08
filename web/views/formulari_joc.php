<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

$joc = null;
if (isset($_GET['id'])) {
    $joc = get_videojoc_by_id($pdo, $_GET['id']);
}

$devs = get_all_devs($pdo);
include 'header.php';
?>

<h2><?= $joc ? "Editar Videojoc" : "Afegir Nou Videojoc" ?></h2>

<form action="../actions/desar_joc.php" method="POST">
    <input type="hidden" name="id" value="<?= $joc['id'] ?? '' ?>">
    
    <p>Títol: <input type="text" name="titol" value="<?= $joc['titol'] ?? '' ?>" required></p>
    <p>Gènere: <input type="text" name="genere" value="<?= $joc['genere'] ?? '' ?>"></p>
    <p>Preu: <input type="number" step="0.01" name="preu" value="<?= $joc['preu'] ?? '' ?>"></p>
    <p>Data: <input type="date" name="data_llançament" value="<?= $joc['llançament'] ?? '' ?>"></p>
    
    <p>Desenvolupador:
        <select name="desenvolupador_id">
            <option value="">-- Selecciona --</option>
            <?php foreach ($devs as $d): ?>
                <option value="<?= $d['id'] ?>" <?= (isset($joc) && $joc['desenvolupador_id'] == $d['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    
    <button type="submit">Desar</button>
    <a href="llista.php">Tornar</a>
</form>

<?php include 'footer.php'; ?>
