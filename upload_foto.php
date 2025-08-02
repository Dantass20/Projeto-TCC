<?php
include 'conexao.php';

$mensagem = "";
$foto_enviada = false;
$veiculo_id = $_POST['veiculo_id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $veiculo_id) {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nome = $_FILES['foto']['name'];
        $caminho = "fotos/" . basename($nome);

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho)) {
            $sql = "INSERT INTO Foto (nome, url, veiculo_id) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $caminho, $veiculo_id]);

            $mensagem = "Foto enviada com sucesso!";
            $foto_enviada = true;
        } else {
            $mensagem = "Erro ao mover o arquivo.";
        }
    } else {
        $mensagem = "Erro ao enviar a foto.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Upload de Foto</title>
    
</head>
<body>

<?php if ($mensagem): ?>
    <div class="mensagem <?= $foto_enviada ? '' : 'erro' ?>">
        <?= htmlspecialchars($mensagem) ?>
    </div>
<?php endif; ?>

<?php if (!$foto_enviada): ?>
    <form method="post" enctype="multipart/form-data" action="upload_foto.php" style="margin-top: 20px;">
        <input type="hidden" name="veiculo_id" value="<?= htmlspecialchars($veiculo_id) ?>">
        <label style="display: block; margin-bottom: 10px;">
            <span style="display: block; margin-bottom: 5px;">Escolha uma foto:</span>
            <input type="file" name="foto" required style="padding: 8px; border-radius: 6px; border: 1px solid #ccc;">
        </label>
        <input type="submit" value="Enviar Foto" style="padding: 10px 15px; background-color: #007a53; color: #fff; border: none; border-radius: 6px; cursor: pointer;">
    </form>
<?php endif; ?>

<?php if ($foto_enviada): ?>
    <script>
        setTimeout(function() {
                window.location.href = 'meus_veiculos.php?msg=atualizado';
            }, 1000);            
    </script>
<?php endif; ?>

</body>
</html>
