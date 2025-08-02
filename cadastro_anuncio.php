<?php
session_start();
include 'conexao.php';

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['usuario_id'])) {
    header("Location: cadastro_usuario.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Buscar veículos do usuário logado
$stmt = $pdo->prepare("SELECT id, marca, placa FROM Veiculo WHERE usuario_id = ?");
$stmt->execute([$usuario_id]);
$veiculos = $stmt->fetchAll();

// Buscar endereços do usuário logado
$stmt3 = $pdo->prepare("SELECT id, logradouro, cidade FROM Endereco WHERE usuario_id = ?");
$stmt3->execute([$usuario_id]);
$enderecos = $stmt3->fetchAll();

// Buscar status disponíveis
$stmtStatus = $pdo->query("SELECT id, nome FROM Status");
$statusList = $stmtStatus->fetchAll();

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $veiculo_id = $_POST['veiculo_id'] ?? null;
    $status_id = $_POST['status_id'] ?? null;
    $endereco_id = $_POST['endereco_id'] ?: null; 
    $data = $_POST['data'] ?: date('Y-m-d');

    if (!$titulo || !$descricao || !$veiculo_id || !$status_id) {
        $erro = "Por favor, preencha todos os campos obrigatórios.";
    } else {
        $sql = "INSERT INTO Anuncio (titulo, descricao, data, usuario_id, veiculo_id, endereco_id, status_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao, $data, $usuario_id, $veiculo_id, $endereco_id, $status_id]);
        $sucesso = "Anúncio criado com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Anúncio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    :root {
        --primary: #28a745;
        --primary-dark: #1e7e34;
        --bg: #f4f4f4;
        --white: #ffffff;
        --text-dark: #212529;
        --text-light: #6c757d;
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--bg);
    }

    .main-container {
        width: 100%;
        max-width: 600px;
        margin: 60px auto;
        padding: 30px;
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h1 {
        color: var(--primary);
        font-size: 1.6rem;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: center;
        width: 100%;
    }

    form {
        width: 100%;
    }

    form label {
        display: block;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="date"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        font-size: 1rem;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
    }

    button[type="submit"] {
        width: 100%;
        background-color: #009966;
        color: #fff;
        border: none;
        padding: 12px;
        font-size: 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button[type="submit"]:hover {
        background-color: #007a53;
        transform: translateY(-2px);
    }

    .msg {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        font-size: 0.95rem;
    }

    .erro {
        background-color: #f8d7da;
        color: #721c24;
    }

    .sucesso {
        background-color: #d4edda;
        color: #155724;
    }

    @media (max-width: 600px) {
        .main-container {
            margin: 20px;
            padding: 20px;
        }
    }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="main-container">
    <h1><i class="fas fa-car"></i> Cadastrar Anúncio</h1>

    <?php if ($erro): ?>
        <div class="msg erro"><?= htmlspecialchars($erro) ?></div>
    <?php elseif ($sucesso): ?>
        <div class="msg sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="titulo">Título: *</label>
        <input type="text" name="titulo" id="titulo" required>

        <label for="descricao">Descrição: *</label>
        <textarea name="descricao" id="descricao" rows="5" required></textarea>

        <label for="veiculo_id">Veículo: *</label>
        <select name="veiculo_id" id="veiculo_id" required>
            <option value="">Selecione um veículo</option>
            <?php foreach ($veiculos as $v): ?>
                <option value="<?= $v['id'] ?>">
                    <?= htmlspecialchars($v['marca'] . ' - ' . $v['placa']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="endereco_id">Endereço:</label>
        <select name="endereco_id" id="endereco_id">
            <option value="">Nenhum</option>
            <?php foreach ($enderecos as $e): ?>
                <option value="<?= $e['id'] ?>">
                    <?= htmlspecialchars($e['logradouro'] . ' - ' . $e['cidade']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="data">Data do anúncio:</label>
        <input type="date" name="data" id="data" value="<?= date('Y-m-d') ?>">

        <button type="submit">Cadastrar Anúncio</button>
    </form>
</div>

<?php include 'rodape.php'; ?>

</body>
</html>
