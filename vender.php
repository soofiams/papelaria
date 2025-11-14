<?php
require_once "requisitos.php";
$pagina = "vendas";

$id = $_GET["id"] ?? null;
$mensagem = "";
$quantidade = isset($_GET["quantidade"]) ? intval($_GET["quantidade"]) : 0;

if ($id) {
    $produto = select_sql_unico("SELECT * FROM produtos WHERE id = $id");

    if ($quantidade > 0) {
        if ($quantidade > $produto["stock"]) {
            $mensagem = "Tentou vender mais do que há no stock!";
        } else {
            $novo_stock = $produto["stock"] - $quantidade;
            idu_sql("UPDATE produtos SET stock = $novo_stock WHERE id = $id");
            header("Location: vendas.php?id=$id");
            exit;
        }
    } elseif (isset($_GET["quantidade"])) {
        $mensagem = "Insira uma quantidade válida.";
    }
} else {
    $mensagem = "Produto não encontrado.";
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
        <div class="caixa">

            <h5>VENDER</h5>
            <br>

            <?php if ($mensagem): ?>
                <p style="color:red;"><?= $mensagem ?></p>
            <?php endif; ?>

            <form method="get">
    <table>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>PREÇO</th>
            <th>QUANTIDADE</th>
            <th>AÇÃO</th>
        </tr>
        <tr>
            <td><?= $produto["id"] ?></td>
            <td><?= $produto["nome"] ?></td>
            <td><?= number_format($produto["preco"], 2) ?> €</td>
            <td><?= $produto["stock"] ?></td>
            <td>
                <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                <input type="number" name="quantidade" required>
            </td>
        </tr>
    </table>

    <br>
  
    <input type="submit" value="VENDER">
</form>
        </div></div>
</body>

</html>