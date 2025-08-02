<?php

session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sqlStatus = "SELECT * FROM Status";
$stmtStatus = $pdo->query($sqlStatus);
$status = $stmtStatus->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST['marca'];
    $placa = $_POST['placa'];
    $tipo = $_POST['tipo'];
    $cor = $_POST['cor'];
    $ano = $_POST['ano'];
    $chassi = $_POST['chassi'];
    $status_id = $_POST['status_id'];
    $usuario_id = $_SESSION['usuario_id'];

    $sql = "INSERT INTO Veiculo (marca, placa, tipo, cor, ano, chassi, status_id, usuario_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$marca, $placa, $tipo, $cor, $ano, $chassi, $status_id, $usuario_id]);

    header("Location: meus_veiculos.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Veículo</title>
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
    <h1><i class="fas fa-car"></i> Cadastrar Veículo</h1>

    <form method="post">
        <label>Marca:
            <input type="text" name="marca" required>
        </label>
        <label>Cor:
            <input type="text" name="cor" required>
        </label>
        <label>Placa:
            <input type="text" name="placa" required>
        </label>
        <label>Ano:
            <input type="number" name="ano" required>
        </label>
        <label>Chassi:
            <input type="text" name="chassi" required>
        </label>
        <label>Tipo:
            <select name="tipo" required>
                <option value="">Selecione</option>
                <option value="Carro">Carro</option>
                <option value="Moto">Moto</option>
            </select>
        </label>
        <label>Status:
            <select name="status_id" required>
                <option value="">Selecione</option>
                <?php foreach ($status as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

      


        <input type="submit" value="Cadastrar Veículo">
    </form>
</div>

<?php include 'rodape.php'; ?>

</body>
</html>