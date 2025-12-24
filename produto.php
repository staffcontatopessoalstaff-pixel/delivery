<?php
session_start();
require_once('dados_produtos.php');
require_once('produtos_config.php');
require_once('config.php');

$productId = $_GET['id'] ?? '';
$productInfo = findProductById($productId, $categories);
$productCustomOptions = $productOptions[$productId] ?? [];

if (!$productInfo) {
    die('Produto não encontrado.');
}

$isPizzaFlow = false;
if (count($productCustomOptions) >= 2) {
    $firstOptionTitle = $productCustomOptions[0]['title'] ?? '';
    $secondOptionTitle = $productCustomOptions[1]['title'] ?? '';
    if (stripos($firstOptionTitle, 'Borda') !== false && stripos($secondOptionTitle, 'Sabores') !== false) {
        $isPizzaFlow = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($productInfo['name']); ?></title>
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
    fbq('track', 'ViewContent', {
        content_name: '<?php echo addslashes($productInfo['name']); ?>',
        content_ids: ['<?php echo addslashes($productInfo['id']); ?>'],
        content_type: 'product',
        value: <?php echo floatval(str_replace(',', '.', $productInfo['price'])); ?>,
        currency: 'BRL'
    });
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?php echo defined('FB_PIXEL_ID') ? FB_PIXEL_ID : ''; ?>&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        :root { --primary-red: #d92d2d; --text-dark: #333333; --text-light: #6f6f6f; --border-color: #e0e0e0; --background-color: #ffffff; --page-background: #f5f5f5; }
        body { font-family: 'Roboto', sans-serif; margin: 0; background-color: var(--page-background); color: var(--text-dark); padding-bottom: 120px; }
        .product-header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; position: sticky; top: 0; z-index: 100; }
        .product-header .back-link { color: white; text-decoration: none; font-size: 24px; margin-right: 15px; }
        .product-header h1 { margin: 0; font-size: 18px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .options-section { background-color: var(--background-color); margin-bottom: 10px; padding: 20px 15px; }
        .step { display: none; }
        .step.active { display: block; }
        .section-header { border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 15px; }
        .section-header h2 { font-size: 20px; margin: 0 0 5px 0; }
        .section-header .rules .tag { background-color: #eee; padding: 3px 8px; border-radius: 12px; font-weight: 500; margin-right: 5px; display: inline-block; font-size: 12px; }
        /* NOVO: Estilo para os sub-títulos das etapas */
        .sub-header { font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px dashed var(--border-color); }
        .category-selector .btn-category, .option-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 10px; cursor: pointer; }
        .category-selector .btn-category.selected { border-color: var(--primary-red); background-color: #feefef; box-shadow: 0 0 5px rgba(217, 45, 45, 0.2); }
        .category-selector .btn-category h3, .option-item .info h3 { margin: 0; font-size: 16px; font-weight: 500; }
        .option-item .info p { margin: 5px 0 0 0; font-size: 14px; color: var(--text-light); }
        .option-item .info .option-price { font-size: 14px; font-weight: 500; color: #008000; margin-top: 4px; }
        .control input { display: none; }
        .control .radio-custom, .control .checkbox-custom { width: 22px; height: 22px; border: 2px solid var(--border-color); display: inline-block; position: relative; vertical-align: middle; flex-shrink: 0; }
        .control .radio-custom { border-radius: 50%; }
        .control .checkbox-custom { border-radius: 4px; }
        .control input:checked + span { border-color: var(--primary-red); }
        .control input[type="radio"]:checked + .radio-custom::after { content: ''; width: 12px; height: 12px; background-color: var(--primary-red); border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        .control input[type="checkbox"]:checked + .checkbox-custom { background-color: var(--primary-red); }
        .control input[type="checkbox"]:checked + .checkbox-custom::after { content: '✔'; color: white; font-size: 16px; font-weight: bold; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        .product-footer { position: fixed; bottom: 0; left: 0; width: 100%; background-color: var(--background-color); border-top: 1px solid var(--border-color); padding: 15px; display: flex; justify-content: space-between; align-items: center; box-sizing: border-box; }
        .product-footer .price-info .price { font-size: 18px; font-weight: 700; }
        .product-footer .action-button { background-color: var(--primary-red); color: white; border: none; padding: 15px 30px; border-radius: 5px; font-size: 16px; font-weight: 500; cursor: pointer; }
        .product-footer .action-button:disabled { background-color: #a0a0a0; cursor: not-allowed; }
    </style>
</head>
<body>
    <header class="product-header">
        <a href="index.php" id="back-link" class="back-link">&lt;</a>
        <h1><?php echo htmlspecialchars($productInfo['name']); ?></h1>
    </header>
    
    <form id="productForm" action="carrinho.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($productId); ?>">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($productInfo['name']); ?>">
        <input type="hidden" name="base_price" id="base_price" value="<?php echo str_replace(',', '.', $productInfo['price']); ?>">
        <input type="hidden" name="final_price" id="final_price_input" value="<?php echo str_replace(',', '.', $productInfo['price']); ?>">

        <main>
            <?php if ($isPizzaFlow): ?>
                <!-- ETAPA 1: BORDAS (continua a mesma) -->
                <div id="step-1" class="step active">
                    <?php $bordaOptions = $productCustomOptions[0]; ?>
                    <section class="options-section">
                        <div class="section-header"><h2><?php echo htmlspecialchars($bordaOptions['title']); ?></h2><div class="rules"><span class="tag">Obrigatório</span></div></div>
                        <div class="options-list" data-step="1" data-min="1" data-max="1" data-required="true">
                            <?php foreach ($bordaOptions['items'] as $item): ?>
                            <label class="option-item">
                                <div class="info"><h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <?php if (isset($item['price']) && $item['price'] > 0): ?><p class="option-price">+ R$ <?php echo number_format($item['price'], 2, ',', '.'); ?></p><?php endif; ?>
                                </div>
                                <div class="control"><input type="radio" name="options[<?php echo htmlspecialchars($bordaOptions['title']); ?>][]" value="<?php echo htmlspecialchars($item['name']) . (isset($item['price']) ? ' (+ R$ ' . number_format($item['price'], 2, ',', '.') . ')' : ''); ?>" data-price="<?php echo $item['price'] ?? 0; ?>"><span class="radio-custom"></span></div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>
                
                <!-- ETAPA 2: SABORES (agora inclui as categorias como filtros) -->
                <div id="step-2" class="step">
                    <section class="options-section">
                        <div class="sub-header">1. Escolha a Categoria</div>
                        <div class="category-selector">
                            <div class="btn-category" data-category="tradicionais"><h3>Sabores Tradicionais</h3></div>
                            <div class="btn-category" data-category="especiais"><h3>Sabores Especiais</h3></div>
                            <div class="btn-category" data-category="doces"><h3>Sabores Doces</h3></div>
                        </div>

                        <?php $saboresOptions = $productCustomOptions[1]; ?>
                        <div class="sub-header" style="margin-top:20px;">2. <?php echo htmlspecialchars($saboresOptions['title']); ?></div>
                        <div class="rules" style="margin-bottom:15px;"><span class="tag">Mín: <?php echo $saboresOptions['min']; ?> | Máx: <?php echo $saboresOptions['max']; ?></span><span class="tag">Obrigatório</span></div>
                        
                        <div class="options-list" data-step="2" data-min="<?php echo $saboresOptions['min']; ?>" data-max="<?php echo $saboresOptions['max']; ?>" data-required="true">
                            <?php
                            $all_flavors = ['tradicionais' => $saboresTradicionais, 'especiais' => $saboresEspeciais, 'doces' => $saboresDoces];
                            foreach ($all_flavors as $category => $flavors) {
                                foreach ($flavors as $item) {
                                    echo '<label class="option-item flavor-item" data-category="' . $category . '" style="display:none;">';
                                    echo '<div class="info"><h3>' . htmlspecialchars($item['name']) . '</h3>';
                                    if (!empty($item['description'])) echo '<p>' . htmlspecialchars($item['description']) . '</p>';
                                    if (isset($item['price']) && $item['price'] > 0) echo '<p class="option-price">+ R$ ' . number_format($item['price'], 2, ',', '.') . '</p>';
                                    echo '</div>';
                                    echo '<div class="control"><input type="' . $saboresOptions['type'] . '" name="options[' . htmlspecialchars($saboresOptions['title']) . '][]" value="' . htmlspecialchars($item['name']) . (isset($item['price']) ? ' (+ R$ ' . number_format($item['price'], 2, ',', '.') . ')' : '') . '" data-price="' . ($item['price'] ?? 0) . '"><span class="' . $saboresOptions['type'] . '-custom"></span></div>';
                                    echo '</label>';
                                }
                            }
                            ?>
                        </div>
                    </section>
                </div>

            <?php else: // Lógica para produtos normais (não-pizza) ?>
                <?php if (empty($productCustomOptions)): ?>
                    <section class="options-section"><p>Este produto não possui opções de personalização.</p></section>
                <?php else: ?>
                    <?php foreach ($productCustomOptions as $optionGroup): ?>
                    <section class="options-section">
                        <div class="section-header"><h2><?php echo htmlspecialchars($optionGroup['title']); ?></h2>
                            <div class="rules"><span class="tag">Mín: <?php echo $optionGroup['min']; ?> | Máx: <?php echo $optionGroup['max']; ?></span><?php if ($optionGroup['required']): ?><span class="tag">Obrigatório</span><?php endif; ?></div>
                        </div>
                        <div class="options-list" data-min="<?php echo $optionGroup['min']; ?>" data-max="<?php echo $optionGroup['max']; ?>" data-required="<?php echo $optionGroup['required'] ? 'true' : 'false'; ?>">
                            <?php foreach ($optionGroup['items'] as $item): ?>
                            <label class="option-item">
                                <div class="info"><h3><?php echo htmlspecialchars($item['name']); ?></h3><?php if (!empty($item['description'])): ?><p><?php echo htmlspecialchars($item['description']); ?></p><?php endif; ?>
                                <?php if (isset($item['price']) && $item['price'] > 0): ?><p class="option-price">+ R$ <?php echo number_format($item['price'], 2, ',', '.'); ?></p><?php endif; ?>
                                </div>
                                <div class="control"><input type="<?php echo $optionGroup['type']; ?>" name="options[<?php echo htmlspecialchars($optionGroup['title']); ?>][]" value="<?php echo htmlspecialchars($item['name']) . (isset($item['price']) ? ' (+ R$ ' . number_format($item['price'], 2, ',', '.') . ')' : ''); ?>" data-price="<?php echo $item['price'] ?? 0; ?>"><span class="<?php echo $optionGroup['type']; ?>-custom"></span></div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </main>

        <footer class="product-footer">
            <div class="price-info"><div class="price" id="totalPrice">R$ <?php echo htmlspecialchars($productInfo['price']); ?></div></div>
            <button type="button" id="action-button" class="action-button">ADICIONAR</button>
        </footer>
    </form>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('productForm');
        const actionButton = document.getElementById('action-button');
        const basePrice = parseFloat(document.getElementById('base_price').value);
        const totalPriceDisplay = document.getElementById('totalPrice');
        const finalPriceInput = document.getElementById('final_price_input');
        const backLink = document.getElementById('back-link');

        const isPizzaFlow = <?php echo $isPizzaFlow ? 'true' : 'false'; ?>;
        let currentStep = 1;

        function updatePrice() {
            let additionalPrice = 0;
            form.querySelectorAll('input[data-price]:checked').forEach(input => {
                additionalPrice += parseFloat(input.dataset.price);
            });
            const finalPrice = basePrice + additionalPrice;
            totalPriceDisplay.textContent = 'R$ ' + finalPrice.toFixed(2).replace('.', ',');
            finalPriceInput.value = finalPrice.toFixed(2);
        }

        function validateStep(stepNumber) {
            const stepDiv = document.querySelector(`.options-list[data-step="${stepNumber}"]`);
            if (!stepDiv) return true;
            const min = parseInt(stepDiv.dataset.min, 10);
            const checkedCount = stepDiv.querySelectorAll('input:checked').length;
            return checkedCount >= min;
        }

        function validateAllGroups() {
            let allValid = true;
            document.querySelectorAll('.options-list[data-required="true"]').forEach(group => {
                const min = parseInt(group.dataset.min, 10);
                if (group.querySelectorAll('input:checked').length < min) {
                    allValid = false;
                }
            });
            actionButton.disabled = !allValid;
        }

        function updatePizzaFlowUI() {
            document.querySelectorAll('.step').forEach((step, index) => {
                step.classList.toggle('active', (index + 1) === currentStep);
            });

            if (currentStep === 1) {
                actionButton.textContent = 'PRÓXIMO';
                actionButton.disabled = !validateStep(1);
                backLink.href = 'index.php';
            } else if (currentStep === 2) {
                actionButton.textContent = 'ADICIONAR';
                actionButton.disabled = !validateStep(2);
                backLink.href = '#'; // Previne navegação para que o JS controle o "voltar"
            }
        }
        
        if (isPizzaFlow) {
            actionButton.addEventListener('click', () => {
                if (currentStep === 1 && validateStep(1)) {
                    currentStep++;
                    updatePizzaFlowUI();
                    // Seleciona a primeira categoria por padrão
                    document.querySelector('.btn-category[data-category="tradicionais"]').click();
                } else if (currentStep === 2 && validateStep(2)) {
                    form.submit();
                }
            });

            backLink.addEventListener('click', (e) => {
                if (currentStep > 1) {
                    e.preventDefault();
                    currentStep--;
                    updatePizzaFlowUI();
                }
            });

            document.querySelectorAll('.category-selector .btn-category').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.category-selector .btn-category').forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');

                    const category = btn.dataset.category;
                    document.querySelectorAll('.flavor-item').forEach(item => item.style.display = 'none');
                    document.querySelectorAll(`.flavor-item[data-category="${category}"]`).forEach(item => item.style.display = 'flex');
                });
            });
            
            form.addEventListener('change', (event) => {
                updatePrice();
                if (currentStep === 1 || currentStep === 2) {
                    const group = event.target.closest('.options-list');
                    const max = parseInt(group.dataset.max, 10);
                    const checkedCount = group.querySelectorAll('input:checked').length;
                    
                    if (!isNaN(max) && max > 0 && checkedCount > max) {
                        event.target.checked = false;
                        alert(`Você pode selecionar no máximo ${max} opções.`);
                        updatePrice();
                    }
                    updatePizzaFlowUI();
                }
            });
            
            updatePizzaFlowUI();
        } else {
            // Lógica para produtos normais
            actionButton.textContent = 'ADICIONAR';
            actionButton.addEventListener('click', () => {
                if (!actionButton.disabled) form.submit();
            });

            form.addEventListener('change', (e) => {
                const input = e.target;
                if(input.type === 'checkbox'){
                    const group = input.closest('.options-list');
                    const max = parseInt(group.dataset.max, 10);
                    if (!isNaN(max) && max > 0) {
                        const checkedCount = group.querySelectorAll('input:checked').length;
                        if (checkedCount > max) {
                            input.checked = false;
                            alert(`Você pode selecionar no máximo ${max} opções para este grupo.`);
                        }
                    }
                }
                updatePrice();
                validateAllGroups();
            });
            updatePrice();
            validateAllGroups();
        }
    });
    </script>
</body>
</html>
