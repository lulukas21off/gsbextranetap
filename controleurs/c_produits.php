<?php
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$erreur = null;
$produit = null;


if ($action == 'statistiques' || $action == 'journal') {
	exigerAdmin();
} else {
	exigerChefProduit();
}

include("vues/v_sommaire.php");

switch($action){

	case 'creer':{
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$image = uploaderImage($_FILES['image']);
				$idNouveau = $pdo->creerProduit($_POST['nom'], $_POST['objectif'],
				                   $_POST['information'], $_POST['effetIndesirable'], $image);
				$pdo->journaliser($_SESSION['id'], 'CREATE', $idNouveau);
				$produits = $pdo->getTousLesProduits();
				include("vues/v_produits_liste.php");
				break;
			} catch (Exception $e) { $erreur = $e->getMessage(); }
		}
		include("vues/v_produit_form.php");
		break;
	}

	case 'modifier':{
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		$produit = $pdo->getProduit($id);
		if (!$produit) { http_response_code(404); exit('Produit introuvable'); }
		# le === verifie  que les deux valeurs sont égaux et du meme type
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$nouvelle = uploaderImage($_FILES['image']);
				$image = ($nouvelle !== null) ? $nouvelle : $produit['image'];
				$pdo->modifierProduit($id, $_POST['nom'], $_POST['objectif'],
				                      $_POST['information'], $_POST['effetIndesirable'], $image);
				$pdo->journaliser($_SESSION['id'], 'UPDATE', $id);
				if ($nouvelle !== null && $produit['image']) {
					$ancienFichier = DOSSIER_IMAGES_PRODUITS . '/' . $produit['image'];
					if (file_exists($ancienFichier)) {
						unlink($ancienFichier);
					}
				}
				$produits = $pdo->getTousLesProduits();
				include("vues/v_produits_liste.php");
				break;
			} catch (Exception $e) { $erreur = $e->getMessage(); }
		}
		include("vues/v_produit_form.php");
		break;
	}

	case 'supprimer':{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
		$id = (int)$_POST['id'];
		$p = $pdo->getProduit($id);
		if ($p) {
			$pdo->supprimerProduit($id);
			$pdo->journaliser($_SESSION['id'], 'DELETE', $id);
			if ($p['image']) {
				$fichier = DOSSIER_IMAGES_PRODUITS . '/' . $p['image'];
				if (file_exists($fichier)) {
					unlink($fichier);
				}
			}
		}
		$produits = $pdo->getTousLesProduits();
		include("vues/v_produits_liste.php");
		break;
	}

	case 'statistiques':{
		$statsProduits = $pdo->getStatsProduitsConsultes();
		$statsJours = $pdo->getStatsConsultationsParJour();
		include("vues/v_statistiques.php");
		break;
	}

	case 'journal':{
		$journal = $pdo->getJournal();
		include("vues/v_journal.php");
		break;
	}

	default:{
		$produits = $pdo->getTousLesProduits();
		include("vues/v_produits_liste.php");
		break;
	}
}
?>