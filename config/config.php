<?php
// Configuration du site
define('SITE_URL', 'http://localhost/Webmaitenance/');
define('SITE_NAME', 'WebMaintenance');
define('SITE_DESCRIPTION', 'Plateforme de maintenance web');

// Configuration des chemins
define('ASSETS_URL', SITE_URL . 'assets/');
define('CSS_URL', ASSETS_URL . 'css/');
define('JS_URL', ASSETS_URL . 'js/');
define('IMAGES_URL', ASSETS_URL . 'images/');
define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET'));
define('STRIPE_PUBLIC_KEY', getenv('STRIPE_PUBLIC'));
?>
