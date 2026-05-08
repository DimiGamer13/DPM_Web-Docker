<?php
// actions/esborrar_joc.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Llamamos a la función de borrado del modelo
    eliminar_videojoc($pdo, $id);
}

header("Location: ../views/llista.php");
exit();
?>
