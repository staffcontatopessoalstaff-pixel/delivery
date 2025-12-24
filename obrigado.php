<?php
session_start();

// Limpa o carrinho e os dados do cliente para um novo pedido
unset($_SESSION['carrinho']);
unset($_SESSION['customer_info']);
unset($_SESSION['order_id']);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado!</title>
    <style>
        /* Estilos consistentes */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        :root { --primary-red: #d92d2d; }
        body { font-family: 'Roboto', sans-serif; text-align: center; padding-top: 50px; background-color: #f5f5f5; }
        .container { max-width: 450px; margin: auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #28a745; font-size: 28px; }
        p { color: #333; font-size: 18px; line-height: 1.6; }
        .btn-home { display: inline-block; margin-top: 30px; padding: 15px 30px; background-color: var(--primary-red); color: #fff; text-decoration: none; border-radius: 5px; font-weight: 500; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Obrigado pelo seu pedido!</h1>
        <p>Seu pagamento foi confirmado com sucesso. Já estamos preparando tudo com muito carinho para você!</p>
        <p>Acompanhe o status pelo seu WhatsApp.</p>
        <a href="index.php" class="btn-home">Fazer um Novo Pedido</a>
    </div>
</body>
</html>
