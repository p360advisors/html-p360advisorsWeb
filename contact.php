<?php
// Requires PHP and a configured outbound mail transport on the hosting server.
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function respond($ok, $message, $code) {
 http_response_code($code);
 if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
  header('Content-Type: application/json; charset=utf-8'); echo json_encode(['ok'=>$ok,'message'=>$message]);
 } else {
  header('Content-Type: text/html; charset=utf-8');
  echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Consultation request | P360</title><link rel="stylesheet" href="style.css"><main class="wrap section"><h1>Consultation request</h1><p>'.htmlspecialchars($message,ENT_QUOTES,'UTF-8').'</p><p><a href="index.html#consultation">Return to consultation form</a></p><p><a href="mailto:info@p360strategy.com">Email us</a></p></main></html>';
 } exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') respond(false,'Please use the consultation form.',405);
function field($key) { return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : ''; }
$allowed=['Help choosing an engagement','Business Health Assessment','Business Financing Readiness','Business Performance & Transformation','Executive Business Advisory','Individual Consulting Sessions','Accounting & bookkeeping','Business plans','Financial projections','Referral partnership'];
$interest=field('interest'); $company=field('company'); $name=field('contact_name'); $phone=field('phone'); $email=field('email'); $goal=field('goal');
if (field('website') !== '') respond(false,'Unable to accept this request. Please email us directly.',400);
if (!in_array($interest,$allowed,true) || !$company || !$name || !$phone || !$goal || !filter_var($email,FILTER_VALIDATE_EMAIL) || field('consent') !== 'yes' || strlen($company)>600 || strlen($name)>600 || strlen($phone)>200 || strlen($email)>254 || strlen($goal)>4800 || preg_match('/[\r\n]/',$email)) respond(false,'Please complete all required fields with valid information and consent.',422);
$body="New consultation request\n\nArea of interest: $interest\nCompany: $company\nContact: $name\nPhone: $phone\nEmail: $email\n\nDescription:\n$goal\n\nConsent to contact: Yes\n";
$headers=['From'=>'P360 Website <info@p360strategy.com>','Reply-To'=>$email,'Content-Type'=>'text/plain; charset=UTF-8'];
if (!@mail('info@p360strategy.com',$interest,$body,$headers)) respond(false,'The mail service could not accept your request. Please email us directly.',503);
respond(true,'Thank you. Your request has been accepted for email delivery to P360 Strategic Advisors.',200);
