<?php

declare(strict_types=1);

use Symfony\Component\ErrorHandler\ErrorHandler;
use Symfony\Component\Filesystem\Filesystem;

require dirname(__DIR__) . '/vendor/autoload.php';

// ensure a fresh cache when debug mode is disabled
// https://symfony.com/doc/current/testing.html#set-up-your-test-environment
new Filesystem()->remove(__DIR__ . '/var/cache/test');

set_exception_handler([new ErrorHandler(), 'handleException']);
