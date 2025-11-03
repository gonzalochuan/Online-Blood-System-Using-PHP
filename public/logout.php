<?php
require_once __DIR__.'/../lib/auth.php';
auth_logout();
$base = (require __DIR__.'/../config/config.php')['app']['base_url'];
header("Location: {$base}/index.php");
