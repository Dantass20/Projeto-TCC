<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID inválido.";
    exit;
}

$idAnuncio = $_GET['id'];

$sql = "SELECT * FROM Anuncio WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idAnuncio, $usuario_id]);
$anuncio = $stmt->fetch();

if (!$anuncio) {
    echo "Anúncio não encontrado ou acesso negado.";
    exit;
}

// Exclui o anúncio
$sql = "DELETE FROM Anuncio WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idAnuncio, $usuario_id]);

header("Location: meus_anuncios.php");
exit;
?>
