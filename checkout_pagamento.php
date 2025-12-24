<?php
// /checkout_pagamento.php
session_start();
require_once('config.php'); // Inclui o config para o ID do Pixel

if (empty($_SESSION['carrinho'])) {
    header('Location: index.php');
    exit;
}

// Processa dados do POST (seja do endereço ou do tipo de entrega)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Se veio do formulário de endereço, salva os dados do cliente e do endereço
    if(isset($_POST['address_street'])) {
        $_SESSION['customer_info'] = [
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'cpf' => $_POST['cpf'],
            'email' => $_POST['email'] ?? 'cliente@email.com' // Garante um email padrão
        ];
        $_SESSION['checkout_data']['address'] = [
            'cep' => $_POST['cep'],
            'street' => $_POST['address_street'],
            'number' => $_POST['address_number'],
            'complement' => $_POST['complement'],
            'neighborhood' => $_POST['neighborhood'],
            'reference' => $_POST['reference'],
            'city' => $_POST['city'],
            'state' => $_POST['state'],
        ];
    } 
    // Se veio direto da seleção de tipo (sem entrega), salva apenas o tipo de entrega
    else if (isset($_POST['delivery_type'])) {
         $_SESSION['checkout_data'] = [
            'delivery_type' => $_POST['delivery_type'],
            'delivery_fee' => floatval($_POST['delivery_fee'])
        ];
    }
}

// Calcula os totais
$subtotal = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$taxa_entrega = $_SESSION['checkout_data']['delivery_fee'] ?? 0;
$total = $subtotal + $taxa_entrega;

// Define para qual página o botão de voltar deve apontar
$back_link = ($_SESSION['checkout_data']['delivery_type'] === 'entrega') ? 'checkout_endereco.php' : 'checkout_entrega.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminar Pedido</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        body { font-family: 'Roboto', sans-serif; margin: 0; background-color: var(--page-background); }
        .header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; }
        .header a { color: white; text-decoration: none; font-size: 24px; margin-right: 15px; }
        .header h1 { margin: 0; font-size: 18px; font-weight: 500; }
        .container { padding: 20px 15px; }
        .summary { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px; }
        .summary-row.total { font-weight: 700; font-size: 18px; margin-top: 15px; border-top: 1px solid var(--border-color); paddingTop: 15px; }
        .payment-options h2 { text-align: center; font-size: 16px; color: #666; margin-bottom: 20px; }
        .options-container { display: flex; gap: 15px; }
        .payment-option { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #fff; padding: 25px 15px; border: 1px solid var(--border-color); border-radius: 8px; text-decoration: none; color: var(--text-dark); font-weight: 500; transition: transform 0.2s; }
        .payment-option:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .payment-option i { font-size: 24px; margin-bottom: 10px; color: var(--primary-red); }
        .payment-option i.fa-pix { color: #00A39C; } /* Cor do PIX */
    </style>
</head>
<body>
    <header class="header">
        <a href="<?php echo $back_link; ?>">&lt;</a>
        <h1>Terminar Pedido</h1>
    </header>

    <div class="container">
        <div class="summary">
            <div class="summary-row">
                <span>Pedido</span>
                <span>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>
            </div>
            <div class="summary-row">
                <span>Taxa de entrega</span>
                <span>R$ <?php echo number_format($taxa_entrega, 2, ',', '.'); ?></span>
            </div>
            <div class="summary-row total">
                <span>Total a pagar</span>
                <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
            </div>
        </div>

        <div class="payment-options">
            <h2>Qual a forma de pagamento?</h2>
            <div class="options-container">
                <a href="finalizar_pedido.php?method=delivery" class="payment-option">
                    <i class="fas fa-wallet"></i>
                    <span>Pagar na Entrega</span>
                </a>
                <a href="finalizar_pedido.php?method=pix" class="payment-option">
                    <i class="fab fa-pix"></i>
                    <span>Pix</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Disparo do Evento InitiateCheckout do Facebook Pixel -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cartValue = <?php echo number_format($total, 2, '.', ''); ?>;
            const numItems = <?php echo count($_SESSION['carrinho']); ?>;
            const contentIds = <?php echo json_encode(array_column($_SESSION['carrinho'], 'product_id')); ?>;

            if (typeof fbq === 'function') {
                fbq('track', 'InitiateCheckout', {
                    value: cartValue,
                    currency: 'BRL',
                    num_items: numItems,
                    content_ids: contentIds,
                    content_type: 'product'
                });
            }
        });
    </script>

</body>
</html>
