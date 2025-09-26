<?php
// process.php
// Este arquivo PHP é responsável por processar os dados enviados por um formulário HTML via método POST.

// Verifica se o método de requisição utilizado foi POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

// Recupera o valor do campo 'nome' enviado pelo formulário e aplica a funcao htmlspecialchars
// para evitar a execuçao de codigo HTML ou JavaScript (protecao contra XSS)
$nome = htmlspecialchars(string: $_POST["nome"]);

// Recupera o valor do campo 'email' enviado pelo formulário e aplica a funcao htmlspecialchars
// para sanitizar o dado e evitar injeção de código malicioso
$email = htmlspecialchars(string: $_POST["email"]);

// Recupera o valor do campo 'mensagem' enviado pelo formulário e aplica a função htmlspecialchars
// para garantir que o conteúdo seja exibido como texto puro
$mensagem = htmlspecialchars(string: $_POST["mensagem"]);

$Sobrenome = htmlspecialchars(string: $_POST["Sobrenome"]);

$Idade = htmlspecialchars(string: $_POST["Idade"]);

// Exibe um título indicando que os dados foram recebidos
echo "<h2>Dados Recebidos: </h2>";

// Exibe o nome recebido, com formataçao HTML para destaque


// Exibe o e-mail recebido, com formatação HTML para destaque
echo "<p><strong>E-mail :< /strong> $email</p>";

// Exibe a mensagem recebida, com formatação HTML para destaque
echo "<p><strong>Mensagem :< /strong> $mensagem</p>";

} else {
// Caso o método de requisição não seja POST, exibe uma mensagem de erro
echo "Método de requisição inválido.";
}
?>