<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');
//header('Content-Type: application/json');

require_once __DIR__ . '/../App.php';

App::init();

echo new \controllers\RssControllers()->getPostsByFilter($_REQUEST);
