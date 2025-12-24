<?php
session_start();

// Se o carrinho estiver vazio, redireciona para a página inicial
if (empty($_SESSION['carrinho'])) {
    header('Location: index.php');
    exit;
}

// Calcula o total do carrinho novamente para exibição
$total = 5.00;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Pedido</title>
    <style>
        /* Estilos básicos para consistência com o resto do site */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        :root { --primary-red: #d92d2d; --text-dark: #333333; --text-light: #6f6f6f; --border-color: #e0e0e0; --background-color: #ffffff; --page-background: #f5f5f5; }
        body { font-family: 'Roboto', sans-serif; margin: 0; background-color: var(--page-background); color: var(--text-dark); }
        .header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; position: sticky; top: 0; z-index: 100; }
        .header .back-link { color: white; text-decoration: none; font-size: 24px; margin-right: 15px; }
        .header h1 { margin: 0; font-size: 18px; font-weight: 500; }
        .container { padding: 20px 15px; }
        .summary, .form-section { background-color: var(--background-color); border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        h2 { font-size: 20px; margin-top: 0; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; margin-bottom: 15px; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .summary-total { font-weight: 700; font-size: 18px; text-align: right; margin-top: 15px; border-top: 1px solid var(--border-color); paddingTop: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 5px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        .btn-submit { display: block; width: 100%; background-color: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; font-size: 18px; font-weight: 500; cursor: pointer; text-align: center; text-decoration: none; }
    </style>
</head>
<body>
    <header class="header">
        <a href="carrinho.php" class="back-link">&lt;</a>
        <h1>Dados para Entrega e Contato</h1>
    </header>

    <div class="container">
        <!-- Resumo do Pedido -->
        <div class="summary">
            <h2>Resumo do Pedido</h2>
            <?php foreach ($_SESSION['carrinho'] as $item): ?>
                <div class="summary-item">
                    <span>(<?php echo $item['quantity']; ?>x) <?php echo htmlspecialchars($item['name']); ?></span>
                    <span>R$ <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>TOTAL:</span>
                <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
            </div>
        </div>

        <!-- Formulário de Dados -->
        <div class="form-section">
            <h2>Suas Informações</h2>
            <form action="pagamento.php" method="POST">
                <div class="form-group">
                    <label for="name">Nome Completo</label>
                    <input type="text" id="name" name="name" required placeholder="Seu nome completo">
                </div>
                 
                <div class="form-group">
                    <label for="phone">Telefone / WhatsApp (Obrigatório)</label>
                    <input type="tel" id="phone" name="phone" required placeholder="(99) 99999-9999">
                </div>

                <!-- CORREÇÃO: Adicionado campo CPF, obrigatório para a API de pagamento -->
                <div class="form-group">
                    <label for="cpf">CPF (Obrigatório para o PIX)</label>
                    <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00">
                </div>

                <div class="form-group">
                    <label for="address_street">Endereço (Rua e Bairro)</label>
                    <input type="text" id="address_street" name="address_street" required placeholder="Ex: Rua das Flores, Bairro Centro">
                </div>
                <div class="form-group">
                    <label for="address_number">Número da Casa</label>
                    <input type="text" id="address_number" name="address_number" required placeholder="Ex: 123">
                </div>
                 <div class="form-group">
                    <label for="cep">CEP (Opcional)</label>
                    <input type="text" id="cep" name="cep" placeholder="00000-000">
                </div>
                <button type="submit" class="btn-submit">Ir para Pagamento</button>
            </form>
        </div>
    </div>

    <script>
    // MELHORIA: Máscaras simples para melhorar a experiência do usuário
    function applyMask(input, maskFunction) {
        input.addEventListener('input', (e) => {
            e.target.value = maskFunction(e.target.value);
        });
    }

    const phoneMask = (value) => {
        if (!value) return "";
        value = value.replace(/\D/g, '');
        value = value.replace(/(\d{2})(\d)/, "($1) $2");
        value = value.replace(/(\d{5})(\d)/, "$1-$2");
        return value.slice(0, 15); // Limita ao formato (99) 99999-9999
    };

    const cpfMask = (value) => {
        if (!value) return "";
        value = value.replace(/\D/g, '');
        value = value.replace(/(\d{3})(\d)/, "$1.$2");
        value = value.replace(/(\d{3})(\d)/, "$1.$2");
        value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
        return value.slice(0, 14); // Limita ao formato 000.000.000-00
    };

    applyMask(document.getElementById('phone'), phoneMask);
    applyMask(document.getElementById('cpf'), cpfMask);
    </script>
</body>
</html>
