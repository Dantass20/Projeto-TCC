<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 50px);
        }

        .login-container,
        .cadastro-container { 
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 300px;  
            text-align: center;
            box-sizing: border-box; 
        }

        h1 {
            color: #28a745;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            text-align: left;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"] {
            width: calc(100% - 16px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #009966;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #007a53;
        }

        p[style*="color:red;"] {
            color: red;
            margin-bottom: 15px;
        }

        a {
            color: #007bff;
            text-decoration: none;
            font-size: 0.9em;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="main-container">
        <div class="cadastro-container">
            <h1>Cadastrar-se</h1>
            <form method="post">
                <label>Nome:
                    <input type="text" name="nome" required>
                </label>
                <label>CPF:
                    <input type="text" name="cpf" required>
                </label>
                <label>Telefone:
                    <input type="text" name="telefone" required>
                </label>
                <label>Email:
                    <input type="email" name="email" required>
                </label>
                <label>Senha:
                    <input type="password" name="senha" required>
                </label>
                <label>Data de Nascimento:
                    <input type="date" name="data_nascimento" required>
                </label>
                <input type="submit" value="Cadastrar">
            </form>
            <p><a href="login.php">Já tem conta? Faça login</a></p>

            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $nome = $_POST['nome'];
                $cpf = $_POST['cpf'];
                $telefone = $_POST['telefone'];
                $email = $_POST['email'];
                $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
                $data_nascimento = $_POST['data_nascimento'];

                $sql = "INSERT INTO Usuario (nome, cpf, telefone, email, senha, data_nascimento) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);

                try {
                    $stmt->execute([$nome, $cpf, $telefone, $email, $senha, $data_nascimento]);
                    $mensagem = "Cadastro realizado com sucesso!";
                        echo "<div class='alert'>$mensagem</div>";
                        echo "<script>
                        setTimeout(function() {
                        window.location.href = 'meus_veiculos.php?msg=atualizado';
                        }, 1000);
                    </script>";
                exit;
                } catch (PDOException $e) {
                    echo "<p style='color:red;'>Erro ao cadastrar: " . $e->getMessage() . "</p>";
                }
            }
            ?>
        </div>
    </div>

    <?php include 'rodape.php'; ?>

</body>
</html>