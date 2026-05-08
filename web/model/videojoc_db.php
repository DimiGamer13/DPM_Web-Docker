<?php
// model/videojoc_db.php
require_once __DIR__ . '/../config/db.php';

function get_all_videojocs($pdo) {
    if (!$pdo) {
	die("Error: No se ha podido establecir la conexion con la base de datos");
    }
    // Fem un JOIN per obtenir el nom del desenvolupador a la llista principal
    $sql = "SELECT v.*, d.nom AS dev_nom 
            FROM videojoc v 
            LEFT JOIN desenvolupador d ON v.desenvolupador_id = d.id";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function get_videojoc_by_id($pdo, $id) {
    // Obtenim un joc concret per editar-lo
    $sql = "SELECT * FROM videojoc WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function upsert_videojoc($pdo, $titol, $genere, $preu, $data, $dev_id, $id = null) {
    if ($id) {
        // Si hi ha ID, actualitzem (UPDATE)
        $sql = "UPDATE videojoc SET titol = ?, genere = ?, preu = ?, data_llancament = ?, desenvolupador_id = ? 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$titol, $genere, $preu, $data, $dev_id, $id]);
    } else {
        // Si no hi ha ID, creem un de nou (INSERT)
        $sql = "INSERT INTO videojoc (titol, genere, preu, data_llancament, desenvolupador_id) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$titol, $genere, $preu, $data, $dev_id]);
    }
}

function eliminar_videojoc($pdo, $id) {
    $sql = "DELETE FROM videojoc WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>
