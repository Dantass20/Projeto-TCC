<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['usuario_id'];

// Deleta o usuário
$sql = "DELETE FROM Usuario WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

// Desloga e redireciona
session_destroy();
header("Location: index.php");
exit;
