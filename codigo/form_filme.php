<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logar filme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2 class="mb-3">Logar filme</h2>

        <form action="salvar_filme.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Diretor(a)</label>
            <input type="text" name="diretor" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Ano de lançamento</label>
            <input type="number" name="ano" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dia em que assistiu</label>
            <input type="date" name="dia_assistido" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Gêneros</label>
            <?php
            $lista_generos = ["Ação", "Comédia", "Drama", "Terror", "Ficção científica", "Romance", "Animação", "Suspense"];

            foreach ($lista_generos as $genero) {
                echo "<label class='me-3'><input type='checkbox' name='generos[]' value='$genero'> $genero</label>";
            }
            ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Nota</label>
            <select name="estrelas" class="form-select">
                <option value="1">1 estrela</option>
                <option value="2">2 estrelas</option>
                <option value="3">3 estrelas</option>
                <option value="4">4 estrelas</option>
                <option value="5">5 estrelas</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Review</label>
            <textarea name="review" rows="5" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label><input type="checkbox" name="favorito" value="1"> Favorito</label>
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="listar_filme.php" class="btn btn-secondary">Voltar</a>
    </form>
    </div>
</body>
</html>
