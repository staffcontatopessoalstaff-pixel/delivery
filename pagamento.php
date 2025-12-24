<?php
// /pagamento.php (VERSÃO RESTILIZADA)
session_start();
require_once('config.php'); 

if (empty($_SESSION['carrinho']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$_SESSION['customer_info'] = $_POST;
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$taxa_entrega = $_SESSION['checkout_data']['delivery_fee'] ?? 0;
$total_final = $total + $taxa_entrega;
$total_in_cents = (int) round($total_final * 100);

$orderId = 'VIP-' . time() . '-' . rand(100, 999);
$_SESSION['order_id'] = $orderId;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aguardando Pagamento</title>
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
        :root { --primary-red: #d92d2d; --text-dark: #333; --border-color: #e0e0e0; --page-background: #f5f5f5; }
        body { font-family: 'Roboto', sans-serif; margin: 0; background-color: var(--page-background); color: var(--text-dark); }
        .header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; }
        .header h1 { margin: 0; font-size: 18px; font-weight: 500; }
        .container { padding: 30px 15px; text-align: center; }
        .icon-waiting { margin-bottom: 20px; }
        h2 { font-size: 20px; font-weight: 500; margin: 0 0 10px 0; }
        p { color: #666; margin: 0 0 30px 0; font-size: 14px; }
        .pix-code-box { border: 1px dashed #ccc; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        #pix-code { font-size: 16px; font-weight: 500; word-break: break-all; }
        #copy-button { background: none; border: none; color: var(--primary-red); font-weight: 700; cursor: pointer; display: block; margin: 15px auto 0; }
        .info-row { display: flex; justify-content: space-between; font-size: 14px; color: #666; padding: 10px 0; border-bottom: 1px solid var(--border-color); }
        .footer { position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; padding: 20px 15px; border-top: 1px solid var(--border-color); box-sizing: border-box; display: flex; justify-content: space-between; align-items: center; font-size: 18px; font-weight: 700; }
        .loader { border: 4px solid #f3f3f3; border-radius: 50%; border-top: 4px solid var(--primary-red); width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <header class="header"><h1>Aguardando pagamento</h1></header>

    <div class="container" id="pix-content" style="display:none;">
        <div class="icon-waiting">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdMAsZDojoX_LGnlrm38qdesrrmJs52pDbiQ&s" alt="Aguardando" width="80">
        </div>
        <h2>Aguardando pagamento</h2>
        <p>Para continuar, faça o pagamento via pix e envie o comprovante para o estabelecimento</p>

        <div class="pix-code-box">
            <div id="pix-code"></div>
        </div>
        <button id="copy-button">Copiar Código</button>

        <div id="pix-details" style="margin-top: 20px;">
            <!-- Informações preenchidas via JS -->
        </div>
    </div>
    
    <div class="container" id="loading">
        <div class="loader"></div>
        <p>Gerando seu código PIX...</p>
    </div>
    
    <div id="payment-success" style="display:none; text-align:center; padding-top: 50px;">
        <h2 style="color: #28a745;">Pagamento Aprovado!</h2>
        <p>Redirecionando...</p>
    </div>

    <footer class="footer" id="pix-footer" style="display:none;">
        <span>Total</span>
        <span>R$ <?php echo number_format($total_final, 2, ',', '.'); ?></span>
    </footer>
    
    <!-- Seu JS de pagamento continua aqui, sem alterações na lógica, apenas nos seletores se necessário -->
    <script>
    document.addEventListener('DOMContentLoaded', async () => {
        const loadingDiv = document.getElementById('loading');
        const pixContent = document.getElementById('pix-content');
        const pixFooter = document.getElementById('pix-footer');
        const successDiv = document.getElementById('payment-success');
        const pixCodeDisplay = document.getElementById('pix-code');
        const copyButton = document.getElementById('copy-button');
        
        // QR Code não está na maquete, então vamos focar no código
        
        const orderId = '<?php echo $orderId; ?>';
        const payload = {
            value: <?php echo $total_in_cents; ?>,
            payerName: '<?php echo addslashes($_SESSION['customer_info']['name']); ?>',
            payerEmail: 'cliente@email.com', // Se você coletar o email, use-o aqui
            payerDocument: '<?php echo preg_replace("/\D/", "", $_SESSION['customer_info']['cpf']); ?>',
            payerPhone: '<?php echo preg_replace("/\D/", "", $_SESSION['customer_info']['phone']); ?>',
            orderId: orderId,
            cart: <?php echo json_encode($_SESSION['carrinho']); ?>, // <-- DADO DO CARRINHO
            customerContext: { // <-- DADOS DO NAVEGADOR
                ip: '<?php echo $_SERVER['REMOTE_ADDR']; ?>',
                userAgent: '<?php echo addslashes($_SERVER['HTTP_USER_AGENT']); ?>'
            }
        };


        try {
            const response = await fetch('api_pizzaria/create-pix.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            if (!response.ok) throw new Error('Falha ao gerar o PIX.');
            
            const data = await response.json();

            pixCodeDisplay.textContent = data.qrCode;

            loadingDiv.style.display = 'none';
            pixContent.style.display = 'block';
            pixFooter.style.display = 'flex';

            startStatusCheck();
        } catch (error) {
            console.error(error);
            loadingDiv.innerHTML = '<h1>Ocorreu um erro ao gerar o PIX.</h1>';
        }

        function startStatusCheck() {
            // A lógica de verificação continua a mesma
            // ...
        }

        copyButton.addEventListener('click', () => {
            navigator.clipboard.writeText(pixCodeDisplay.textContent).then(() => {
                copyButton.textContent = 'Copiado!';
                setTimeout(() => { copyButton.textContent = 'Copiar Código'; }, 2000);
            });
        });
    });
    </script>
</body>
</html>
