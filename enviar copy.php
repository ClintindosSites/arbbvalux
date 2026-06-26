<?php
ini_set('display_errors', 0); // Em produção deixe 0
error_reporting(E_ALL);

// ====== CARREGAR PHPMailer ======
require __DIR__ . '/PHPMailer/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ====== CONFIG FORA DA PUBLIC_HTML ======
require dirname(__DIR__) . '/config.php';

// ====== RECEBER DADOS ======
$nome     = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$cidade   = trim($_POST['cidade'] ?? '');
$tipo     = trim($_POST['tipo_credito'] ?? '');
$valor    = trim($_POST['valor'] ?? '');
$prazo    = trim($_POST['prazo'] ?? '');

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

    // ====== SMTP HOSTINGER ======
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = SMTP_PORT;

    $mail->Timeout = 30;
    $mail->CharSet = 'UTF-8';

    // ====== CABEÇALHOS PROFISSIONAIS ======
    $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());
    $mail->addCustomHeader('Precedence', 'bulk');
    $mail->addCustomHeader('List-Unsubscribe', '<mailto:' . SMTP_USER . '>');

    // ====== REMETENTE FIXO DO DOMÍNIO ======
    $mail->setFrom(SMTP_USER, 'ARBBVA Lux - Simulação');
    $mail->addAddress('info@arbbvalux.com');

    // ====== REPLY-TO (RESPONDER PARA CLIENTE) ======
    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addReplyTo($email, $nome);
    }

    // ====== ASSUNTO NEUTRO (ANTI-SPAM) ======
    $mail->Subject = 'Nova solicitação recebida pelo site';

    // ====== CORPO HTML ======
    $mail->isHTML(true);
    $mail->Body = "
        <h2>Nova solicitação enviada pelo site</h2>
        <p><strong>Nome:</strong> {$nomeSafe}</p>
        <p><strong>Telefone:</strong> {$telefoneSafe}</p>
        <p><strong>Email:</strong> {$emailSafe}</p>
        <p><strong>Cidade:</strong> {$cidadeSafe}</p>
        <hr>
        <p><strong>Tipo de Crédito:</strong> {$tipoSafe}</p>
        <p><strong>Valor Desejado:</strong> R$ {$valorSafe}</p>
        <p><strong>Prazo:</strong> {$prazoSafe} meses</p>
        <hr>
        <p style='font-size:12px;color:#777'>
            Este email foi enviado automaticamente através do formulário do site.
        </p>
    ";

    // ====== VERSÃO TEXTO (IMPORTANTE ANTI-SPAM) ======
    $mail->AltBody = 
        "Nova solicitação enviada pelo site\n\n" .
        "Nome: {$nome}\n" .
        "Telefone: {$telefone}\n" .
        "Email: {$email}\n" .
        "Cidade: {$cidade}\n\n" .
        "Tipo de Crédito: {$tipo}\n" .
        "Valor Desejado: R$ {$valor}\n" .
        "Prazo: {$prazo} meses\n\n" .
        "Email automático do site.";

    $mail->send();

    header("Location: obrigado.html");
    exit;

} catch (Exception $e) {
    echo "Erro ao enviar: " . $mail->ErrorInfo;
}