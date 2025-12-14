<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once 'controllers/BlogController.php';

$controller = new BlogController();
$controller->showAllPosts();
