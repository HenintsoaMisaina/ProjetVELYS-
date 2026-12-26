<?php
if (is_file(__DIR__ . '/public' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
	return false;
}
require __DIR__ . '/public/index.php';