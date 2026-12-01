<?php
// Só deixa entrar quem está logado
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logar música</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <div class="container">
        <h2>Logar música</h2>

        <form action="salvar_musica.php" method="post">
            Título: <br>
            <input type="text" name="titulo" class="form-control"> <br><br>

            Artista: <br>
            <input type="text" name="artista" class="form-control"> <br><br>

            Ano de lançamento: <br>
            <input type="number" name="ano_lancamento" class="form-control"> <br><br>

            Dia em que ouviu: <br>
            <input type="date" name="dia_ouvido" class="form-control"> <br><br>

            Nota: <br>
            <select name="estrelas" class="form-select">
                <option value="1">1 estrela</option>
                <option value="2">2 estrelas</option>
                <option value="3">3 estrelas</option>
                <option value="4">4 estrelas</option>
                <option value="5">5 estrelas</option>
            </select> <br><br>

            Review: <br>
            <textarea name="review" rows="5" class="form-control"></textarea> <br><br>

            <input type="checkbox" name="favorito" value="1"> Favorito <br><br>

            <input type="submit" value="Salvar" class="btn btn-success">
            <a href="listar_musica.php">Voltar</a>
        </form>
    </div>
</body>
</html>