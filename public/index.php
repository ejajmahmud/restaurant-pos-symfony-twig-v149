<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'restaurant-pos-symfony-twig-v149',
    'category' => 'Restaurant POS & Food Delivery Service',
    'tech' => 'PHP / Symfony Enterprise Framework',
    'status' => 'operational'
]);
