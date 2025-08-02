<?php
include 'conexao.php';
?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<style>
  .nav-link:hover,
  .nav-link:focus {
      background-color: rgba(255, 255, 255, 0.15);
      border-radius: 4px;
  }

  .nav-link.active {
      background-color: rgba(255, 255, 255, 0.25);
      border-radius: 4px;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">SOSVeiculos</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarConteudo" aria-controls="navbarConteudo" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarConteudo">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if (isset($_SESSION['usuario_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="quem_somos.php">Quem Somos</a></li>
          <li class="nav-item"><a class="nav-link" href="meus_veiculos.php">Meus Veículos</a></li>
          <li class="nav-item"><a class="nav-link" href="meus_anuncios.php">Meus Anúncios</a></li>        
          <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="quem_somos.php">Quem Somos</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="cadastro_usuario.php">Cadastrar-se</a></li>
        <?php endif; ?>
        </ul>

      
      <?php if (isset($_SESSION['usuario_nome'])): ?>
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white" href="perfil.php">Olá, <?= htmlspecialchars($_SESSION['usuario_nome'])?></a>
        </li>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>