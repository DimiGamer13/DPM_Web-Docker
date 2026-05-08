<?php
// model/desenvolupador_db.php
require_once __DIR__ . '/../config/db.php';

function get_all_devs($pdo) {
    // Retorna tots els desenvolupadors ordenats alfabèticament
    $sql = "SELECT * FROM desenvolupador ORDER BY nom ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function insertar_dev($pdo, $nom) {
    // Inserta un nou desenvolupador
    $sql = "INSERT INTO desenvolupador (nom, pais) VALUES (?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nom, $pais]);
}

function eliminar_dev($pdo, $id) {
    // Elimina un desenvolupador per la seva ID
    $sql = "DELETE FROM desenvolupador WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>
