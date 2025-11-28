<?php
session_start();

$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? '';

session_unset();
if ($name !== null) $_SESSION['name'] = $name;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineverso</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>

<body>

<header>
    <a href="#" class="logo">Cineverso</a>

    <div class="user-auth">
        <?php if (!empty($name)): ?>

            <div class="profile-box">
                <div class="avatar-circle"><?= strtoupper($name[0]); ?></div>

                <div class="dropdown">

                    <a href="filmes.php" class="mobile-only">Filmes</a>
                    <a href="series.php" class="mobile-only">Séries</a>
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

<section class="hero">
    <?php if (!empty($name)): ?>
        <h1>Bem vindo, <?= $name ?>. Não esquece de apertar no seu perfil!</h1>
    <?php else: ?>
        <h1>Junte-se à Nossa Comunidade!</h1>
    <?php endif; ?>
</section>

<?php if (!empty($alerts)): ?>
    <div class="alert-box">
        <?php foreach ($alerts as $alert): ?>
            <div class="alert <?= $alert['type'] ?>">
                <i class='bx <?= $alert['type'] === 'success' ? "bxs-check-circle" : "bxs-x-circle"; ?>'></i>
                <span><?= $alert['message'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="auth-modal <?= $active_form === 'register' ? 'show slide' : ($active_form === 'login' ? 'show' : ''); ?>">

    <button type="button" class="close-btn-modal"><i class='bx bx-x'></i></button>

    <div class="form-box login">
        <h2>Login</h2>
        <form action="auth_process.php" method="POST">
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
                <i class='bx bxs-envelope'></i>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Senha" required>
                <i class='bx bxs-lock'></i>
            </div>

            <button type="submit" name="login-btn" class="btn">Login</button>
            <p>Não tem conta? <a href="#" class="register-link">Registrar</a></p>
        </form>
    </div>

    <div class="form-box register">
        <h2>Registrar</h2>
        <form action="auth_process.php" method="POST">
            <div class="input-box">
                <input type="text" name="name" placeholder="Nome" required>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
                <i class='bx bxs-envelope'></i>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Senha" required>
                <i class='bx bxs-lock'></i>
            </div>

            <button type="submit" name="register-btn" class="btn">Registrar</button>
            <p>Já tem conta? <a href="#" class="login-link">Login</a></p>
        </form>
    </div>

</div>

<script src="script.js"></script>

</body>
</html>
