<?php
include 'conexao.php';

$sql = "SELECT A.*, V.placa, V.modelo, S.nome AS status_nome
        FROM Anuncio A
        JOIN Veiculo V ON A.veiculo_id = V.id
        JOIN Status S ON A.status_id = S.id
        ORDER BY A.data DESC";
$anuncios = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Anúncios</title></head>
<body>
<?php include 'menu.php'; ?>
<h1>Anúncios de Veículos Roubados</h1>

<?php foreach ($anuncios as $a): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px 0">
        <h3><?= $a['titulo'] ?> (<?= $a['placa'] ?> - <?= $a['modelo'] ?>)</h3>
        <p><?= nl2br($a['descricao']) ?></p>
        <p><strong>Data:</strong> <?= $a['data'] ?> | <strong>Status:</strong> <?= $a['status_nome'] ?></p>
        <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $a['usuario_id']): ?>
            <p>
                <a href="editar_anuncio.php?id=<?= $a['id'] ?>">Editar</a> |
                <a href="deletar_anuncio.php?id=<?= $a['id'] ?>" onclick="return confirm('Excluir este anúncio?')">Excluir</a>
            </p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<?php include 'rodape.php'; ?>

</body>
</html>



