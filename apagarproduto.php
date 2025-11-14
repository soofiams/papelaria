<?php

require_once "requisitos.php";
$usuario = verificar_logado();
$pagina = "apagar";

$apagar = (!empty($_GET["apagar"])) ? intval($_GET["apagar"]) : "";

$form = !empty($_GET["apagar"]) && !empty($_GET["resposta"]);


if ($form) {
  $id = intval($apagar);
idu_sql("DELETE FROM produtos WHERE id = $id");

  header("Location: apagar.php");
  exit;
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
    <div class="row mt-5 caixa">
      <div class="col-12 text-center">

      <form method="" action="apagarproduto.php">
  <h3>Tem certeza de que deseja deletar o produto (<?= $apagar ?>)?</h3>

  <input type="hidden" name="apagar" value="<?= $apagar ?>">
  <input type="hidden" name="resposta" value="sim">
  <br>
  <button type="submit" class="sim">Sim</button>
  <a href="apagar.php">
    <button type="button" class="apagar">Cancelar</button>
  </a>
</form>
      </div>
    </div>
  </div>

</body>

</html>