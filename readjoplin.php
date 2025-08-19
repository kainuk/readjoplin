#!/usr/bin/env php
<?php

use ReadJoplin\ReadJobApplication;

require_once __DIR__ . '/vendor/autoload.php';
$app = new ReadJobApplication(__DIR__);
$app -> run();
