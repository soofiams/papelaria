<?php

require_once "requisitos.php";
$usuario = verificar_logado();
$pagina = "editar";
$editar = (!empty($_GET["editar"])) ? intval($_GET["editar"]) : "";

$form = !empty($_GET["editar"]) && !empty($_GET["nome"]) && isset($_GET["stock"]) && !empty($_GET["preco"]);
if($form){
  $nome = $_GET["nome"];
  $preco = $_GET["preco"];
  $stock = $_GET["stock"];

  idu_sql("UPDATE produtos SET nome='$nome', preco=$preco, stock=$stock WHERE id=$editar");
  header("Location: editar.php");
}

$pe = select_sql_unico("SELECT * FROM produtos WHERE id=$editar");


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

        <div class="row mt-5">
      <div class="col-12">
        <form action="" class="caixa">

          <input type="hidden" name="editar" value="<?= $editar ?>">

          <input type="text" name="nome" placeholder="Nome" autofocus required value="<?= $pe["nome"] ?>">
          <br><br>
          <input type="number" name="preco" placeholder="Preço" step="0.01" min="0.01" required value="<?= $pe["preco"] ?>">
          <br><br>
          <input type="number" name="stock" placeholder="Stock" min="0" required value="<?= $pe["stock"] ?>">
          <br><br>
          <input type="submit" value="Editar">

        </form>
      </div>
    </div>