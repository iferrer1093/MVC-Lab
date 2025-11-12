<?php 

require_once __DIR__ . '/../models/coffeeModel.php';

$header = __DIR__ . '/../partials/header.php';
$footer = __DIR__ . '/../partials/footer.php';

function viewPage($view){
    global $header;
    global $footer;

    $view = __DIR__ . "/../views/$view.php";
    include $header;
    include $view;
    include $footer; 
}


function showBeverages(){
    global $header;
    global $footer;
    $beverages = get_all_drinks();
    include __DIR__ . '/../views/menu.php';
    include $footer;
}