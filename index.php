<?php 
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'siteController.php';

    $route = $_GET['route'] ?? 'home';
    
    // echo($route);
    // print_r($_GET);

    switch($route){
        case 'hours':
        case 'specials':
        case 'home':
            showPage($route);
            break;
        case 'menu':
            showDrinks();
            break;
        default: 
            showPage('404');
    }

?>