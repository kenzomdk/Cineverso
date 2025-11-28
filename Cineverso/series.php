<?php
session_start();
require 'config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM series WHERE id = $id");
    $_SESSION['msg'] = "Recomendação removida!";
    header("Location: series.php");
    exit;
}

$series = [];
$result = $conn->query("SELECT * FROM series ORDER BY id DESC");

if ($result && $result->num_rows > 0) {
    $series = $result->fetch_all(MYSQLI_ASSOC);
}

$name = $_SESSION['name'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineverso - Séries</title>

    <link rel="stylesheet" href="conteudo.css">
    <link rel="stylesheet" href="botao.css">
    <link rel="stylesheet" href="recomendar.css">
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>

<body class="gradient-bg">

    <header>
        <a href="index.php" class="logo">Cineverso</a>

        <div class="user-auth">
            <?php if (!empty($name)): ?>

                <div class="profile-box">
                    <div class="avatar-circle"><?= strtoupper($name[0]); ?></div>

                    <div class="dropdown">

                        <a href="index.php" class="mobile-only">Início</a>
                        <a href="filmes.php" class="mobile-only">Filmes</a>
                        <a href="animes.php" class="mobile-only">Animes</a>
                        <a href="comentarios.php" class="mobile-only">Comentários</a>

                        <hr class="mobile-only">

                        <a href="logout.php">Logout</a>
                    </div>
                </div>

            <?php else: ?>
                <button type="button" class="login-btn-modal">Login</button>
            <?php endif; ?>
        </div>
    </header>

    <section class="internal-section">

        <?php if (!empty($_SESSION['msg'])): ?>
            <div class="alert-box show">
                <div class="alert success">
                    <i class='bx bx-check'></i>
                    <?= $_SESSION['msg']; ?>
                </div>
            </div>
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>

        <h1 style="color:#fff; margin-top:30px;">Séries recomendadas</h1>

        <div class="cards-grid">
            <?php if (!empty($series)): ?>
                <?php foreach ($series as $serie): ?>
                    <div class="movie-card">

                        <img class="movie-img" src="<?= $serie['imagem'] ?>">

                        <div class="movie-info">
                            <h3><?= $serie['titulo'] ?></h3>
                            <p class="genre"><?= $serie['genero'] ?></p>
                            <p class="synopsis"><?= nl2br($serie['sinopse']) ?></p>

                            <div class="movie-buttons">
                                <a class="btn small" href="recomendar.php?tipo=serie&edit=<?= $serie['id'] ?>">Editar</a>

                                <a class="btn small danger"
                                    href="series.php?delete=<?= $serie['id'] ?>"
                                    onclick="return confirm('Tem certeza que deseja remover esta recomendação?');">
                                    Remover
                                </a>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <p style="color:#fff; margin-top:20px;">
                    Nenhuma recomendação ainda. Seja o primeiro a recomendar!
                </p>
            <?php endif; ?>
        </div>

        <a href="recomendar.php?tipo=serie" class="btn-recomendar">Recomendar Série</a>
    </section>

    <footer>
        <h3>Conheça-nos</h3>

        <div class="footer-links">
            <a href="https://kenzomdk.github.io/meu_curriculo_online" target="_blank">
                <i class='bx bx-scroll'></i> André
            </a>

            <a href="https://emanoel020324-prog.github.io/Meu_Curriculo_on-line/" target="_blank">
                <i class='bx bx-scroll'></i> Emanoel
            </a>

            <a href="https://kauan-pimentel.github.io/meu-site" target="_blank">
                <i class='bx bx-scroll'></i> Kauan
            </a>
        </div>

        <p class="copy">© 2025 Cineverso — Todos os direitos reservados</p>
    </footer>

    <script src="script.js"></script>
</body>

</html>