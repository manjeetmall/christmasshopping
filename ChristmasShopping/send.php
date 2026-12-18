<?php
require_once __DIR__.'/includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
function clean($v){ return trim(str_replace(["\r","\n"],' ',strip_tags($v ?? ''))); }
$type  = clean($_POST['type'] ?? 'contact');
$name  = clean($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$name || !$email) { header('Location: index.php?status=error'); exit; }

if ($type === 'order') {
  $cart = json_decode($_POST['cart'] ?? '[]', true) ?: [];
  $lines = ''; $total = 0;
  foreach ($cart as $c) {
    foreach ($products as $p) if ($p['id'] == ($c['id'] ?? 0)) {
      $q = max(1, (int)$c['qty']); $total += $q*$p['price'];
      $lines .= "{$q} x {$p['name']} - ".money($p['price'])."\n";
    }
  }
  if (!$lines) { header('Location: index.php?status=error'); exit; }
  $subject = 'New Order Request from '.$name;
  $body = "Name: $name\nEmail: $email\nAddress: ".clean($_POST['address']).", ".clean($_POST['city']).", ".clean($_POST['state'])." ".clean($_POST['zip'])."\n\nItems:\n$lines\nSubtotal: ".money($total)."\n";
} else {
  $subject = 'Contact Message from '.$name;
  $body = "Name: $name\nEmail: $email\n\nMessage:\n".strip_tags($_POST['message'] ?? '');
}
$headers = "From: {$site['email']}\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
@mail($site['email'], $subject, $body, $headers);
header('Location: index.php?status=ok'); exit;
