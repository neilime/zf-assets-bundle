<?php

use AssetsBundle\Module;

// The package test runs from a separate Composer consumer.
require getcwd() . '/vendor/autoload.php';

$config = (new Module())->getConfig();
$factories = $config['service_manager']['factories'];
$commands = $config['laminas-cli']['commands'];
foreach (['render', 'empty'] as $name) {
    $command = $commands[$name] ?? null;
    if (!$command || !class_exists($command) || !isset($factories[$command])) {
        throw new RuntimeException("The installed module must register the '$name' command and its factory.");
    }
}

foreach ($factories as $service => $factory) {
    if (!class_exists($factory)) {
        throw new RuntimeException("Missing factory '$factory' for service '$service'.");
    }
}
