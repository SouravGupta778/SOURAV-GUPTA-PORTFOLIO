<?php
/**
 * send_mail.php — Contact form mailer using PHPMailer
 * 
 * SETUP INSTRUCTIONS:
 * 1. Install PHPMailer via Composer: composer require phpmailer/phpmailer
 * 2. Or download PHPMailer manually and place in /vendor/phpmailer/phpmailer/src/
 * 3. Fill in your SMTP credentials below
 * 4. Upload this file alongside your HTML files on your PHP-capable host
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ─── Load PHPMailer ─────────────────────────────────────────────────────────
// Option A: Composer autoload (recommended)
require 'vendor/autoload.php';

// Option B: Manual include (if not using Composer)
// require 'vendor/phpmailer/phpmailer/src/Exception.php';
// require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
// require 'vendor/phpmailer/phpmailer/src/SMTP.php';

// ─── Configuration ───────────────────────────────────────────────────────────
define('SMTP_HOST',     'smtp.gmail.com');           // Your SMTP server
define('SMTP_USER',     'souravrrr75@gmail.com');    // Your Gmail address
define('SMTP_PASS',     'Sourav@1234');   // Gmail App Password (NOT your regular password)
define('SMTP_PORT',     587);                        // 587 for TLS, 465 for SSL
define('OWNER_EMAIL',   'souravrrr75@gmail.com');    // Where YOU receive emails
define('OWNER_NAME',    'Sourav Gupta');
define('SITE_NAME',     'Sourav Gupta Portfolio');

// ─── Security ────────────────────────────────────────────────────────────────
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Rate limiting (basic session-based)
session_start();
$now = time();
if (!isset($_SESSION['last_mail'])) $_SESSION['last_mail'] = 0;
if ($now - $_SESSION['last_mail'] < 60) {
    echo json_encode(['success' => false, 'message' => 'Please wait a minute before sending another message.']);
    exit;
}

// ─── Sanitize Input ──────────────────────────────────────────────────────────
function clean($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

$first_name = clean($_POST['first_name'] ?? '');
$last_name  = clean($_POST['last_name']  ?? '');
$email      = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$subject    = clean($_POST['subject']    ?? 'General Inquiry');
$message    = clean($_POST['message']   ?? '');

// Validate
if (empty($first_name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

if (strlen($message) > 2000) {
    echo json_encode(['success' => false, 'message' => 'Message is too long (max 2000 characters).']);
    exit;
}

$sender_name = $first_name . ($last_name ? ' ' . $last_name : '');

// ─── Helper: send email ──────────────────────────────────────────────────────
function sendEmail($to_email, $to_name, $from_email, $from_name, $subject, $html_body, $plain_body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USER, SITE_NAME);
        $mail->addAddress($to_email, $to_name);
        $mail->addReplyTo($from_email, $from_name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html_body;
        $mail->AltBody = $plain_body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('PHPMailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

// ─── Email 1: Notify Owner (YOU) ─────────────────────────────────────────────
$owner_subject = "📬 New Contact from {$sender_name} — {$subject}";

$owner_html = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#0a0a0f;font-family:Poppins,Arial,sans-serif;'>
<div style='max-width:600px;margin:40px auto;background:#121218;border-radius:16px;overflow:hidden;border:1px solid rgba(168,85,247,0.2);'>
  <div style='background:linear-gradient(135deg,#7C3AED,#A855F7);padding:32px 40px;text-align:center;'>
    <h1 style='color:#fff;font-size:1.5rem;font-weight:900;margin:0;letter-spacing:-0.5px;'>📬 New Portfolio Message</h1>
    <p style='color:rgba(255,255,255,0.8);margin:8px 0 0;font-size:0.9rem;'>{$subject}</p>
  </div>
  <div style='padding:40px;'>
    <table style='width:100%;border-collapse:collapse;'>
      <tr>
        <td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
          <span style='color:#9CA3AF;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;'>From</span><br>
          <span style='color:#fff;font-weight:600;font-size:0.95rem;'>{$sender_name}</span>
        </td>
      </tr>
      <tr>
        <td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
          <span style='color:#9CA3AF;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;'>Email</span><br>
          <a href='mailto:{$email}' style='color:#D8B4FE;font-size:0.95rem;text-decoration:none;'>{$email}</a>
        </td>
      </tr>
      <tr>
        <td style='padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.06);'>
          <span style='color:#9CA3AF;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;'>Subject</span><br>
          <span style='color:#fff;font-size:0.95rem;'>{$subject}</span>
        </td>
      </tr>
    </table>
    <div style='margin-top:24px;'>
      <span style='color:#9CA3AF;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;'>Message</span>
      <div style='margin-top:12px;background:rgba(168,85,247,0.05);border:1px solid rgba(168,85,247,0.15);border-radius:12px;padding:20px;color:#E5E7EB;font-size:0.92rem;line-height:1.75;white-space:pre-wrap;'>{$message}</div>
    </div>
    <div style='margin-top:28px;text-align:center;'>
      <a href='mailto:{$email}' style='display:inline-block;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;padding:12px 32px;border-radius:100px;text-decoration:none;font-weight:600;font-size:0.9rem;'>Reply to {$first_name}</a>
    </div>
  </div>
  <div style='padding:20px 40px;border-top:1px solid rgba(255,255,255,0.06);text-align:center;color:#6B7280;font-size:0.78rem;'>
    Sent via your portfolio at souravgupta.dev
  </div>
</div>
</body></html>
";

$owner_plain = "New message from: {$sender_name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}";

// ─── Email 2: Auto-reply to Sender ───────────────────────────────────────────
$reply_subject = "✅ Got your message, {$first_name}! — Sourav Gupta";

$reply_html = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#0a0a0f;font-family:Poppins,Arial,sans-serif;'>
<div style='max-width:600px;margin:40px auto;background:#121218;border-radius:16px;overflow:hidden;border:1px solid rgba(168,85,247,0.2);'>
  <div style='background:linear-gradient(135deg,#7C3AED,#A855F7);padding:32px 40px;text-align:center;'>
    <div style='width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,0.2);margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;'>👋</div>
    <h1 style='color:#fff;font-size:1.4rem;font-weight:900;margin:0;'>Thanks for reaching out!</h1>
  </div>
  <div style='padding:40px;'>
    <p style='color:#E5E7EB;font-size:0.95rem;line-height:1.8;margin:0 0 20px;'>
      Hi <strong style='color:#D8B4FE;'>{$first_name}</strong>,
    </p>
    <p style='color:#9CA3AF;font-size:0.9rem;line-height:1.8;margin:0 0 20px;'>
      Thank you for your message! I've received it and will get back to you personally within <strong style='color:#E5E7EB;'>24–48 hours</strong>.
    </p>
    <div style='background:rgba(168,85,247,0.05);border:1px solid rgba(168,85,247,0.15);border-radius:12px;padding:20px 24px;margin:24px 0;'>
      <div style='color:#9CA3AF;font-size:0.78rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;'>Your message:</div>
      <p style='color:#D1D5DB;font-size:0.88rem;line-height:1.7;margin:0;font-style:italic;white-space:pre-wrap;'>{$message}</p>
    </div>
    <p style='color:#9CA3AF;font-size:0.88rem;line-height:1.75;margin:0 0 28px;'>
      In the meantime, feel free to explore my work on 
      <a href='https://github.com/SouravGupta778' style='color:#D8B4FE;text-decoration:none;'>GitHub</a> or 
      <a href='https://linkedin.com/in/souravgupta-18bb62251' style='color:#D8B4FE;text-decoration:none;'>LinkedIn</a>.
    </p>
    <p style='color:#E5E7EB;font-size:0.9rem;margin:0;'>Best,<br><strong style='color:#D8B4FE;'>Sourav Gupta</strong><br><span style='color:#9CA3AF;font-size:0.82rem;'>Full Stack Developer · CSE @ KIIT University</span></p>
  </div>
  <div style='padding:20px 40px;border-top:1px solid rgba(255,255,255,0.06);text-align:center;'>
    <div style='display:flex;justify-content:center;gap:24px;flex-wrap:wrap;'>
      <a href='https://github.com/SouravGupta778' style='color:#6B7280;text-decoration:none;font-size:0.8rem;'>GitHub</a>
      <a href='https://linkedin.com/in/souravgupta-18bb62251' style='color:#6B7280;text-decoration:none;font-size:0.8rem;'>LinkedIn</a>
      <a href='mailto:souravrrr75@gmail.com' style='color:#6B7280;text-decoration:none;font-size:0.8rem;'>Email</a>
    </div>
    <p style='color:#4B5563;font-size:0.72rem;margin:12px 0 0;'>© 2026 Sourav Gupta · This is an automated reply.</p>
  </div>
</div>
</body></html>
";

$reply_plain = "Hi {$first_name},\n\nThanks for reaching out! I've received your message and will get back to you within 24–48 hours.\n\nBest,\nSourav Gupta\nsouravrrr75@gmail.com";

// ─── Send both emails ─────────────────────────────────────────────────────────
$sent_owner = sendEmail(OWNER_EMAIL, OWNER_NAME, $email, $sender_name, $owner_subject, $owner_html, $owner_plain);
$sent_reply = sendEmail($email, $sender_name, SMTP_USER, OWNER_NAME, $reply_subject, $reply_html, $reply_plain);

if ($sent_owner) {
    $_SESSION['last_mail'] = $now;
    echo json_encode(['success' => true, 'message' => 'Message sent! Check your email for a confirmation.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send your message. Please email me directly at souravrrr75@gmail.com']);
}
?>
