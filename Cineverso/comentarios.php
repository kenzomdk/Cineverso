<?php
session_start();
require 'config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM comentarios WHERE id = $id");
    $_SESSION['msg'] = "Comentário removido!";
    header("Location: comentarios.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $tipo = trim($_POST['tipo']);
    $mensagem = trim($_POST['mensagem']);

    if (!empty($nome) && !empty($mensagem)) {
        $stmt = $conn->prepare("INSERT INTO comentarios (nome, tipo, mensagem) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $tipo, $mensagem);
        $stmt->execute();

        $_SESSION['msg'] = "Comentário enviado com sucesso!";
        header("Location: comentarios.php");
        exit;
    }
}

$comentarios = [];
$result = $conn->query("SELECT * FROM comentarios ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    $comentarios = $result->fetch_all(MYSQLI_ASSOC);
}

$name = $_SESSION['name'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineverso - Comentários</title>

    <link rel="stylesheet" href="conteudo.css">
    <link rel="stylesheet" href="botao.css">
    <link rel="stylesheet" href="recomendar.css">
    <link rel="stylesheet" href="comentarios.css">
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
                        <a href="series.php" class="mobile-only">Séries</a>
                        <a href="animes.php" class="mobile-only">Animes</a>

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

        <h1 style="color:#fff; margin-top:30px;">Envie sua opinião</h1>

        <form class="recomendar-form" method="POST" style="margin-top:25px;">

            <label>Seu nome</label>
            <input
                type="text"
                name="nome"
                value="<?= htmlspecialchars($name) ?>"
                readonly
                style="background: rgba(255,255,255,0.25); cursor: not-allowed;">

            <label>Tipo de comentário</label>
            <select name="tipo" required>
                <option value="sugestão">Sugestão</option>
                <option value="ideia">Ideia</option>
                <option value="reclamação">Reclamação</option>
            </select>

            <label>Mensagem</label>
            <textarea name="mensagem" placeholder="Digite sua mensagem..." required></textarea>

            <button class="btn-recomendar" type="submit">Enviar Comentário</button>
        </form>

        <h1 style="color:#fff; margin-top:50px;">Comentários enviados</h1>

        <div class="cards-grid">
            <?php if (!empty($comentarios)): ?>
                <?php foreach ($comentarios as $c): ?>
                    <div class="movie-card">

                        <div class="movie-info">
                            <h3><?= htmlspecialchars($c['nome']) ?></h3>
                            <p class="genre"><?= ucfirst($c['tipo']) ?></p>
                            <p class="synopsis"><?= nl2br(htmlspecialchars($c['mensagem'])) ?></p>
                            <p style="opacity:.7; font-size:14px; margin-top:6px;">
                                Enviado em: <?= date("d/m/Y H:i", strtotime($c['data_envio'])) ?>
                            </p>

                            <div class="movie-buttons">
                                <a class="btn small danger"
                                    href="comentarios.php?delete=<?= $c['id'] ?>"
                                    onclick="return confirm('Tem certeza que deseja remover este comentário?');">
                                    Remover
                                </a>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <p style="color:#fff; margin-top:20px;">
                    Nenhum comentário enviado ainda.
                </p>
            <?php endif; ?>
        </div>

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