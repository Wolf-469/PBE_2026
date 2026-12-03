<?php
session_start();

// session_destroy();

$_SESSION['usuario'] = "Brenda";
$_SESSION['plano'] = "Premium";

echo "<h4>Primeiro Print <h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

$_SESSION['playlist'][] =[
    "musica" => "Aurora",
    "artista" => "Jão",
    "duracao" => "3min 41s"
];

$_SESSION['playlist'] [] =[
    "musica" => "Pós",
    "artista" => "Felipe e Rodrigo",
    "duracao" => "2min 55s"

];

$_SESSION['playlist'] [] = [
    "musica" => "Nega",
    "artista" => "Luan Santana",
    "duracao" => "4min 15s"
];

unset($_SESSION['playlist']);
unset($_SESSION['musica'][1]);

echo "<h4>Terceiro Print</h4>";
echo"<pre>";
print_r($_SESSION);
echo "</pre";
echo "<br>";
echo "<a href='view_relatorio.php'> Exibir dados </a>";
