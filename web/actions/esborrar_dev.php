<?php
// actions/esborrar_dev.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ejecutamos la eliminación en el modelo
    eliminar_dev($pdo, $id);
}

header("Location: ../views/llista_devs.php");
exit();
?>
