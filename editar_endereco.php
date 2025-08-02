<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['usuario_id'];

$sql = "SELECT * FROM Endereco WHERE usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$endereco = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $logradouro = $_POST['logradouro'];
    $cep = $_POST['cep'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];

    if ($endereco) {
        // Atualiza
        $sql = "UPDATE Endereco SET logradouro=?, cep=?, bairro=?, cidade=?, estado=? WHERE usuario_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$logradouro, $cep, $bairro, $cidade, $estado, $id]);
    } else {
        // Insere novo
        $sql = "INSERT INTO Endereco (logradouro, cep, bairro, cidade, estado, usuario_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$logradouro, $cep, $bairro, $cidade, $estado, $id]);
    }

    header("Location: perfil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Endereço</title>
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

        input[type="text"] {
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
            background-color: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: var(--primary-dark);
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
    <h1><i class="fas fa-map-marker-alt"></i> Editar Endereço</h1>
    <form method="post">
        <label>Logradouro:
            <input type="text" name="logradouro" value="<?= htmlspecialchars($endereco['logradouro'] ?? '') ?>" required>
        </label>
        <label>Cep:
            <input type="text" name="cep" value="<?= htmlspecialchars($endereco['cep'] ?? '') ?>" required>
        </label>
        <label>Bairro:
            <input type="text" name="bairro" value="<?= htmlspecialchars($endereco['bairro'] ?? '') ?>" required>
        </label>
        <label>Cidade:
            <input type="text" name="cidade" value="<?= htmlspecialchars($endereco['cidade'] ?? '') ?>" required>
        </label>
        <label>Estado:
            <input type="text" name="estado" value="<?= htmlspecialchars($endereco['estado'] ?? '') ?>" required>
        </label>
        <input type="submit" value="Salvar Endereço">
    </form>
</div>

<?php include 'rodape.php'; ?>

</body>
</html>