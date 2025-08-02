<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['usuario_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID inválido.";
    exit;
}

$idVeiculo = $_GET['id'];


$sql = "SELECT * FROM Veiculo WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idVeiculo, $idUsuario]);
$veiculo = $stmt->fetch();

if (!$veiculo) {
    echo "Veículo não encontrado ou acesso negado.";
    exit;
}


$status = $pdo->query("SELECT * FROM Status")->fetchAll();

// Atualização de dados
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $marca = $_POST['marca'];
    $cor = $_POST['cor'];
    $placa = $_POST['placa'];
    $ano = $_POST['ano'];
    $tipo = $_POST['tipo'];
    $status_id = $_POST['status_id'];

    
    if (empty($marca) || empty($cor) || empty($placa) || empty($ano) || empty($tipo) || empty($status_id)) {
        echo "Todos os campos são obrigatórios.";
        exit;
    }

    $sql = "UPDATE Veiculo SET marca = ?, cor = ?, placa = ?, ano = ?, tipo = ?, status_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$marca, $cor, $placa, $ano, $tipo, $status_id, $idVeiculo]);

$mensagem = "Veículo atualizado com sucesso!";
echo "<div class='alert'>$mensagem</div>";
echo "<script>
    setTimeout(function() {
        window.location.href = 'meus_veiculos.php?msg=atualizado';
    }, 1000);
</script>";
exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Veículo</title>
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
        input[type="number"],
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

        .alert {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 6px;
            margin-bottom: 20px;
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
    <h1><i class="fas fa-edit"></i> Editar Veículo</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'atualizado'): ?>
        <div class="alert">Veículo atualizado com sucesso!</div>
    <?php endif; ?>

    <form method="post">
        <label>Marca:
            <input type="text" name="marca" value="<?= htmlspecialchars($veiculo['marca']) ?>" required>
        </label>
        <label>Cor:
            <input type="text" name="cor" value="<?= htmlspecialchars($veiculo['cor']) ?>" required>
        </label>
        <label>Placa:
            <input type="text" name="placa" value="<?= htmlspecialchars($veiculo['placa']) ?>" required>
        </label>
        <label>Ano:
            <input type="number" name="ano" value="<?= htmlspecialchars($veiculo['ano']) ?>" required>
        </label>
        <label>Tipo:
            <select name="tipo" required>
                <option value="Carro" <?= $veiculo['tipo'] === 'Carro' ? 'selected' : '' ?>>Carro</option>
                <option value="Moto" <?= $veiculo['tipo'] === 'Moto' ? 'selected' : '' ?>>Moto</option>
            </select>
        </label>
        <label>Status:
            <select name="status_id" required>
                <?php foreach ($status as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $veiculo['status_id'] ? 'selected' : '' ?>>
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
