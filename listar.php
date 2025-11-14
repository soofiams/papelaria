<?php

require_once "requisitos.php";
$usuario = verificar_logado();
$pagina = "listar";

$coluna = "";
$ordem = "";

$form = !empty($_GET["coluna"]) && !empty($_GET["ordem"]);
if ($form) {
    $coluna = $_GET["coluna"];
    $ordem = $_GET["ordem"];
    $produtos = select_sql("SELECT * FROM produtos ORDER BY $coluna $ordem");
} else {
    $produtos = select_sql("SELECT * FROM produtos");
}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEMA DE PAPELARIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="public/style.css">

</head>

<body>

    <div class="container-fluid my-4">

        <div class="row caixa">
            <div class="col-12 ">
                <h1>SISTEMA DE PAPELARIA 2024</h1>
                <br>
            </div>
            <br>
            <div class="col-12">
                <a href="home.php" class="<?= ($pagina == 'home') ? 'ativo' : '' ?>">Home</a>
                <a href="listar.php" class="<?= ($pagina == 'listar') ? 'ativo' : '' ?>">Listar Produtos</a>
                <a href="codigo.php" class="<?= ($pagina == 'codigo') ? 'ativo' : '' ?>">Pesquisar Código</a>
                <a href="cadastrar.php" class="<?= ($pagina == 'cadastrar') ? 'ativo' : '' ?>">Cadastrar Produto</a>
                <a href="editar.php" class="<?= ($pagina == 'editar') ? 'ativo' : '' ?>">Editar Produto</a>
                <a href="apagar.php" class="<?= ($pagina == 'apagar') ? 'ativo' : '' ?>">Deletar Produto</a>
                <a href="vendas.php" class="<?= ($pagina == 'vendas') ? 'ativo' : '' ?>">Registar Vendas</a>
                <a href="logout.php">Sair</a>
            </div>
        </div>
    <div class="row">
        <div class="col-12 caixa">
            <form action="">
                <label for="coluna">Coluna:</label>
                <select name="coluna" id="coluna">
                    <option value="id" <?= ($coluna == "id") ? "selected" : "" ?>>ID</option>
                    <option value="nome" <?= ($coluna == "nome") ? "selected" : "" ?>>Nome</option>
                    <option value="preco" <?= ($coluna == "preco") ? "selected" : "" ?>>Preço</option>
                    <option value="stock" <?= ($coluna == "stock") ? "selected" : "" ?>>Stock</option>
                </select>

                <br><br>
                <label for="ordem">Ordenação:</label><br>

                <input type="radio" name="ordem" value="ASC" <?= ($ordem == "ASC") ? "checked" : "" ?>> Ascendente
                <input type="radio" name="ordem" value="DESC" <?= ($ordem == "DESC") ? "checked" : "" ?>> Decrescente

                <br><br>
                <input type="submit" value="Enviar">
                <br><br>
            </form>

            <table>

                <tr>
                    <th class="<?= get_classe("id", $coluna, $ordem) ?>">ID</th>
                    <th class="<?= get_classe("nome", $coluna, $ordem) ?>">NOME</th>
                    <th class="<?= get_classe("preco", $coluna, $ordem) ?>">PREÇO</th>
                    <th class="<?= get_classe("stock", $coluna, $ordem) ?>">STOCK</th>

                </tr>

                <?php foreach ($produtos as $p): ?>

                    <tr>
                        <td><?= $p["id"] ?></td>
                        <td><?= $p["nome"] ?></td>
                        <td><?= $p["preco"] ?> €</td>
                        <td><?= $p["stock"] ?></td>

                    </tr>

                <?php endforeach ?>

            </table>
        </div>
    </div>
    </div>
</body>

</html>