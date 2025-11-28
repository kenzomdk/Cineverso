<?php
session_start();
require 'config.php';

$tipo = $_GET['tipo'] ?? 'filme';  // CORRETO
$editId = $_GET['edit'] ?? null;

$tabelas = [
    'filme' => 'filmes',
    'serie' => 'series',
    'anime' => 'animes'
];

if (!isset($tabelas[$tipo])) die("Tipo inválido.");

$tabela = $tabelas[$tipo];

$editData = null;

if ($editId) {
    $stmt = $conn->prepare("SELECT * FROM $tabela WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();

    if (!$editData) die("Registro não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['title'];
    $genero = $_POST['genre'];
    $sinopse = $_POST['synopsis'];
    $imagem = $_POST['image_data'] ?: ($_POST['old_image'] ?? null);

    if (!empty($_POST['edit_id'])) {

        $id = intval($_POST['edit_id']);
        $stmt = $conn->prepare("UPDATE $tabela SET titulo=?, genero=?, sinopse=?, imagem=? WHERE id=?");
        $stmt->bind_param("ssssi", $titulo, $genero, $sinopse, $imagem, $id);
        $stmt->execute();

        $_SESSION['msg'] = "Recomendação atualizada!";
        header("Location: {$tipo}s.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO $tabela (titulo, genero, sinopse, imagem) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titulo, $genero, $sinopse, $imagem);
    $stmt->execute();

    $_SESSION['msg'] = "Recomendação adicionada!";
    header("Location: {$tipo}s.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title><?= $editId ? "Editar" : "Recomendar" ?> <?= ucfirst($tipo) ?></title>

<link rel="stylesheet" href="recomendar.css">
<link rel="stylesheet" href="conteudo.css">

</head>

<body class="gradient-bg">

<header>
    <a href="<?= $tipo ?>s.php" class="logo">Cineverso</a>
</header>

<main class="recomendar-main">

    <div class="recomendar-card">

        <button class="close-x" onclick="location.href='<?= $tipo ?>s.php'">X</button>

        <h2><?= $editId ? "Editar" : "Recomendar" ?> <?= ucfirst($tipo) ?></h2>

        <form method="post">

            <input type="hidden" name="edit_id" value="<?= $editId ?>">
            <input type="hidden" name="old_image" value="<?= $editData['imagem'] ?? '' ?>">

            <label>Nome</label>
            <input required name="title"
                value="<?= $editData['titulo'] ?? '' ?>">

            <label>Gênero</label>
            <select name="genre" required>
                <option value="">Selecione</option>

                <?php
                $generos = ["Ação","Comédia","Terror","Drama","Romance","Animação","Ficção Científica"];
                foreach ($generos as $g) {
                    $sel = ($editData && $editData['genero'] === $g) ? "selected" : "";
                    echo "<option $sel>$g</option>";
                }
                ?>
            </select>

            <label>Sinopse</label>
            <textarea name="synopsis" required><?= $editData['sinopse'] ?? '' ?></textarea>

            <label>Imagem</label>
            <input type="file" id="img_input" accept="image/*">

            <input type="hidden" name="image_data" id="image_data">

            <img id="preview" class="preview-box"
                style="<?= !empty($editData['imagem']) ? 'display:block' : 'display:none' ?>"
                src="<?= $editData['imagem'] ?? '' ?>">

            <button class="btn primary">Salvar</button>

        </form>

    </div>

</main>

<script>
const img = document.getElementById('img_input');
const preview = document.getElementById('preview');
const hidden = document.getElementById('image_data');

img.onchange = e => {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        preview.src = ev.target.result;
        preview.style.display = 'block';
        hidden.value = ev.target.result;
    };
    reader.readAsDataURL(file);
};
</script>

</body>
</html>
