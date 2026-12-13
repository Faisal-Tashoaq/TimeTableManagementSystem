<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$user = require_login();
json_response(['success'=>true,'user'=>$user]);
