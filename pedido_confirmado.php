<?php
// /pedido_confirmado.php
session_start();

if (empty($_SESSION['whatsapp_message'])) {
    header('Location: index.php');
    exit;
}

$whatsapp_message = $_SESSION['whatsapp_message'];
$whatsapp_number = '5511999999999'; // <-- TROQUE PELO SEU NÚMERO DE WHATSAPP com código do país

$whatsapp_link = "https://wa.me/{$whatsapp_number}?text=" . urlencode($whatsapp_message);

// Limpa a sessão para um novo pedido
unset($_SESSION['carrinho']);
unset($_SESSION['checkout_data']);
unset($_SESSION['customer_info']);
unset($_SESSION['whatsapp_message']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado</title>
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?php echo defined('FB_PIXEL_ID') ? FB_PIXEL_ID : ''; ?>');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=<?php echo defined('FB_PIXEL_ID') ? FB_PIXEL_ID : ''; ?>&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        :root { --primary-red: #d92d2d; }
        body { font-family: 'Roboto', sans-serif; text-align: center; padding: 50px 20px; background-color: #f5f5f5; }
        .container { max-width: 450px; margin: auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #28a745; font-size: 28px; }
        p { color: #333; font-size: 18px; line-height: 1.6; }
        .btn-whatsapp { display: inline-block; margin-top: 30px; padding: 15px 30px; background-color: #25D366; color: #fff; text-decoration: none; border-radius: 5px; font-weight: 700; font-size: 16px; }
        .btn-home { display: inline-block; margin-top: 15px; padding: 10px 20px; background-color: var(--primary-red); color: #fff; text-decoration: none; border-radius: 5px; font-weight: 500; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pedido Enviado!</h1>
        <p>Seu pedido foi recebido. Por favor, clique no botão abaixo para confirmar e enviar via WhatsApp.</p>
        <a href="<?php echo $whatsapp_link; ?>" target="_blank" class="btn-whatsapp">Confirmar Pedido no WhatsApp</a>
        <a href="index.php" class="btn-home">Fazer um Novo Pedido</a>
    </div>
</body>
</html>
