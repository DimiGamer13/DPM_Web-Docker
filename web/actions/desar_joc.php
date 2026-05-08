<?php
// actions/desar_joc.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recogemos los datos del formulario
    $id = !empty($_POST['id']) ? $_POST['id'] : null;
    $titol = $_POST['titol'];
    $genere = $_POST['genere'];
    $preu = $_POST['preu'];
    $data = $_POST['data_llançament'];
    $dev_id = $_POST['desenvolupador_id'];

    // Si hay ID actualizamos, si no insertamos (lógica en el modelo)
    upsert_videojoc($pdo, $titol, $genere, $preu, $data, $dev_id, $id);
}

// Redirigimos al listado principal de juegos
header("Location: ../views/llista.php");
exit();
?>
