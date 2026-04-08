<form method="post"> <!-- Início do formulário usando método POST -->
    Nome: <input type="text" name="nome"><br><br> <!-- Campo para digitar o nome -->
    Idade: <input type="number" name="idade"><br><br> <!-- Campo para digitar a idade -->
    Cidade: <input type="text" name="cidade"><br><br> <!-- Campo para digitar a cidade -->
    <input type="submit" value="Enviar"> <!-- Botão para enviar -->
</form>

<?php
if ($_POST) { // Verifica se o formulário foi enviado
    $nome = $_POST['nome']; // Guarda o nome digitado
    $idade = $_POST['idade']; // Guarda a idade digitada
    $cidade = $_POST['cidade']; // Guarda a cidade digitada

    echo "<br>Olá, $nome! Você tem $idade anos e mora em $cidade."; // Mostra a mensagem
}
?>