<?php
// =============================================
// THE BLAQ FALCONZ - MAIN ROUTER
// =============================================

require_once '../app/config/config.php';
require_once '../app/helpers/site_functions.php';  // ← OONGEZA HII
require_once '../app/controllers/Controller.php';
require_once '../app/models/Model.php';
require_once '../app/core/Database.php';
require_once '../app/models/Song.php';

session_start();

// Get current page from URL (simple)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Create controller instance
$controller = new Controller();

// Route to appropriate controller method
switch($page) {
    case 'about':
        $controller->about();
        break;
    case 'contact':
        $controller->contact();
        break;
    case 'login':
        $controller->login();
        break;
    case 'music':
        $controller->music();
        break;
    case 'videos':
        $controller->videos();
        break;
    case 'home':
    default:
        $controller->home();
        break;
}
?>