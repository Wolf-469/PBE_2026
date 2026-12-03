<?php
session_start();

// remover da lista
// remover apenas uma lista
//unset($_SESSION['nome']); //remover uma posicao da session
//unset($_SESSION['turma'][1]); // remover um itens da lista

session_destroy(); //apagar tudo de uma vez

echo "<h4> Após remover </h4>";
echo "<pre>";
print_r($_SESSION);
echo"</pre>";