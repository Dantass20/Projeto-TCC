<?php
session_start();
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quem somos</title>
    <style>
        .quem-somos-container {
            display: flex;
            flex-direction: row; /* Alinha os itens em linha (imagem e texto) */
            align-items: flex-start; /* Alinha os itens no topo */
            margin: 20px; /* Adiciona um pouco de margem ao redor */
            background-color: #f7f7f7; /* Cor de fundo semelhante */
            padding: 20px; /* Espaçamento interno */
            border-radius: 8px; /* Bordas arredondadas */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra suave */
        }

        .quem-somos-imagem {
            max-width: 550px; /* Largura máxima da imagem */
            height: auto;
            margin-right: 25px; /* Espaço entre a imagem e o texto */
            border-radius: 8px; /* Arredonda as bordas da imagem */
        }

        .quem-somos-texto {
            flex-grow: 1; /* O texto ocupa o espaço restante */
        }

        h1 {
            font-family: "Ubuntu", sans-serif;
            margin-top: 0; /* Remove a margem superior padrão */
            color: #212529; /* Cor do título */
            text-align: left; /* Alinha o título à esquerda */
            margin-bottom: 15px; /* Espaço abaixo do título */
        }

        h4 {
            font-family: "Ubuntu", sans-serif;
            margin: 0;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.6; /* Aumenta a altura da linha para melhor leitura */
            color: #6f6f6f;
            text-align: left;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="quem-somos-container">
        <img src="quem_somos.jpg" alt="Imagem Quem Somos" class="quem-somos-imagem">
        <div class="quem-somos-texto">
            <h1>Quem somos</h1>
            <h4>
                Somos uma equipe comprometida em ajudar vítimas de roubo e furto de veículos em
                todo o Brasil. Nosso objetivo é oferecer uma plataforma confiável, rápida e acessível
                para o registro e a divulgação de veículos roubados, contribuindo ativamente para sua
                localização e recuperação.
                <br><br>
                Divulgamos os registros recebidos de forma clara, objetiva e estratégica por meio da
                internet, redes sociais, comunicadores parceiros e outros canais de alcance, ampliando
                consideravelmente as chances de recuperação dos veículos. Além disso, buscamos
                conscientizar a população sobre a importância da checagem de procedência antes da
                compra de qualquer veículo, ajudando assim no combate ao comércio ilegal e à
                receptação. Nosso compromisso é ser uma referência nacional em consulta de veículos
                roubados, promovendo segurança, transparência e apoio a quem mais precisa.
            </h4>
        </div>
    </div>
    
</body>
<?php include 'rodape.php'; ?>
</html>