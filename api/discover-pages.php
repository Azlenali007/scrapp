<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
json_response(['success' => true, 'message' => 'Discovery API endpoint ready']);
