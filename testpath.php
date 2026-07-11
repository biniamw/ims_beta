<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

echo "Base Path: ";
var_dump($app->basePath());

echo "Public Path: ";
var_dump($app->publicPath());