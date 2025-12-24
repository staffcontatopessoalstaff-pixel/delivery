<?php
session_start();
require_once('dados_produtos.php'); 
require_once('produtos_config.php'); 
require_once('config.php'); // <-- CORREÇÃO: Esta linha foi adicionada para o Pixel funcionar
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Pizzaria e Hamburgueria</title>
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
        :root { --primary-red: #d92d2d; --text-dark: #333333; --text-light: #6f6f6f; --border-color: #e0e0e0; --background-color: #ffffff; --page-background: #f5f5f5; }
        body { font-family: 'Roboto', sans-serif; margin: 0; padding: 0; background-color: var(--page-background); color: var(--text-dark); padding-bottom: 70px; }
        .header-container { position: relative; color: white; text-align: center; }
        .header-background { width: 100%; height: 180px; object-fit: cover; display: block; }
        .header-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.4); display: flex; flex-direction: column; justify-content: flex-start; padding: 15px; }
        .header-login { position: absolute; top: 15px; right: 15px; display: flex; align-items: center; gap: 8px; font-size: 16px; font-weight: 500; }
        .header-login .icon-user { width: 24px; height: 24px; border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E"); background-size: 16px; background-repeat: no-repeat; background-position: center; }
        .store-info { background: var(--background-color); color: var(--text-dark); padding: 20px 15px; text-align: center; margin-top: -5px; }
        .store-info h1 { font-size: 22px; margin: 0 0 5px 0; }
        .store-info .address { color: #007bff; font-size: 14px; margin-bottom: 20px; }
        .delivery-info { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .delivery-info div { flex: 1; }
        .delivery-info strong { display: block; font-size: 14px; font-weight: 500; }
        .delivery-info span { font-size: 14px; color: var(--text-light); }
        .main-icons { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .main-icons .icon-group { display: flex; flex-direction: column; align-items: center; gap: 8px; color: var(--text-light); font-size: 14px; }
        .main-icons .icon-shape { width: 40px; height: 40px; border: 1px solid var(--border-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .main-icons svg { width: 24px; height: 24px; fill: var(--text-light); }
        .store-status { color: var(--text-light); }
        .store-status span { color: var(--primary-red); font-weight: 700; }
        .banner img { width: 100%; display: block; }
        .main-content { padding-bottom: 20px; }
        .category-section { background-color: var(--background-color); margin-top: 10px; }
        .category-title { font-size: 18px; font-weight: 500; padding: 15px; border-bottom: 1px solid var(--border-color); }
        .product-list { padding: 0 15px; }
        .product-card-link { text-decoration: none; color: inherit; display: block; }
        .product-card { display: flex; align-items: center; padding: 15px 0; border-bottom: 1px solid var(--border-color); }
        .product-card-link:last-of-type .product-card { border-bottom: none; }
        .product-card .product-image { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-right: 15px; flex-shrink: 0; }
        .product-card .details { flex-grow: 1; }
        .product-card h3 { font-size: 15px; font-weight: 500; margin: 0 0 5px 0; }
        .product-card .description { font-size: 13px; color: var(--text-light); margin: 0 0 10px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-card .price-info { display: flex; align-items: center; gap: 8px; }
        .product-card .price { font-size: 15px; font-weight: 500; }
        .product-card .old-price { text-decoration: line-through; color: var(--text-light); font-size: 13px; }
        .promo-tag { background-color: var(--primary-red); color: white; font-size: 11px; font-weight: 500; padding: 4px 10px; margin-top: 10px; display: inline-block; border-radius: 4px; }
        .footer-nav { position: fixed; bottom: 0; left: 0; width: 100%; height: 60px; background-color: var(--primary-red); display: flex; justify-content: space-around; align-items: center; border-top: 1px solid #c12222; z-index: 1000; }
        .footer-nav a { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: white; font-size: 12px; }
        .footer-nav svg { width: 24px; height: 24px; fill: white; margin-bottom: 4px; }
    </style>
</head>
<body>
    <header class="header-container">
        <img src="https://images.multipedidos.com.br/covers/0PHIJwC26ZxGoBDTdXOR5h4nukmEAJafiLTwh9EtVcq8p3jrHUSMOYs8F5tbeRBz.jpg" alt="Background da pizzaria" class="header-background">
        <div class="header-overlay">
            <div class="header-login">
                <div class="icon-user"></div>
                Entrar
            </div>
        </div>
    </header>

    <div class="store-info">
        <h1>TERRITORIO DA PIZZA E HAMBURGUERIA LTDA</h1>
        <p class="address">A 5 kilometros de você</p>
        <div class="delivery-info">
            <div><strong>Entrega</strong><span>45min - 1h 0min</span></div>
            <div><strong>Levantamento</strong><span>35min</span></div>
        </div>
        <div class="main-icons">
            <div class="icon-group"><div class="icon-shape"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg></div>Pagamentos</div>
            <div class="icon-group"><div class="icon-shape"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg></div>Horários</div>
            <div class="icon-group"><div class="icon-shape"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v2h-2zm0 4h2v6h-2z"/></svg></div>Informações</div>
        </div>
        <div class="store-status">Funcionamento<br><span>ABERTO</span></div>
    </div>

    <div class="banner">
        <img src="https://images.multipedidos.com.br/highlightImages/27503ed69244083d45c8664a938f81f0f29c0688042905601f69e45e060ac890/lg_27503ed69244083d45c8664a938f81f0f29c0688042905601f69e45e060ac890.jpg" alt="Açaí no Copo">
    </div>

  <main class="main-content">
        <?php foreach ($categories as $category => $products): ?>
            <section class="category-section">
                <h2 class="category-title"><?php echo htmlspecialchars($category); ?></h2>
                <div class="product-list">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $hasOptions = isset($productOptions[$product['id']]);

                            if ($hasOptions) {
                                // Se tem opções, o link leva para a página de personalização
                                $product_link = 'produto.php?id=' . urlencode($product['id']);
                            } else {
                                // Se NÃO tem opções, o link adiciona direto ao carrinho via GET
                                $product_link = 'carrinho.php?action=add_simple&id=' . urlencode($product['id']);
                            }
                        ?>
                        <a href="<?php echo $product_link; ?>" class="product-card-link">
                            <div class="product-card">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                                <div class="details">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                                    <div class="price-info">
                                        <?php if (isset($product['old_price'])): ?>
                                            <span class="old-price">R$ <?php echo htmlspecialchars($product['old_price']); ?></span>
                                        <?php endif; ?>
                                        <span class="price">R$ <?php echo htmlspecialchars($product['price']); ?></span>
                                    </div>
                                    <?php if (isset($product['promo_text'])): ?>
                                        <div class="promo-tag"><?php echo htmlspecialchars($product['promo_text']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>


    <footer class="footer-nav">
        <a href="index.php"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>Cardápio</a>
        <a href="carrinho.php"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>Pedidos</a>
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>Perfil</a>
    </footer>
</body>
</html>
