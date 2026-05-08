<?php
// actions/desar_dev.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

// Verificamos que los datos vengan por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom'])) {
    $nom = $_POST['nom'];
    
    // Llamamos a la función del modelo (que usa consultas preparadas)
    insertar_dev($pdo, $nom);
}

// Redirigimos siempre al listado de desarrolladores
header("Location: ../views/llista_devs.php");
exit();
?>
