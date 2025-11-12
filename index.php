<?php 
require_once __DIR__ . '/controllers/siteController.php';

$route = $_GET['route'] ?? 'home';

// echo ($route);
// print_r($_GET);
switch ($route) {
    case '':
    case 'home':
    case 'contact':
        viewPage($route);
        break;
    case 'beverages':
        get_all_drinks();
        break;

    default:
        viewPage('404');
}

?>