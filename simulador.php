<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

// ====== PHPMailer ======
require __DIR__ . '/PHPMailer/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ====== CONFIG SMTP ======
require dirname(__DIR__) . '/config.php';

// ====== DADOS ======
$nome     = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$tipo     = trim($_POST['tipo_credito'] ?? '');
$valor    = trim($_POST['valor'] ?? '');
$prazo    = trim($_POST['prazo'] ?? '');
$lang     = $_POST['lang'] ?? 'pt';

// ====== ANTI SPAM ======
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
$tipoSafe     = htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8');
$valorSafe    = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
$prazoSafe    = htmlspecialchars($prazo, ENT_QUOTES, 'UTF-8');

// ====== CALCULAR PARCELA ======
$taxa = 0.013;
$total = $valor * (1 + $taxa);
$parcela = $total / $prazo;

$mail = new PHPMailer(true);

try {
    // SMTP
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = SMTP_PORT;

    $mail->CharSet = 'UTF-8';

    $mail->setFrom(SMTP_USER, 'ARBBVA Lux - Simulação');
    $mail->addAddress('info@arbbvalux.com');

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addReplyTo($email, $nome);
    }

    $mail->Subject = 'Nova simulação de crédito - Site';

    $mail->isHTML(true);
    $mail->Body = "
        <h2>Nova simulação enviada pelo site</h2>

        <h3>Dados do cliente</h3>
        <p><strong>Nome:</strong> {$nomeSafe}</p>
        <p><strong>Telefone:</strong> {$telefoneSafe}</p>
        <p><strong>Email:</strong> {$emailSafe}</p>

        <hr>

        <h3>Dados da simulação</h3>
        <p><strong>Tipo de crédito:</strong> {$tipoSafe}</p>
        <p><strong>Valor solicitado:</strong> € {$valorSafe}</p>
        <p><strong>Prazo:</strong> {$prazoSafe} meses</p>
        <p><strong>Total a pagar:</strong> € " . number_format($total, 2, ',', '.') . "</p>
        <p><strong>Parcela mensal:</strong> € " . number_format($parcela, 2, ',', '.') . "</p>

        <hr>
        <p style='font-size:12px;color:#777'>
        Simulação enviada pelo simulador do site.
        </p>
    ";

    $mail->AltBody =
        "Nova simulação\n\nNome: {$nome}\nTelefone: {$telefone}\nEmail: {$email}\nTipo: {$tipo}\nValor: {$valor}\nPrazo: {$prazo} meses";

    $mail->send();

    // ====== REDIRECIONAMENTO POR IDIOMA ======
    switch ($lang) {
        case 'en':
            header("Location: /en/thank-you.html");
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