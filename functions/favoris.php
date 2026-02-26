<?php

/**
 * la session ets demarresi elle n'est pas déjà démarrée
 * a appeler au début de chaque fonction
 */
function demarrer_session_favoris() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * &joute une séquence aux favoris
 * @param string $nom Le nom du gène/séquence
 * @param string $sequence La séquence ADN
 * @return bool True si ajouté, False si déjà existant ou erreur
 */
function ajouter_favori($nom, $sequence) {
    // On démarre la session
    demarrer_session_favoris();
    
    // verificationsi les données sont pas vides
    if (empty($nom) || empty($sequence)) {
        return false;
    }
    
    // Veification que la séquence est ok(A,T,G,C seulement)
    
    // avec la fonction de vérification si elle existe
    if (function_exists('verifier_sequence')) {
        if (!verifier_sequence($sequence)) {
            return false;
        }
    }
    
    // Si le tableau des favoris n'existe pas encore dans la session il faut faire
    if (!isset($_SESSION['favoris'])) {
        $_SESSION['favoris'] = [];
    }
    
    // Vérifier si la séquence existe déjà 
    foreach ($_SESSION['favoris'] as $favori) {
        if ($favori['sequence'] === $sequence) {
            return false; // Déjà dans les favoris, on ajoute pas
        }
    }
    
    // Ajouter le nouveau favori
    $_SESSION['favoris'][] = [
        'nom' => $nom,
        'sequence' => $sequence,
        'date' => date('d/m/Y H:i'), // Date et heure actuelles
        'longueur' => strlen($sequence) // Utile pour affichage
    ];
    
    return true;
}

/**
 * Récupère la liste de tous les favoris
 * @return array Tableau des favoris (vide si aucun)
 */
function recuperer_favoris() {
    demarrer_session_favoris();
    
    if (!isset($_SESSION['favoris'])) {
        return [];
    }
    
    return $_SESSION['favoris'];
}

/**
 * Supprime un favori par son index dans le tableau
 * @param int $index La position du favori à supprimer
 * @return bool True si supprimé, False si index invalide
 */
function supprimer_favori($index) {
    demarrer_session_favoris();
    
    if (!isset($_SESSION['favoris']) || !isset($_SESSION['favoris'][$index])) {
        return false;
    }
    
    // Supprimer l'élément du tableau
    array_splice($_SESSION['favoris'], $index, 1);
    
    return true;
}

/**
 * Supprime un favori par sa séquence (plus pratique pour JS)
 * @param string $sequence La séquence à supprimer
 * @return bool True si supprimé, False si pas trouvé
 */
function supprimer_favori_par_sequence($sequence) {
    demarrer_session_favoris();
    
    if (!isset($_SESSION['favoris'])) {
        return false;
    }
    
    // Chercher l'index de la séquence
    foreach ($_SESSION['favoris'] as $index => $favori) {
        if ($favori['sequence'] === $sequence) {
            // Supprimer à cet index
            array_splice($_SESSION['favoris'], $index, 1);
            return true;
        }
    }
    
    return false; // Pas trouvé
}

/**
 * Vérifie si une séquence est déjà dans les favoris
 * @param string $sequence La séquence à vérifier
 * @return bool True si déjà favorite
 */
function est_en_favori($sequence) {
    demarrer_session_favoris();
    
    if (!isset($_SESSION['favoris'])) {
        return false;
    }
    
    foreach ($_SESSION['favoris'] as $favori) {
        if ($favori['sequence'] === $sequence) {
            return true;
        }
    }
    
    return false;
}

/**Compte le nombre de favoris
 * @return int Le nombre de favoris
 */
function compter_favoris() {
    demarrer_session_favoris();
    
    if (!isset($_SESSION['favoris'])) {
        return 0;
    }
    
    return count($_SESSION['favoris']);
}

?>