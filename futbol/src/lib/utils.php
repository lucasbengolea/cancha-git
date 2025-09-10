<?php
namespace App\Lib;


function money_ar($n){ return number_format((float)$n, 2, ',', '.'); }


function now_mysql(): string { return date('Y-m-d H:i:s'); }


function ensure_post(){ if($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); exit; } }


function json($data){ header('Content-Type: application/json'); echo json_encode($data); exit; }


function sanitize($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }