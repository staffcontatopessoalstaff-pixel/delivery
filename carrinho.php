<?php
/*
=====================================================
 ARQUIVO: carrinho.php (VERSÃO CORRIGIDA)
=====================================================
*/
session_start();
require_once('dados_produtos.php');
require_once('config.php');

// Inicializa o carrinho na sessão se ainda não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// --- BLOCO DE LÓGICA PARA PROCESSAR AÇÕES NO CARRINHO ---

$action = $_GET['action'] ?? null;
$item_id = $_GET['id'] ?? null; // ID único do item no carrinho

// Processa ações vindas via GET (aumentar, diminuir, remover)
if ($action && $item_id) {
    foreach ($_SESSION['carrinho'] as $key => &$item) {
        if ($item['id'] === $item_id) {
            switch ($action) {
                case 'increase':
                    $item['quantity']++;
                    break;
                case 'decrease':
                    $item['quantity']--;
                    if ($item['quantity'] <= 0) {
                        unset($_SESSION['carrinho'][$key]);
                    }
                    break;
                case 'remove':
                    unset($_SESSION['carrinho'][$key]);
                    break;
            }
            break;
        }
    }
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    header('Location: carrinho.php');
    exit;
}

// Processa adição de item simples vindo da página inicial (index.php)
if (isset($_GET['action']) && $_GET['action'] === 'add_simple' && isset($_GET['id'])) {
    $productId = $_GET['id'];
    $productInfo = findProductById($productId, $categories);

    if ($productInfo) {
        $_SESSION['carrinho'][] = [
            'id' => uniqid('cart_'),
            'product_id' => $productId,
            'name' => $productInfo['name'],
            'price' => floatval(str_replace(',', '.', $productInfo['price'])),
            'options' => [],
            'quantity' => 1
        ];
    }
    header('Location: carrinho.php');
    exit;
}

// Processa adição de item com opções vindo da página de produto (produto.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $_SESSION['carrinho'][] = [
        'id' => uniqid('cart_'),
        'product_id' => $_POST['product_id'],
        'name' => $_POST['product_name'],
        'price' => floatval($_POST['final_price']),
        'options' => $_POST['options'] ?? [],
        'quantity' => 1
    ];
    header('Location: carrinho.php');
    exit;
}

// --- FIM DO BLOCO DE LÓGICA ---

// Calcula o valor total do carrinho para exibição
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Carrinho</title>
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
        :root {
            --primary-red: #d92d2d;
            --text-dark: #333333;
            --text-light: #6f6f6f;
            --border-color: #e0e0e0;
            --background-color: #ffffff;
            --page-background: #f5f5f5;
        }
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background-color: var(--page-background);
            color: var(--text-dark);
            padding-bottom: 150px; /* Espaço para o rodapé fixo */
        }
        .header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; position: sticky; top: 0; z-index: 100; }
        .header .back-link { color: white; text-decoration: none; font-size: 24px; margin-right: 15px; }
        .header h1 { margin: 0; font-size: 18px; font-weight: 500; }
        .cart-container { padding: 15px; }
        .empty-cart-message { text-align: center; padding: 60px 20px; background-color: var(--background-color); margin: 15px; border-radius: 8px; border: 1px dashed var(--border-color); }
        .empty-cart-message svg { width: 60px; height: 60px; fill: var(--text-light); margin-bottom: 20px; }
        .empty-cart-message h2 { font-size: 20px; margin: 0 0 10px 0; }
        .empty-cart-message p { color: var(--text-light); margin: 0 0 25px 0; }
        .empty-cart-message .btn-menu { display: inline-block; background-color: var(--primary-red); color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-weight: 500; }
        .cart-item { display: flex; background-color: var(--background-color); padding: 15px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .item-image { width: 70px; height: 70px; border-radius: 8px; object-fit: cover; margin-right: 15px; flex-shrink: 0; }
        .item-details { flex-grow: 1; }
        .item-details .item-name { font-weight: 700; font-size: 16px; margin: 0 0 8px 0; }
        .item-details .item-options { font-size: 13px; color: var(--text-light); list-style-type: none; padding-left: 0; margin: 0 0 10px 0; }
        .item-details .item-options li { margin-bottom: 4px; }
        .item-details .item-options strong { color: var(--text-dark); }
        .item-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
        .item-price { font-weight: 500; font-size: 16px; color: var(--primary-red); }
        .item-controls { display: flex; align-items: center; }
        .item-controls .quantity-btn { background-color: #f0f0f0; border: 1px solid var(--border-color); width: 32px; height: 32px; border-radius: 50%; font-size: 20px; cursor: pointer; display: flex; align-items: center; justify-content: center; text-decoration: none; color: var(--primary-red); font-weight: bold; }
        .item-controls .quantity { font-weight: 700; font-size: 18px; padding: 0 15px; min-width: 20px; text-align: center; }
        .item-controls .remove-btn { color: var(--text-light); text-decoration: none; font-size: 20px; margin-left: 20px; }
        .cart-summary { position: fixed; bottom: 0; left: 0; width: 100%; background-color: var(--background-color); border-top: 1px solid var(--border-color); padding: 15px; box-sizing: border-box; box-shadow: 0 -2px 10px rgba(0,0,0,0.08); }
        .total-price { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; margin-bottom: 15px; }
        .total-price span:last-child { color: var(--primary-red); }
        .summary-buttons { display: flex; gap: 10px; }
        .summary-buttons .btn { flex: 1; padding: 15px; border: none; border-radius: 5px; font-size: 16px; font-weight: 500; text-align: center; text-decoration: none; cursor: pointer; }
        .summary-buttons .add-more { background-color: #fff; color: var(--primary-red); border: 2px solid var(--primary-red); }
        .summary-buttons .checkout { background-color: #28a745; color: white; border: 2px solid #28a745; }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.php" class="back-link">&lt;</a>
        <h1>Produtos Escolhidos</h1>
    </header>

    <main class="cart-container">
        <?php if (empty($_SESSION['carrinho'])): ?>
            <div class="empty-cart-message">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                <h2>Seu carrinho está vazio</h2>
                <p>Adicione produtos do nosso cardápio para continuar.</p>
                <a href="index.php" class="btn-menu">Ver Cardápio</a>
            </div>
        <?php else: ?>
            <?php foreach ($_SESSION['carrinho'] as $item): ?>
                <?php
                    $product_info = findProductById($item['product_id'], $categories);
                    $image_url = $product_info['image_url'] ?? 'https://via.placeholder.com/150';
                ?>
                <div class="cart-item">
                    <img src="<?php echo htmlspecialchars($image_url); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                    <div class="item-details">
                        <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                        
                        <?php if(!empty($item['options'])): ?>
                            <ul class="item-options">
                            <?php foreach($item['options'] as $group_title => $choices): ?>
                                <li><strong><?php echo htmlspecialchars($group_title); ?>:</strong> 
                                    <?php echo htmlspecialchars(implode(', ', $choices)); ?>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="item-footer">
                            <p class="item-price">R$ <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?></p>
                            <div class="item-controls">
                                <a href="carrinho.php?action=decrease&id=<?php echo $item['id']; ?>" class="quantity-btn">-</a>
                                <span class="quantity"><?php echo $item['quantity']; ?></span>
                                <a href="carrinho.php?action=increase&id=<?php echo $item['id']; ?>" class="quantity-btn">+</a>
                                <a href="carrinho.php?action=remove&id=<?php echo $item['id']; ?>" class="remove-btn" title="Remover item">🗑️</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <?php if (!empty($_SESSION['carrinho'])): ?>
    <footer class="cart-summary">
        <div class="total-price">
            <span>TOTAL</span>
            <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
        </div>
        <div class="summary-buttons">
            <a href="index.php" class="btn add-more">+ Adicionar Itens</a>
            <a href="checkout_entrega.php" class="btn checkout">✓ Finalizar Pedido</a>
        </div>
    </footer>
    <?php endif; ?>

</body>
</html>
