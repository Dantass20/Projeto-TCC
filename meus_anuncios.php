<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT 
            A.id,
            A.titulo,
            A.descricao,
            A.data,
            V.marca, V.placa, V.tipo, V.cor, V.ano,
            S.nome AS status_nome
        FROM Anuncio A
        JOIN Veiculo V ON A.veiculo_id = V.id
        JOIN Status S ON A.status_id = S.id
        WHERE A.usuario_id = ?
        ORDER BY A.data DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$anuncios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Anúncios</title>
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

        .anuncios-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .anuncios-container h1 {
            font-size: 1.6rem;
            color: var(--primary);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            display: inline-block;
            background-color: #009966;
            color: #fff;
            padding: 10px 16px;
            font-size: 0.95rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 25px;
            transition: background-color 0.3s ease;
            transform: translateY(-2px);
        }

        .btn-add:hover {
            background-color: #007a53;
        }

        ul.anuncio-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        ul.anuncio-list li {
            background-color: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 18px 22px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        ul.anuncio-list li h3 {
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        ul.anuncio-list li p {
            margin: 6px 0;
            color: var(--text-dark);
        }

        ul.anuncio-list li .info {
            color: var(--text-light);
            font-size: 0.95rem;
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
            .anuncios-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="anuncios-container">
        <h1><i class="fas fa-bullhorn"></i> Meus Anúncios</h1>

        <a href="cadastro_anuncio.php" class="btn-add"><i class="fas fa-plus"></i> Criar novo anúncio</a>

        <?php if (count($anuncios) > 0): ?>
            <ul class="anuncio-list">
                <?php foreach ($anuncios as $a): ?>
                    <li>
                        <h3><a href="detalhes_veiculo.php?id=<?= $a['id'] ?>" style="color: var(--primary); text-decoration: none;"><?= htmlspecialchars($a['titulo']) ?></a></h3>
                        <p class="status">Status: <?= htmlspecialchars($a['status_nome']) ?></p>
                        <p><strong>Veículo:</strong> <?= htmlspecialchars($a['marca']) ?> - <?= htmlspecialchars($a['placa']) ?> (<?= htmlspecialchars($a['tipo']) ?>, <?= htmlspecialchars($a['cor']) ?>, <?= htmlspecialchars($a['ano']) ?>)</p>
                        <p><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($a['descricao'])) ?></p>
                        <p class="info">Publicado em <?= date('d/m/Y', strtotime($a['data'])) ?></p>
                        <div class="actions">
                            <a href="editar_anuncio.php?id=<?= $a['id'] ?>"><i class="fas fa-pen"></i> Editar</a>
                            <a href="deletar_anuncio.php?id=<?= $a['id'] ?>" class="delete" onclick="return confirm('Tem certeza que deseja excluir este anúncio?')"><i class="fas fa-trash"></i> Excluir</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Você ainda não criou nenhum anúncio.</p>
        <?php endif; ?>
    </div>

    <?php include 'rodape.php'; ?>

</body>
</html>
