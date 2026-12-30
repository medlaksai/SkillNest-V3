<?php
declare(strict_types=1);

require_once __DIR__ . '/classes/Category.php';

$web = new Category(1, 'Web', 'Build websites');
$design = new Category(2, 'Design', 'Create interfaces');

echo $web->getName() . '<br>';
echo $design->getName();