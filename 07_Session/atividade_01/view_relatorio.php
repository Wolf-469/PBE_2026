
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Musical</title>
</head>
<body>

    <h1>Relatório da Playlist</h1>

    <?php
    if (isset($_SESSION["usuario"]) && isset($_SESSION["plano"])) {
        echo "<p>Usuário: " . $_SESSION["usuario"] . "</p>";
        echo "<p>Plano: " . $_SESSION["plano"] . "</p>";
    } else {
        echo "Nenhum usuário guardado na session.";
    }

    if (isset($_SESSION["playlist"]) && count($_SESSION["playlist"]) > 0) {
        echo "<p>Total de músicas: " . count($_SESSION["playlist"]) . "</p>";
    ?>

        <table border="1" cellpadding="8">
            <tr>
                <th>Posição</th>
                <th>Música</th>
                <th>Artista</th>
                <th>Duração</th>
            </tr>

            <?ph
            foreach ($_SESSION["playlist"] as $posicao => $musica) {
                echo "<tr>";
                echo "<td>" . $posicao . "</td>";
                echo "<td>" . $musica["musica"] . "</td>";
                echo "<td>" . $musica["artista"] . "</td>";
                echo "<td>" . $musica["duracao"] . " minutos</td>";
                echo "</tr>";
            }
            ?>

        </table>

    <?php
    } else {
        echo "<p>Playlist vazia.</p>";
    }
    ?>

    <br>
    "<a href='logica.php'>Rodar o logica.php de novo</a>

</body>
</html>
