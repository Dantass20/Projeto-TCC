<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$foto_id = $_POST['foto_id'] ?? 0;
$veiculo_id = $_POST['veiculo_id'] ?? 0;

// Verificar se o veículo pertence ao usuário logado
$sql = "SELECT * FROM Veiculo WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$veiculo_id, $_SESSION['usuario_id']]);

if ($stmt->rowCount() === 0) {
    exit("Acesso negado.");
}

// Excluir foto do banco
$stmt = $pdo->prepare("DELETE FROM Foto WHERE id = ? AND veiculo_id = ?");
$stmt->execute([$foto_id, $veiculo_id]);

header("Location: detalhes_veiculo.php?id=$veiculo_id");
exit;
?>
