<?php
declare(strict_types=1);
session_start();
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
$ok = false;
$error = 'Please check your details and try again.';
if ($_SERVER['REQUEST_METHOD'] === 'POST'):
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $contact = trim((string) filter_input(INPUT_POST, 'contact'));
    $topic = trim((string) filter_input(INPUT_POST, 'topic'));
    $message = trim((string) filter_input(INPUT_POST, 'message'));
    $link = trim((string) filter_input(INPUT_POST, 'link'));
    $trap = trim((string) filter_input(INPUT_POST, 'company_website'));
    $consent = (string) filter_input(INPUT_POST, 'consent');
    $topics = ['My business', 'A brand partnership', 'An influencer campaign', 'A wellbeing session', 'Something else'];
    $valid = $name !== '' && strlen($name) <= 480 && $contact !== '' && strlen($contact) <= 640;
    $valid = $valid && in_array($topic, $topics, true) && $message !== '' && strlen($message) <= 20000 && strlen($link) <= 1200;
    $valid = $valid && $consent === 'yes' && $trap === '';
    if ($valid && time() - (int) ($_SESSION['last_enquiry'] ?? 0) >= 60):
        $_SESSION['last_enquiry'] = time();
        $body = "Name: $name\nContact: $contact\nTopic: $topic\nWebsite or Instagram: $link\n\n$message";
        $headers = "From: connect@ojasmind.com\r\nContent-Type: text/plain; charset=UTF-8";
        $ok = @mail('connect@ojasmind.com', 'Website enquiry', $body, $headers);
        if (!$ok): $error = 'We could not send your enquiry. Please email connect@ojasmind.com.'; endif;
        elseif ($valid):
            $error = 'Please wait a minute before trying again.';
        endif;
    endif;
    http_response_code($ok ? 200 : 400);
    ?>
    <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Enquiry | Ojasmind Ventures</title><link rel="stylesheet" href="../style.css"></head>
    <body><main class="section wrap"><p class="eyebrow">Ojasmind Ventures</p><h1><?= $ok ? 'Thank you!' : 'Enquiry not sent' ?></h1><p><?= $ok ? 'We’ve received your message and will get back to you soon.' : htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><p><a class="button primary" href="./">Back to Contact</a></p></main></body></html>