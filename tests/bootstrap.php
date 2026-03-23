<?php

$sourceFile = __DIR__ . '/../src/index.php';

if (!file_exists($sourceFile)) {
    throw new Exception('No index file found.');
}

require_once $sourceFile;