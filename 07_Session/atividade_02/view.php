
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
</head>
<body>

    <h1>Cadastrar Contato</h1>

    <form action="logica.php" method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>
        <br><br>

        <label>Telefone:</label>
        <input type="tel" name="telefone" required>
        <br><br>

        <label>Categoria:</label>
        <select name="categoria" required>
            <option value="">Selecione</option>
            <option value="Família">Família</option>
            <option value="Amigos">Amigos</option>
            <option value="Trabalho">Trabalho</option>
        </select>
        <br><br>

        <button type="submit">Salvar</button>

    </form>

</body>
</html>
