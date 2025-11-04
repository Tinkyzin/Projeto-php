<?php
session_start();

// Protege o acesso
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Shadowlight Hub</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Barra superior do login */
    .user-bar {
      background-color: #111;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      font-family: Arial, sans-serif;
    }

    .user-bar span {
      font-weight: bold;
    }

    .logout-btn {
      background-color: #c1124b;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      transition: 0.2s;
    }

    .logout-btn:hover {
      background-color: #9b0e3c;
    }

    /* Ajuste geral */
    body {
      margin: 0;
      background-color: #0d0d1a;
    }

    main {
      padding: 0;
      margin: 0;
    }
  </style>
</head>
<body>
  <!-- Barra do usuário -->
  <div class="user-bar">
    <span>Bem-vindo, <?php echo $_SESSION['email']; ?>!</span>
    <a href="logout.php" class="logout-btn" onclick="return confirm('Deseja sair?')">Sair</a>
  </div>

  <main>
    <?php 
      // Aqui você escolhe qual página carregar dentro do dashboard
      if (isset($_GET['page'])) {
        $page = $_GET['page'];
        $permitidas = ['blog', 'sobre', 'jogos', 'mercadoria'];
        if (in_array($page, $permitidas)) {
          include("$page.html");
        } else {
          include("blog.html");
        }
      } else {
        include("blog.html");
      }
    ?>
  </main>
</body>
</html>
