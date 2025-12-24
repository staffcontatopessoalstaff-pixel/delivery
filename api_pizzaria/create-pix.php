<?php
// api_pizzaria/create-pix.php
header('Content-Type: application/json');
require_once('../config.php');

// Função de Log
function logData($data, $type = 'INFO') {
    $logFile = 'create-pix.log';
    $timestamp = date('Y-m-d H:i:s');
    $entry = "[$timestamp] [$type] " . print_r($data, true) . "\n";
    file_put_contents($logFile, $entry, FILE_APPEND);
}

// Recebe o Payload do JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

logData($data, 'INCOMING_REQUEST');

// Dados para a Utmify
$payload = [
    'paymentMethod' => 'pix',
    'amount' => $data['value'], // Valor em centavos
    'customer' => [
        'name' => $data['payerName'],
        'email' => $data['payerEmail'],
        'cpf' => $data['payerDocument'],
        'phone' => $data['payerPhone']
    ],
    'external_id' => $data['orderId'],
    'postbackUrl' => 'https://seusite.com/api_pizzaria/webhook.php' // Ajuste para seu domínio real
];

$ch = curl_init(UTMIFY_API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . UTMIFY_API_TOKEN
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    logData($error, 'CURL_ERROR');
    echo json_encode(['error' => 'Erro interno na comunicação com gateway.']);
    exit;
}

$responseData = json_decode($response, true);
logData($responseData, 'GATEWAY_RESPONSE');

// Ajuste conforme o retorno real da Utmify (exemplo genérico)
if ($httpCode === 200 || $httpCode === 201) {
    // Supondo que a Utmify retorne o QRCode em 'payment' -> 'pix' -> 'qrcode'
    // Se a estrutura for diferente, ajuste aqui olhando o create-pix.log
    $qrCode = $responseData['qrCode'] ?? $responseData['payment']['pix']['qrcode'] ?? '000201...'; 
    $transactionId = $responseData['id'] ?? $responseData['transactionId'] ?? 'unknown';

    echo json_encode([
        'qrCode' => $qrCode,
        'transactionId' => $transactionId
    ]);
} else {
    echo json_encode(['error' => 'Falha ao criar pagamento na Utmify', 'details' => $responseData]);
}
?>
