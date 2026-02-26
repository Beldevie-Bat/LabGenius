<?php

//  includes/config.php




define('SITE_NAME', 'LabGenius');
define('SITE_VERSION', '1.0');



// les tableaux de session s'ils n'existent pas
if (!isset($_SESSION['favoris'])) {
    $_SESSION['favoris'] = [];
}

if (!isset($_SESSION['historique'])) {
    $_SESSION['historique'] = [];
}




if (!isset($_SESSION['derniere_sequence'])) {
    $_SESSION['derniere_sequence'] = '';
}





if (!isset($_SESSION['carnet'])) {
    $_SESSION['carnet'] = [];
}




// cette fonction demarre la session si pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>