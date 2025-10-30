<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/helpers.php';
$config = file_exists(__DIR__ . '/../config.php')
    ? require __DIR__ . '/../config.php'
    : require __DIR__ . '/../config.sample.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($config['app']['site_name']); ?></title>

  
  <!-- Seu CSS -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/all.min.css">
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/radio/images/favicon-impacto-fe.ico">
  <link rel="shortcut icon" href="/radio/images/favicon-impacto-fe.ico" type="image/x-icon">

  
  <style>
    :root {
      --brand-blue: #0056b3;
      --brand-orange: #ff7a00;
      --brand-white: #ffffff;
    }
        /* Faz com que a página ocupe sempre 100% da altura */
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    /* O conteúdo ocupa o espaço restante entre header e footer */
    main {
      flex: 1;
    }

    /* O footer sempre fica em baixo */
    footer {
      margin-top: auto;
    }

    body {
      font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      font-weight: 300; /* leve */
      font-size: 15px;
      line-height: 1.6; /* deixa o texto mais respirável */
      color: #333; /* não tão preto bruto */
      -webkit-font-smoothing: antialiased; /* Suavização para Chrome/Safari */
      -moz-osx-font-smoothing: grayscale;  /* Suavização para Firefox */
      }
      
      /* Parágrafos */
      p {
          font-size: 15px;
          line-height: 1.7;
          margin-bottom: 1em;
          font-weight: 300;
      }

      /* Títulos mais limpos */
      h1, h2, h3, h4, h5, h6 {
          font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
          font-weight: 400; /* em vez de 700 */
          color: #222;
          margin-bottom: 0.6em;
          text-transform: uppercase;
      }

      /* Ajustes de tamanhos */
      h1 {
          font-size: 1.9rem; /* em vez de gigante */
      }
      h2 {
          font-size: 1.6rem;
      }
      h3 {
          font-size: 1.3rem;
      }
    .navbar { background-color: var(--brand-white) !important; }
    .navbar-brand img { height: 50px; }
    .btn-brand { background-color: var(--brand-orange); color: #fff; }
    .btn-brand:hover { background-color: #e66a00; color: #fff; }

    /* Slider responsivo */
    .carousel-item img {
      width: 100%;
      height: clamp(260px, 60vh, 520px); /* altura fluida */
      object-fit: cover; /* corta mantendo proporção */
    }
    .carousel-caption {
      background: rgba(0,0,0,0.35);
      border-radius: 1rem;
      padding: 1rem 1.25rem;
    }

    /* Player bloco */
    .live-player .player-box { max-width: 600px; }

    /* Footer */
    footer.footer { background: var(--brand-blue); color: #fff; padding: 1rem 0; }
    .social-icons a { color: #fff; font-size: 1.4rem; margin: 0 8px; transition: 0.3s; text-decoration: none; }
    .social-icons a:hover { color: var(--brand-orange); }

        /* Estilizar o player de áudio */
    audio::-webkit-media-controls-panel {
      background-color: #fff3e0; /* fundo suave */
      border-radius: 10px;
    }

    audio::-webkit-media-controls-play-button,
    audio::-webkit-media-controls-pause-button {
      background-color: #ff9800; /* laranja */
      border-radius: 50%;
    }

    audio::-webkit-media-controls-current-time-display,
    audio::-webkit-media-controls-time-remaining-display {
      color: #ff9800; /* texto em laranja */
    }

    audio::-webkit-media-controls-timeline {
      background-color: #ffe0b2;
      border-radius: 5px;
    }

    audio::-webkit-media-controls-volume-slider {
      background-color: #ffe0b2;
      border-radius: 5px;
    }

      .menu {
    list-style: none;
    display: flex;
    gap: 20px;
  }

  .menu li a {
    text-decoration: none;
    color: #333; /* cor normal */
    font-size: 16px;
    transition: color 0.3s;
  }

  .menu li a i {
    margin-right: 5px;
    transition: color 0.3s;
  }

  /* efeito hover */
  .menu li a:hover {
    color: orange; /* muda texto e ícone juntos */
  }

  .menu li a:hover i {
    color: orange; /* garante que o ícone também fica laranja */
  }
  .form-control:focus, .form-select:focus {
    border-color: #ff6600 !important;
    box-shadow: 0 0 0 .25rem rgba(255, 102, 0, .25) !important;
  }
  .btn-brand {
    background: #ff6600;
    color: #fff;
    transition: 0.3s;
  }
  .btn-brand:hover {
    background: #e65c00;
    transform: translateY(-2px);
  }

  </style>

  <link rel="stylesheet" href="css/personalize.css">
  
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/radio/public/">
      <img src="/radio/images/logo-impacto-fe-horizontal.png" alt="Logo Impacto da Fé" style="height:60px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto menu">
        <li class="nav-item"><a class="nav-link" href="/radio/public/"><i class="fa-solid fa-house"></i>Início</a></li>
        <li class="nav-item"><a class="nav-link" href="/radio/public/news.php"><i class="fa-regular fa-newspaper"></i>Notícias</a></li>
        <li class="nav-item"><a class="nav-link" href="/radio/public/programs.php"><i class="fa-solid fa-tv"></i>Programas</a></li>
        <li class="nav-item"><a class="nav-link" href="/radio/public/about.php"><i class="fa-solid fa-circle-info"></i>Sobre</a></li>
        <li class="nav-item"><a class="nav-link" href="/radio/public/contact.php"><i class="fa-solid fa-phone"></i>Contactos</a></li>
        <li class="nav-item"><a class="btn btn-brand ms-lg-3" href="/radio/public/login.php" style="color:white;"><i class="fa-solid fa-lock"></i>Área Restrita</a></li>
      </ul>
    </div>
  </div>
</nav>
 