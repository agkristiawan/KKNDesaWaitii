<?php

// Force the correct host/port – $PORT is set by Replit in deployments
$host = '0.0.0.0';
$port = getenv('PORT') ?: '5000';  // fallback for local Run

echo "Starting Laravel server on http://{$host}:{$port}\n";

// Run the built-in server from public dir
passthru("php -S {$host}:{$port} -t public server.php");