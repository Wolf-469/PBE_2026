
<?php
session_start();

unset($_SESSION["contatos"]);
unset($_SESSION["ultimo"]);

require_once "view_relatorio.php";

?>
