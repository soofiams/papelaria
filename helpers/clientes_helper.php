<?php

function get_produto($id){
  $resultado = select_sql_unico("SELECT * FROM produtos WHERE id=$id");
  return $resultado;
}

?>