<?php
session_start();
include 'conexao.php'; 

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['usuario_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: meus_veiculos.php?erro=id_invalido");
    exit;
}
$idVeiculo = $_GET['id']; 

$sql_verifica = "SELECT id FROM Veiculo WHERE id = ? AND usuario_id = ?";
$stmt_verifica = $pdo->prepare($sql_verifica);
$stmt_verifica->execute([$idVeiculo, $idUsuario]);
$veiculo_existe_e_pertence = $stmt_verifica->fetch();

if ($veiculo_existe_e_pertence) {
    $sql_delete = "DELETE FROM Veiculo WHERE id = ? AND usuario_id = ?";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->execute([$idVeiculo, $idUsuario]); 

} else {
}

header("Location: meus_veiculos.php");
exit;
?>
