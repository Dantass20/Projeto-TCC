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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $veiculo = $_POST['veiculo_id'];
    $endereco = $_POST['endereco_id'];
    $status = $_POST['status_id'];

    $sql = "UPDATE Anuncio SET titulo = ?, descricao = ?, data = ?, veiculo_id = ?, endereco_id = ?, status_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $descricao, $data, $veiculo, $endereco, $status, $idAnuncio]);

    header("Location: meus_anuncios.php");
    exit;
}

$veiculos = $pdo->prepare("SELECT * FROM Veiculo");
$veiculos->execute();
$veiculos = $veiculos->fetchAll();

$enderecos = $pdo->prepare("SELECT * FROM Endereco WHERE usuario_id = ?");
$enderecos->execute([$usuario_id]);
$enderecos = $enderecos->fetchAll();

$statusList = $pdo->query("SELECT * FROM Status")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Anúncio</title>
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
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: var(--primary);
            font-size: 1.6rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        form label {
            display: block;
            margin-bottom: 15px;
            font-weight: 600;
            color: var(--text-dark);
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            font-size: 1rem;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-top: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
            background-color: #009966;
            color: #fff;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: #007a53;
            transform: translateY(-2px);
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
    <h1><i class="fas fa-bullhorn"></i> Editar Anúncio</h1>

    <form method="post">
        <label>Título:
            <input type="text" name="titulo" value="<?= htmlspecialchars($anuncio['titulo']) ?>" required>
        </label>

        <label>Descrição:
            <input type="text" name="descricao" value="<?= htmlspecialchars($anuncio['descricao']) ?>" required>
        </label>

        <label>Data do Roubo:
            <input type="date" name="data" value="<?= htmlspecialchars($anuncio['data']) ?>" required>
        </label>

        <label>Veículo:
            <select name="veiculo_id" required>
                <?php foreach ($veiculos as $v): ?>
                    <option value="<?= $v['id'] ?>" <?= $v['id'] == $anuncio['veiculo_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($v['marca'] . ' - ' . $v['placa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Endereço:
            <select name="endereco_id" required>
                <?php foreach ($enderecos as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= $e['id'] == $anuncio['endereco_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['logradouro'] . ', ' . $e['bairro'] . ' - ' . $e['cidade']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Status:
            <select name="status_id" required>
                <?php foreach ($statusList as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $anuncio['status_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>


        <input type="submit" value="Salvar Alterações">
    </form>
</div>

<?php include 'rodape.php'; ?>

</body>
</html>
