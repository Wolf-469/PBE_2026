
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório da Agenda</title>
</head>
<body>

    <h1>Minha Agenda</h1>

    <?php

    if (isset($_SESSION["ultimo"])) {
        echo "<p>Último contato cadastrado: "
        . $_SESSION["ultimo"] . "</p>";
    }

    if (!isset($_SESSION["contatos"]) ||
        count($_SESSION["contatos"]) == 0) {

        echo "<h3>Agenda vazia.</h3>";

    } else {

        $familia = 0;
        $amigos = 0;
        $trabalho = 0;

        foreach ($_SESSION["contatos"] as $contato) {

            if ($contato["categoria"] == "Família") {
                $familia++;

            } elseif ($contato["categoria"] == "Amigos") {
                $amigos++;

            } else {
                $trabalho++;
            }
        }

        echo "<p>Total de contatos: "
        . count($_SESSION["contatos"]) . "</p>";

    ?>

        <table border="1" cellpadding="8">

            <tr>
                <th>Posição</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Categoria</th>
                <th>Excluir</th>
            </tr>

            <?php

            foreach ($_SESSION["contatos"] as $posicao => $contato) {

                echo "<tr>";

                echo "<td>" . $posicao . "</td>";
                echo "<td>" . $contato["nome"] . "</td>";
                echo "<td>" . $contato["telefone"] . "</td>";
                echo "<td>" . $contato["categoria"] . "</td>";

                echo "<td>
                    <a href='excluir.php?id=" . $posicao . "'>
                    Excluir</a>
                </td>";

                echo "</tr>";
            }

            ?>

        </table>

        <h3>Contatos por categoria:</h3>

        <p>Família: <?php echo $familia; ?></p>
        <p>Amigos: <?php echo $amigos; ?></p>
        <p>Trabalho: <?php echo $trabalho; ?></p>

    <?php
    }
    ?>

    <br>

    "<a href='view.php'>Cadastrar outro</a>"

    <br><br>

    "<a href='limpar.php'>Limpar agenda</a>"

</body>
</html>
