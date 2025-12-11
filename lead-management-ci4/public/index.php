<?php

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Load the paths config
$pathsPath = realpath(FCPATH . '../app/Config/Paths.php');
$paths = require $pathsPath;

// Load framework bootstrap
require_once realpath($paths->systemDirectory . '/bootstrap.php');

// Run the application
$app = Config\Services::codeigniter();
$app->run();
