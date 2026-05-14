<?php
require_once '../config/database.php';

function getStagiaires() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM stagiaires");
    return $stmt->fetchAll();
}
?>