<?php
header("Access-Control-Allow-Origin: https://coberlog.com.br");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit();
}

header('Content-Type: application/json; charset=utf-8');

$config = require __DIR__ . '/../configs/config.php';

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
  echo json_encode(['success' => false, 'message' => 'Nenhum dado recebido.']);
  exit;
}

function sanitizeInput($value) {
  return htmlspecialchars(trim($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name    = sanitizeInput($input['name'] ?? '');
$email   = sanitizeInput($input['email'] ?? '');
$phone   = sanitizeInput($input['phone'] ?? '');
$message = nl2br(sanitizeInput($input['message'] ?? ''));

$mail = new PHPMailer(true);

try {
  $mail->isSMTP();
  $mail->Host       = $config['smtp_host'];
  $mail->SMTPAuth   = true;
  $mail->Username   = $config['smtp_user'];
  $mail->Password   = $config['smtp_pass'];
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = $config['smtp_port'];

  $mail->CharSet = 'UTF-8';
  $mail->Encoding = 'base64';

  $mail->setFrom($config['from_email'], $config['from_name']);
  $mail->addAddress('comercial@coberlog.com.br');

  $mail->isHTML(true);
  $mail->Subject = "📬 Novo contato recebido - CoberLog";

  $mail->Body = "
  <html lang='pt-BR'>
  <body style='
    font-family: \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif;
    background-color: #1B1C1E;
    color: #E0E0E0;
    margin: 0;
    padding: 40px 0;
  '>
    <table align='center' cellpadding='0' cellspacing='0' style='
      width: 100%;
      max-width: 600px;
      background-color: #23292E;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
    '>
      <tr>
        <td style='
          background: linear-gradient(90deg, #EE7927, #D65F10);
          padding: 22px 30px;
          color: #fff;
          font-size: 22px;
          font-weight: 600;
          text-align: center;
          letter-spacing: 0.5px;
        '>
          🧡 Novo contato do site CoberLog
        </td>
      </tr>
      <tr>
        <td style='padding: 30px;'>
          <p style='font-size: 17px; color: #fff; margin-bottom: 20px;'>Olá, equipe CoberLog! Vocês receberam uma nova mensagem através do site:</p>
          
          <table cellpadding='8' cellspacing='0' width='100%' style='
            background-color: #2E353A;
            border-radius: 8px;
            margin-bottom: 25px;
          '>
            <tr>
              <td style='color: #EE7927; font-weight: bold; width: 110px;'>Nome:</td>
              <td style='color: #EAEAEA;'>{$name}</td>
            </tr>
            <tr>
              <td style='color: #EE7927; font-weight: bold;'>E-mail:</td>
              <td style='color: #EAEAEA;'>{$email}</td>
            </tr>
            <tr>
              <td style='color: #EE7927; font-weight: bold;'>Telefone:</td>
              <td style='color: #EAEAEA;'>{$phone}</td>
            </tr>
          </table>

          <p style='color: #fff; font-size: 16px; font-weight: bold;'>Mensagem:</p>
          <div style='
            background-color: #1B1C1E;
            border-left: 4px solid #EE7927;
            padding: 15px 20px;
            border-radius: 6px;
            font-size: 15px;
            color: #E0E0E0;
            line-height: 1.6;
          '>{$message}</div>
        </td>
      </tr>
      <tr>
        <td style='
          background-color: #EE7927;
          color: #fff;
          text-align: center;
          font-size: 13px;
          padding: 15px 10px;
        '>
          Este e-mail foi gerado automaticamente pelo formulário de contato do site <strong>CoberLog</strong>.<br>
          Por favor, não responda diretamente a esta mensagem.
        </td>
      </tr>
    </table>
  </body>
  </html>
  ";

  $mail->AltBody = "Novo contato recebido pelo site CoberLog:\n\nNome: {$name}\nE-mail: {$email}\nTelefone: {$phone}\n\nMensagem:\n{$input['message']}";

  $mail->send();
  echo json_encode(['success' => true, 'message' => 'E-mail enviado com sucesso.']);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => 'Erro ao enviar e-mail: ' . $mail->ErrorInfo]);
}