<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $pedido = nl2br($_POST['pedido']);

    $to = "SEUEMAIL@DOMINIO.com";
    $subject = "Novo pedido da Pizzaria";

    $body = "
    Nome: $nome<br>
    WhatsApp: $telefone<br><br>
    Pedido:<br>$pedido
    ";

    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    mail($to, $subject, $body, $headers);

    echo "<script>alert('Pedido enviado com sucesso!'); window.location.href='index.html';</script>";
}
?>
