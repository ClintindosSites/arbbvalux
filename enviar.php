<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require __DIR__ . '/PHPMailer/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require dirname(__DIR__) . '/config.php';

// ====== RECEBER DADOS ======
$nome     = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$cidade   = trim($_POST['cidade'] ?? '');
$tipo     = trim($_POST['tipo_credito'] ?? '');
$valor    = trim($_POST['valor'] ?? '');
$prazo    = trim($_POST['prazo'] ?? '');
$lang     = $_POST['lang'] ?? 'pt';

// ====== ANTI-SPAM ======
if(!empty($_POST['website'])) {
    exit;
}

// ====== VALIDAÇÃO ======
if(empty($nome) || empty($telefone)) {
    header("Location: /");
    exit;
}

// ====== SANITIZAÇÃO ======
$nomeSafe     = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
$telefoneSafe = htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8');
$emailSafe    = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$cidadeSafe   = htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8');
$tipoSafe     = htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8');
$valorSafe    = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
$prazoSafe    = htmlspecialchars($prazo, ENT_QUOTES, 'UTF-8');

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = SMTP_PORT;

    $mail->Timeout = 30;
    $mail->CharSet = 'UTF-8';

    // HEADERS
    $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());
    $mail->addCustomHeader('Precedence', 'bulk');
    $mail->addCustomHeader('X-Priority', '3');
    $mail->addCustomHeader('Importance', 'Normal');

    $mail->setFrom(SMTP_USER, 'ARBBVA Lux - Simulação');
    $mail->addAddress('info@arbbvalux.com');

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addReplyTo($email, $nome);
    }

    $mail->Subject = 'Novo contato recebido - ARBBVA Lux';

    $mail->isHTML(true);
    $mail->Body = "
        <h2>Nova solicitação enviada pelo site</h2>
        <p><strong>Nome:</strong> {$nomeSafe}</p>
        <p><strong>Telefone:</strong> {$telefoneSafe}</p>
        <p><strong>Email:</strong> {$emailSafe}</p>
        <p><strong>Cidade:</strong> {$cidadeSafe}</p>
        <hr>
        <p><strong>Tipo de Crédito:</strong> {$tipoSafe}</p>
        <p><strong>Valor Desejado:</strong> € {$valorSafe}</p>
        <p><strong>Prazo:</strong> {$prazoSafe} meses</p>
    ";

    $mail->AltBody =
        "Nome: {$nome}\nTelefone: {$telefone}\nEmail: {$email}\nCidade: {$cidade}\nTipo: {$tipo}\nValor: {$valor}\nPrazo: {$prazo} meses";

    $mail->send();

    // ====== REDIRECIONAMENTO ======
    switch ($lang) {
        case 'en':
            header("Location: /en/thankyou.html");
            break;
        case 'es':
            header("Location: /es/gracias.html");
            break;
        case 'fr':
            header("Location: /fr/merci.html");
            break;
        default:
            header("Location: /obrigado.html");
            break;
    }
    exit;

} catch (Exception $e) {
    echo "Erro ao enviar: " . $mail->ErrorInfo;
}