<?php
session_start();
include 'conexao.php';

$sql = "SELECT 
            A.id, A.titulo, A.descricao, A.data,
            A.veiculo_id,
            U.nome AS usuario_nome,
            V.marca, V.placa, V.tipo, V.cor, V.ano,
            S.nome AS status_nome
            FROM Anuncio A
            JOIN Usuario U ON A.usuario_id = U.id
            JOIN Veiculo V ON A.veiculo_id = V.id
            JOIN Status S ON A.status_id = S.id
            ORDER BY A.data DESC";

$stmt = $pdo->query($sql);
$anuncios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Veículos Roubados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #c8e3d2;
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .hero-section {
            margin-top: 0;
            background: #009966;
            color: white;
            padding: 60px 20px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .hero-section p {
            font-size: 1.2rem;
        }

        .search-bar {
            max-width: 700px;
            margin: 30px auto;
            display: flex;
            gap: 0.5rem;
        }

        .search-bar input,
        .search-bar select {
            border-radius: 0.375rem;
        }

        .search-bar button {
            background-color: #009966;
            color: white;
        }

        .search-bar button:hover {
            background-color: #007a53;
        }

        .categoria-boxes {
            background-color: #fff;
            padding: 30px 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .categoria-item {
            text-align: center;
            width: 100px;
            padding: 15px;
            background-color: #009966;
            border-radius: 50%;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .categoria-item:hover {
            background-color:  #007a53;
            color: white;
        }

        .anuncio {
            background-color: #fff;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.05);
        }

        .anuncio h4 {
            color: #007a53;
        }

        .btn-link {
            color: #007a53;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-link:hover {
            text-decoration: underline;
            color: #007a53;
        }

        header{
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .carrossel-center-container {
            width: 960px; 
            overflow: hidden;
            margin: 40px auto;
            position: relative;
        }

        .carrossel-center {
            display: flex;
            transition: transform 0.6s ease-in-out;
        }

        .center-item {
            width: 300px;
            height: 180px;
            margin: 0 10px;
            background-color: #f2f2f2;
            border-radius: 10px;
            flex-shrink: 0;
            opacity: 0.5;
            transform: scale(0.95);
            transition: all 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .center-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .center-item.active {
            transform: scale(1.1);
            opacity: 1;
            background-color: white;
        }

        
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="hero-section">
    <h1>SOS VEÍCULOS</h1>
    <p>Adicione ou pesquise anúncios gratuitamente</p>

    <form method="get" class="search-bar">
        <select name="categoria" class="form-select w-25">
            <option value="">Categoria</option>
            <option value="Carro">Carro</option>
            <option value="Moto">Moto</option>
        </select>
        <input type="text" name="busca" class="form-control" placeholder="Digite a placa ou marca">
        <button type="submit" class="btn">Buscar</button>
    </form>
</section>
            <!-- Carrossel -->

            <div class="carrossel-center-container">
            <div class="carrossel-center" id="carrosselCenter">
                <div class="center-item"><img src="fotos/carros_populares/carro1.png" alt="Carro 1"></div>
                <div class="center-item"><img src="fotos/carros_populares/carro2.png" alt="Carro 2"></div>
                <div class="center-item"><img src="fotos/carros_populares/carro3.png" alt="Carro 3"></div>
                <div class="center-item"><img src="fotos/carros_populares/carro4.png" alt="Carro 4"></div>
                <div class="center-item"><img src="fotos/carros_populares/carro5.png" alt="Carro 5"></div>
            </div>
            </div>

<section class="container mt-4">

    <h2 class="mt-5 text-success">Últimos Anúncios</h2>
    <?php if (count($anuncios) > 0): ?>
        <ul class="list-unstyled mt-3">
            <?php foreach ($anuncios as $a): ?>
                <li class="anuncio">
                <h3><a href="detalhes_veiculo.php?id=<?= $a['veiculo_id'] ?>" style="color: var(--primary); text-decoration: none;">
                <?= htmlspecialchars($a['titulo']) ?></a>
                <span class="badge bg-secondary"><?= htmlspecialchars($a['status_nome']) ?></span></h3>                    
                    <p><strong>Veículo:</strong> <?= htmlspecialchars($a['marca']) ?> - <?= htmlspecialchars($a['placa']) ?> (<?= $a['tipo'] ?>, <?= $a['cor'] ?>, <?= $a['ano'] ?>)</p>
                    <p><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($a['descricao'])) ?></p>
                    <p class="text-muted"><em>Por <?= htmlspecialchars($a['usuario_nome']) ?> em <?= date('d/m/Y', strtotime($a['data'])) ?></em></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="text-muted">Nenhum anúncio encontrado.</p>
    <?php endif; ?>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const carrosselCenter = document.getElementById('carrosselCenter');
  const items = Array.from(carrosselCenter.children);
  const itemWidth = 320; 
  let activeIndex = 1; 

  function updateCarousel() {
    const offset = -(activeIndex - 1) * itemWidth;
    carrosselCenter.style.transform = `translateX(${offset}px)`;

    items.forEach((item, index) => {
      item.classList.toggle('active', index === activeIndex);
    });
  }

  setInterval(() => {
    activeIndex = (activeIndex + 1) % items.length;
    updateCarousel();
  }, 3000);

  updateCarousel();
</script>

<?php include 'rodape.php'; ?>

</body>
</html>