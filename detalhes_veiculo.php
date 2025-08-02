<?php
session_start();
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'] ?? null;

$id = $_GET['id'] ?? 0;


$sql = "SELECT V.*, V.usuario_id, S.nome AS status_nome FROM Veiculo V 
        JOIN Status S ON V.status_id = S.id 
        WHERE V.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$veiculo = $stmt->fetch();

$ehDono = $veiculo && $usuario_id && $veiculo['usuario_id'] == $usuario_id;

// Buscar fotos do veículo
$sqlFotos = "SELECT * FROM Foto WHERE veiculo_id = ?";
$fotos = $pdo->prepare($sqlFotos);
$fotos->execute([$id]);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Veículo</title>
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

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        p {
            font-size: 1rem;
            margin: 8px 0;
            color: var(--text-dark);
        }

        p strong {
            color: var(--primary-dark);
        }

        .fotos-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
        }

        .fotos-container div {
            position: relative;
        }

        .fotos-container img {
            width: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .fotos-container form {
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .fotos-container button {
            background: rgba(0, 0, 0, 0.6);
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 20px;
            }

            .fotos-container img {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
    <h1><i class="fas fa-car"></i> Detalhes do Veículo</h1>

    <?php if ($veiculo): ?>
        <p><strong>Marca:</strong> <?= htmlspecialchars($veiculo['marca']) ?></p>
        <p><strong>Placa:</strong> <?= htmlspecialchars($veiculo['placa']) ?></p>
        <p><strong>Tipo:</strong> <?= htmlspecialchars($veiculo['tipo']) ?></p>
        <p><strong>Cor:</strong> <?= htmlspecialchars($veiculo['cor']) ?></p>
        <p><strong>Ano:</strong> <?= htmlspecialchars($veiculo['ano']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($veiculo['status_nome']) ?></p>

        <div class="fotos-container">
            <?php foreach ($fotos as $foto): ?>
                <div>
                    <img src="<?= htmlspecialchars($foto['url']) ?>" alt="Foto do veículo">
                    <?php if ($ehDono): ?>
                        <form method="post" action="excluir_foto.php" onsubmit="return confirm('Deseja excluir esta foto?');">
                            <input type="hidden" name="foto_id" value="<?= $foto['id'] ?>">
                            <input type="hidden" name="veiculo_id" value="<?= $veiculo['id'] ?>">
                            <button type="submit"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($ehDono): ?>
            <form method="post" enctype="multipart/form-data" action="upload_foto.php" style="margin-top: 20px;">
                <input type="hidden" name="veiculo_id" value="<?= htmlspecialchars($veiculo['id']) ?>">
                <label style="display: block; margin-bottom: 10px; color: var(--text-dark);">
                    <span style="display: block; margin-bottom: 5px;">Escolha uma foto:</span>
                    <input type="file" name="foto" required style="padding: 8px; border-radius: 6px; border: 1px solid #ccc;">
                </label>
                <button type="submit" style="
                    background-color: #009966;
                    color: white;
                    padding: 10px 20px;
                    border: none;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: bold;
                    transition: background-color 0.3s ease;
                ">
                    Enviar Foto
                </button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p>Veículo não encontrado.</p>
    <?php endif; ?>
</div>
</body>
</html>
