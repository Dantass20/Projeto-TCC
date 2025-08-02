<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM Usuario WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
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
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .content-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            max-width: 1100px;
            width: 100%;
        }

        .card {
            flex: 1 1 300px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            box-sizing: border-box;
        }

        h1, h2 {
            color: var(--primary);
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .info-group p {
            font-size: 1rem;
            color: var(--text-dark);
            margin: 8px 0;
        }

        .info-group p strong {
            color: var(--text-light);
            margin-right: 5px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            font-size: 0.95rem;
            color: #fff;
            background-color: var(--primary);
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin: 8px 10px 0 0;
        }

        .btn i {
            margin-right: 5px;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .content-flex {
                flex-direction: column;
            }
        }

        .card {
            position: relative; 
        }

        .logout-btn {
            position: absolute;
            bottom: 20px;
            right: 30px;
            background-color: #dc3545; 
        }

        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="main-container">
    <div class="content-flex">

        <!-- Meu Perfil -->
        <div class="card">
            <h1><i class="fas fa-user"></i> Meu Perfil</h1>
            <?php if ($usuario): ?>
                <div class="info-group">
                    <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']) ?></p>
                    <p><strong>CPF:</strong> <?= htmlspecialchars($usuario['cpf']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
                    <p><strong>Telefone:</strong> <?= htmlspecialchars($usuario['telefone']) ?></p>
                    <p><strong>Data de Nascimento:</strong> <?= htmlspecialchars($usuario['data_nascimento']) ?></p>
                    <p><strong>Criado em:</strong> <?= htmlspecialchars($usuario['criado_em']) ?></p>

                </div>
                <div class="actions">
                    <a href="editar_perfil.php" class="btn"><i class="fas fa-pen"></i> Editar Perfil</a>
                    <a href="deletar_usuario.php" class="btn" onclick="return confirm('Tem certeza que deseja deletar sua conta?')">
                    <i class="fas fa-trash"></i> Deletar Conta</a>
                    <a href="logout.php" class="btn logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</a>
                </div>
            <?php else: ?>
                <p>Usuário não encontrado.</p>
            <?php endif; ?>
        </div>

        <!-- Endereço -->
        <div class="card">
            <h2><i class="fas fa-map-marker-alt"></i> Endereço</h2>
            <?php
            $sqlEnd = "SELECT * FROM Endereco WHERE usuario_id = ?";
            $stmtEnd = $pdo->prepare($sqlEnd);
            $stmtEnd->execute([$id]);
            $endereco = $stmtEnd->fetch();
            ?>

            <?php if ($endereco): ?>
                <div class="info-group">
                    <p><strong>Bairro:</strong> <?= htmlspecialchars($endereco['logradouro']) ?>, <?= htmlspecialchars($endereco['bairro']) ?></p>
                    <p><strong>Cidade:</strong> <?= htmlspecialchars($endereco['cidade']) ?> - <?= htmlspecialchars($endereco['estado']) ?></p>
                    <p><strong>CEP:</strong> <?= htmlspecialchars($endereco['cep']) ?></p>
                </div>
                <a href="editar_endereco.php" class="btn"><i class="fas fa-pen"></i> Editar Endereço</a>
            <?php else: ?>
                <p>Nenhum endereço cadastrado.</p>
                <a href="editar_endereco.php" class="btn"><i class="fas fa-plus"></i> Cadastrar Endereço</a>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include 'rodape.php'; ?>

</body>
</html>