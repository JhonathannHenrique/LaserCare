<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $mensagem = htmlspecialchars($_POST['mensagem']);


    $destinatario = "jhonathanhgeronimo@gmail.com"; 
    $assunto = "Novo contato do formulário";


    $corpo = "Nome: $nome\n";
    $corpo .= "Telefone: $telefone\n";
    $corpo .= "Email: $email\n";
    $corpo .= "Mensagem: $mensagem\n";

 
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    if (mail($destinatario, $assunto, $corpo, $headers)) {
        echo "Mensagem enviada com sucesso!";
    } else {
        echo "Falha ao enviar a mensagem.";
    }
} else {
    echo "Método de requisição inválido.";
}
?>