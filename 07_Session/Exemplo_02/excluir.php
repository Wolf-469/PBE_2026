<?php
session_start();
// pega o campo id da url
// salva o valor na variável $id
$id = $_GET['id'];

// remover Um item da lista
unset($_SESSION['turma'][$id]);

echo "<h4> Removendo da lista </h4>";
// exibir a lista atualizada
require_once "view_relatorio.php";