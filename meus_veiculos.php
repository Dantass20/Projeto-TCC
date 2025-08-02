<?php
session_start(); 

include 'conexao.php'; 

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit; 
}

$usuario_id = $_SESSION['usuario_id']; 

$sql = "SELECT V.*, S.nome AS status_nome
        FROM Veiculo V
        JOIN Status S ON V.status_id = S.id
        WHERE V.usuario_id = ?";
 
$stmt = $pdo->prepare($sql); 
$stmt->execute([$usuario_id]); 
$veiculos = $stmt->fetchAll(); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Veículos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    :root {
        --primary: #007a53;
        --danger: #dc3545;
        --bg: #f8f9fa;
        --white: #ffffff;
        --text-dark: #212529;
        --text-light: #6c757d;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--bg);
    }

    .veiculos-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 30px;
        background: var(--white);
        border-radius: 12px;
        box-shadow: var(--shadow);
    }

    .veiculos-container h1 {
        font-size: 1.6rem;
        color: var(--primary);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-add {
        display: inline-block;
        background-color: var(--primary);
        color: #fff;
        padding: 10px 16px;
        font-size: 0.95rem;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 25px;
        transition: background-color 0.3s ease;
        background-color: #009966;
        transform: translateY(-2px);
    }

    .btn-add:hover {
        background-color: #007a53;
    }

    ul.veiculo-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    ul.veiculo-list li {
        background-color: white;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    ul.veiculo-list li strong {
        color: var(--text-dark);
        font-size: 1.1rem;
        display: block;
        margin-bottom: 6px;
    }

    .info {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-bottom: 8px;
    }

    .status {
        font-weight: bold;
        color: var(--primary);
        font-size: 0.95rem;
    }

    .actions a {
        margin-right: 15px;
        font-size: 0.92rem;
        color: black;
        text-decoration: none;
    }

    .actions a.delete {
        color: black;
    }

    .actions a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .veiculos-container {
            margin: 20px;
            padding: 20px;
        }
    }
</style>
</head>
<body>
    <?php include 'menu.php'; ?>



    <div class="veiculos-container">
        <h1><i class="fas fa-car"></i> Meus Veículos</h1>

        <a href="cadastro_veiculo.php" class="btn-add"><i class="fas fa-plus"></i> Cadastrar novo veículo</a>

        <ul class="veiculo-list">
            <?php foreach ($veiculos as $v): ?>
                <li>
                    <strong><?= htmlspecialchars($v['marca']) ?> - <?= htmlspecialchars($v['placa']) ?></strong>
                    <div class="info"><?= htmlspecialchars($v['tipo']) ?>, <?= htmlspecialchars($v['cor']) ?>, <?= htmlspecialchars($v['ano']) ?></div>
                    <div class="status">Status: <?= htmlspecialchars($v['status_nome']) ?></div>
                    <div class="actions">
                        <a href="editar_veiculo.php?id=<?= $v['id'] ?>"><i class="fas fa-pen"></i> Editar</a>
                        <a href="deletar_veiculo.php?id=<?= $v['id'] ?>" class="delete" onclick="return confirm('Deseja excluir este veículo?')"><i class="fas fa-trash"></i> Excluir</a>
                        <a href="detalhes_veiculo.php?id=<?= $v['id'] ?>"> Detalhes</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?php include 'rodape.php'; ?>
</body>
</html>
