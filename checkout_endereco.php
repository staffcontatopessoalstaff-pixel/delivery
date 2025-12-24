<?php
// /checkout_endereco.php
session_start();

if (empty($_SESSION['carrinho'])) {
    header('Location: index.php');
    exit;
}

// Se o usuário não veio da etapa anterior, redireciona
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && empty($_SESSION['checkout_data'])) {
    header('Location: checkout_entrega.php');
    exit;
}

// Salva os dados da etapa anterior na sessão (se vierem de um POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delivery_type'])) {
    $_SESSION['checkout_data'] = [
        'delivery_type' => $_POST['delivery_type'],
        'delivery_fee' => floatval($_POST['delivery_fee'])
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endereço e Contato</title>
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
    <!-- REMOVIDO: Link para o CSS do Leaflet (Mapa) -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        :root { --primary-red: #d92d2d; --text-dark: #333; --border-color: #e0e0e0; --page-background: #f5f5f5; }
        body { font-family: 'Roboto', sans-serif; margin: 0; background-color: var(--page-background); padding-bottom: 80px; /* Espaço para o footer */ }
        .header { background-color: var(--primary-red); color: white; padding: 15px; display: flex; align-items: center; position: sticky; top: 0; z-index: 1000; }
        .header a { color: white; text-decoration: none; font-size: 20px; margin-right: 15px; }
        .header h1 { margin: 0; font-size: 18px; font-weight: 500; }
        .form-container { padding: 20px 15px; background: #fff; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        .section-title { font-size: 18px; font-weight: 700; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); }
        .footer { position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; padding: 15px; border-top: 1px solid var(--border-color); box-sizing: border-box; box-shadow: 0 -2px 5px rgba(0,0,0,0.05); }
        .btn-confirm { display: block; width: 100%; background-color: #555; color: white; padding: 15px; border: none; border-radius: 5px; font-size: 16px; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <header class="header">
        <a href="checkout_entrega.php">&lt;</a>
        <h1>Endereço e Contato</h1>
    </header>

    <div class="form-container">
        <form id="addressForm" action="checkout_pagamento.php" method="POST">
            
            <h2 class="section-title">Seus Dados</h2>
            <div class="form-group">
                <label for="name">Nome Completo</label>
                <input type="text" id="name" name="name" required placeholder="Seu nome completo">
            </div>
            <div class="form-group">
                <label for="phone">Telefone / WhatsApp</label>
                <input type="tel" id="phone" name="phone" required placeholder="(99) 99999-9999">
            </div>
             <div class="form-group">
                <label for="cpf">CPF (Obrigatório para o PIX)</label>
                <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00">
            </div>
            <div class="form-group">
                <label for="email">Email (Opcional)</label>
                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com">
            </div>

            <h2 class="section-title" style="margin-top: 30px;">Endereço de Entrega</h2>
            
            <!-- REMOVIDO: A div com id="map" foi retirada daqui -->
            
            <div>
                <div class="form-group">
                    <label for="cep">CEP</label>
                    <input type="tel" id="cep" name="cep" placeholder="00000-000" required>
                </div>
                <div class="form-group">
                    <label for="address">Endereço</label>
                    <input type="text" id="address" name="address_street" placeholder="Rua, Avenida..." required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="number">Número</label>
                        <input type="text" id="number" name="address_number" required>
                    </div>
                    <div class="form-group">
                        <label for="complement">Complemento</label>
                        <input type="text" id="complement" name="complement" placeholder="Apto, Bloco...">
                    </div>
                </div>
                 <div class="form-group">
                    <label for="neighborhood">Bairro</label>
                    <input type="text" id="neighborhood" name="neighborhood" required>
                </div>
                <div class="form-group">
                    <label for="reference">Ponto de Referência (obrigatório)</label>
                    <input type="text" id="reference" name="reference" required>
                </div>
                <!-- Campos escondidos para cidade e estado -->
                <input type="hidden" id="city" name="city">
                <input type="hidden" id="state" name="state">
            </div>
        </form>
    </div>

    <footer class="footer">
        <button type="submit" form="addressForm" class="btn-confirm">✓ CONFIRMAR DADOS</button>
    </footer>

    <!-- REMOVIDO: JS do Leaflet (Mapa) e toda a lógica de geolocalização -->
    <script>
        // API ViaCEP
        const cepInput = document.getElementById('cep');
        cepInput.addEventListener('blur', () => {
            const cep = cepInput.value.replace(/\D/g, ''); // Remove caracteres não numéricos
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('address').value = data.logradouro;
                            document.getElementById('neighborhood').value = data.bairro;
                            document.getElementById('city').value = data.localidade;
                            document.getElementById('state').value = data.uf;
                            document.getElementById('number').focus(); // Foca no campo número
                        } else {
                            alert('CEP não encontrado.');
                        }
                    })
                    .catch(error => console.error('Erro ao buscar CEP:', error));
            }
        });

        // Máscaras para os campos
        function applyMask(input, maskFunction) {
            input.addEventListener('input', (e) => {
                e.target.value = maskFunction(e.target.value);
            });
        }
        const phoneMask = (value) => {
            if (!value) return ""; value = value.replace(/\D/g, ''); value = value.replace(/(\d{2})(\d)/, "($1) $2"); value = value.replace(/(\d{5})(\d)/, "$1-$2"); return value.slice(0, 15);
        };
        const cpfMask = (value) => {
            if (!value) return ""; value = value.replace(/\D/g, ''); value = value.replace(/(\d{3})(\d)/, "$1.$2"); value = value.replace(/(\d{3})(\d)/, "$1.$2"); value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2"); return value.slice(0, 14);
        };
        applyMask(document.getElementById('phone'), phoneMask);
        applyMask(document.getElementById('cpf'), cpfMask);
    </script>
</body>
</html>
