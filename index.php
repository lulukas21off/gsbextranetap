



<?php
session_start();
require_once("include/fct.inc.php");
require_once ("include/class.pdogsb.inc.php");
require_once("vues/v_footer.php");




date_default_timezone_set('Europe/Paris');



$pdo = PdoGsb::getPdoGsb();
$estConnecte = estConnecte();
if(!isset($_GET['uc'])){
     $_GET['uc'] = 'connexion';
}
else {
    if($_GET['uc']=="connexion" && !estConnecte()){
        $_GET['uc'] = 'connexion';
    }
        
}

// Blocage tant que la dernière politique n'est pas acceptée
if ($estConnecte && empty($_SESSION['politiqueAJour'])
    && ($_GET['uc'] ?? '') !== 'politique'
    && !(($_GET['uc'] ?? '') === 'connexion' && ($_GET['action'] ?? '') === 'majConsentement')) {
    include("vues/v_popup_politique.php");
    exit;
}

$uc = $_GET['uc'];
switch($uc){
	case 'connexion':{
		include("controleurs/c_connexion.php");break;
	}
        case 'creation':{
		include("controleurs/c_creation.php");break;
	}
        case 'politique':{
                include("vues/v_politiqueprotectiondonnees.html"); 
                break;
        }
        case 'portabilite':{
            include("controleurs/c_portabilite.php");break;
        }
        case 'produits':{
            include("controleurs/c_produits.php");break;
        }
	
	}
	


?>