<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$id = $_GET['id'] ?? '';
header('Location: /exports/?id=' . $id);
exit;
