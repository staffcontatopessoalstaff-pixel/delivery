<?php
// /finalizar_pedido.php
session_start();

if (empty($_SESSION['carrinho']) || !isset($_GET['method'])) {
    header('Location: index.php');
    exit;
}

$payment_method = $_GET['method'];
$_SESSION['checkout_data']['payment_method'] = $payment_method;

// --- MONTAGEM DA MENSAGEM DO WHATSAPP (com os dados do cliente) ---
$customer_info = $_SESSION['customer_info'] ?? [];
$checkout_data = $_SESSION['checkout_data'] ?? [];
$cart_items = $_SESSION['carrinho'] ?? [];

$message = "*-- NOVO PEDIDO PIZZARIA VIP --*\n\n";

// Dados do Cliente
if (!empty($customer_info)) {
    $message .= "*DADOS DO CLIENTE:*\n";
    $message .= "Nome: {$customer_info['name']}\n";
    $message .= "Telefone: {$customer_info['phone']}\n\n";
}

// Itens do Pedido
$message .= "*ITENS DO PEDIDO:*\n";
$subtotal = 0;
foreach ($cart_items as $item) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    $message .= "{$item['quantity']}x {$item['name']} - R$ " . number_format($item_total, 2, ',', '.') . "\n";
    if (!empty($item['options'])) {
        foreach ($item['options'] as $group => $choices) {
            $message .= "  - {$group}: " . implode(', ', $choices) . "\n";
        }
    }
}
$message .= "\n";

// Resumo Financeiro
$delivery_fee = $checkout_data['delivery_fee'] ?? 0;
$total = $subtotal + $delivery_fee;
$message .= "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . "\n";
$message .= "Taxa de Entrega: R$ " . number_format($delivery_fee, 2, ',', '.') . "\n";
$message .= "*Total: R$ " . number_format($total, 2, ',', '.') . "*\n\n";

// Tipo de Entrega
$delivery_type_map = ['entrega' => 'Entrega', 'levantamento' => 'Levantamento no Balcão', 'carro' => 'Retirada no Carro'];
$message .= "*TIPO DE ENTREGA:*\n" . ($delivery_type_map[$checkout_data['delivery_type']] ?? 'Não especificado') . "\n\n";

// Endereço de Entrega (se houver)
if ($checkout_data['delivery_type'] === 'entrega' && !empty($checkout_data['address'])) {
    $address = $checkout_data['address'];
    $message .= "*ENDEREÇO DE ENTREGA:*\n";
    $message .= "{$address['street']}, Nº {$address['number']}\n";
    if (!empty($address['complement'])) $message .= "Complemento: {$address['complement']}\n";
    $message .= "Bairro: {$address['neighborhood']}\n";
    $message .= "Ponto de Referência: {$address['reference']}\n\n";
}

// Forma de Pagamento
$payment_method_map = ['pix' => 'PIX (Pagamento Online)', 'delivery' => 'Pagar na Entrega'];
$message .= "*FORMA DE PAGAMENTO:*\n" . ($payment_method_map[$payment_method] ?? 'Não especificado') . "\n";

$_SESSION['whatsapp_message'] = $message;

// --- FIM DA MONTAGEM DA MENSAGEM ---


// Redireciona com base na escolha
if ($payment_method === 'pix') {
    // Agora que já temos os dados do cliente, podemos enviar para 'pagamento.php' via POST "fake"
    // para manter a estrutura original de pagamento.php que espera um POST.
    echo '<!DOCTYPE html><html><head><title>Processando...</title></head><body onload="document.forms[0].submit()">';
    echo '<form action="pagamento.php" method="POST">';
    echo '<input type="hidden" name="name" value="' . htmlspecialchars($customer_info['name']) . '">';
    echo '<input type="hidden" name="cpf" value="' . htmlspecialchars($customer_info['cpf']) . '">';
    echo '<input type="hidden" name="phone" value="' . htmlspecialchars($customer_info['phone']) . '">';
    echo '</form></body></html>';
    exit;

} elseif ($payment_method === 'delivery') {
    header('Location: pedido_confirmado.php');
    exit;
} else {
    // Opção inválida
    header('Location: index.php');
    exit;
}
