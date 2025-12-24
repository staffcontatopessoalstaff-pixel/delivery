<?php
// api_pizzaria/webhook.php
header('Content-Type: application/json');

function logWebhook($data) {
    $logFile = 'webhook.log';
    $timestamp = date('Y-m-d H:i:s');
    $entry = "[$timestamp] " . print_r($data, true) . "\n";
    file_put_contents($logFile, $entry, FILE_APPEND);
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if ($data) {
    logWebhook($data);
    // Aqui você processaria o status do pagamento (ex: 'paid')
    // Atualizaria o status do pedido no banco de dados se houvesse um.
    http_response_code(200);
    echo json_encode(['status' => 'received']);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No data']);
}
?>
