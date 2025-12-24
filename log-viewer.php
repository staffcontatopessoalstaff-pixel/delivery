<?php
$logs = [
    'PIX Creation' => 'api_pizzaria/create-pix.log',
    'Webhook Events' => 'api_pizzaria/webhook.log',
    'Utmify Integration' => 'api_pizzaria/utmify.log',
    'Facebook Integration' => 'api_pizzaria/facebook.log'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visualizador de Logs</title>
    <style>
        body { font-family: monospace; background: #282c34; color: #abb2bf; margin: 0; padding: 20px; }
        h1 { color: #61afef; border-bottom: 1px solid #3e4451; padding-bottom: 10px;}
        h2 { color: #98c379; margin-top: 40px; }
        pre { background: #21252b; padding: 15px; border-radius: 5px; white-space: pre-wrap; word-wrap: break-word; font-size: 14px; max-height: 500px; overflow-y: auto; }
        .error { color: #e06c75; }
        .success { color: #98c379; }
    </style>
</head>
<body>
    <h1>Visualizador de Logs da Pizzaria</h1>
    <?php foreach ($logs as $title => $file): ?>
        <h2><?php echo $title; ?> (<code><?php echo $file; ?></code>)</h2>
        <pre><?php
            if (file_exists($file)) {
                $content = htmlspecialchars(file_get_contents($file));
                $content = str_replace(['ERRO', 'FAILURE'], '<span class="error">$0</span>', $content);
                $content = str_replace(['SUCESSO', 'SUCCESS'], '<span class="success">$0</span>', $content);
                echo $content;
            } else {
                echo "Arquivo de log não encontrado.";
            }
        ?></pre>
    <?php endforeach; ?>
</body>
</html>
