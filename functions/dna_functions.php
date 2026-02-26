<?php

// Les bases autorisées on constente 
// si je dois changer quelque chose
define('BASES_VALIDES', ['A', 'T', 'G', 'C']);




// pour trouver le complément d'une base
define('MAP_COMPLEMENT', [
    'A' => 'T',
    'T' => 'A',
    'G' => 'C',
    'C' => 'G'
]);


// ca verifie si une séquence est valide

function verifier_sequence($seq) {
    // Si c'est vide, c'est pas bon
    if ($seq == null || $seq == '') {
        return false;
    }
    




    // On regarde chaque lettre
    $longueur = strlen($seq);
    for ($i = 0; $i < $longueur; $i++) {
        $lettre = $seq[$i];
        if (!in_array($lettre, BASES_VALIDES)) {
            return false;
        }
    }
    return true;
}

// le  Calculer le brin complémentaire (ATGC -> TACG)
function complementaire($seq) {
    // Sécurité au cas où on oublie de vérifier avant
    if (!verifier_sequence($seq)) {
        return "ERREUR: séquence invalide";
    }
    
    $resultat = '';
    $longueur = strlen($seq);
    
    for ($i = 0; $i < $longueur; $i++) {
        $lettre = $seq[$i];
        $resultat .= MAP_COMPLEMENT[$lettre];
    }
    return $resultat;
}














//  c'est pour Calculer le pourcentage de GC

function pourcentage_gc($seq) {
    if (!verifier_sequence($seq) || strlen($seq) == 0) {
        return 0;
    }
    
    $longueur = strlen($seq);
    $compteur_gc = 0;
    
    for ($i = 0; $i < $longueur; $i++) {
        $lettre = $seq[$i];
        if ($lettre == 'G' || $lettre == 'C') {
            $compteur_gc++;
        }
    }
    
    $pourcentage = ($compteur_gc / $longueur) * 100;
    return round($pourcentage, 1);
}


// Transcription ADN -> ARN T devient U

function transcrire_arn($seq) {
    if (!verifier_sequence($seq)) {
        return "ERREUR";
    }
    return str_replace('T', 'U', $seq);
}


// ca compte chaque basen

function compter_bases($seq) {
    $compteur = ['A' => 0, 'T' => 0, 'G' => 0, 'C' => 0];
    $longueur = strlen($seq);
    
    for ($i = 0; $i < $longueur; $i++) {
        $lettre = $seq[$i];
        $compteur[$lettre]++;
    }
    return $compteur;
}


// Simulatonune mutation 

function muter_sequence($seq) {
    if (!verifier_sequence($seq) || strlen($seq) == 0) {
        return ['succes' => false, 'message' => 'Séquence invalide'];
    }
    
    $longueur = strlen($seq);
    $position = rand(0, $longueur - 1);
    $base_actuelle = $seq[$position];
    
    // Liste des bases possibles SAUF celle déjà là
    $autres_bases = [];
    foreach (BASES_VALIDES as $base) {
        if ($base != $base_actuelle) {
            $autres_bases[] = $base;
        }
    }
    
    $index_alea = array_rand($autres_bases);
    $nouvelle_base = $autres_bases[$index_alea];
    
    $debut = substr($seq, 0, $position);
    $fin = substr($seq, $position + 1);
    $nouvelle_sequence = $debut . $nouvelle_base . $fin;
    
    return [
        'succes' => true,
        'sequence' => $nouvelle_sequence,
        'position' => $position + 1, // +1 pour l'affichage humain
        'ancienne' => $base_actuelle,
        'nouvelle' => $nouvelle_base
    ];
}


// Tlz reusiste simuler par la synthese

function taux_reussite_synthese($seq) {
    if (!verifier_sequence($seq) || strlen($seq) == 0) {
        return 0;
    }
    
    $longueur = strlen($seq);
    $gc = pourcentage_gc($seq);
    
    // Formule inventée mais ça fait scientifique
    $taux = 80 - ($longueur * 0.5) + ($gc * 0.3);
    if ($taux < 0) $taux = 0;
    if ($taux > 100) $taux = 100;
    
    return round($taux);
}


// Fle formatage  avec des points les 3 caractèes

function formater_sequence($seq, $separateur = '·') {
    if (!verifier_sequence($seq)) {
        return $seq;
    }
    
    $resultat = '';
    $longueur = strlen($seq);
    
    for ($i = 0; $i < $longueur; $i++) {
        $resultat .= $seq[$i];
        if (($i + 1) % 3 == 0 && $i != $longueur - 1) {
            $resultat .= $separateur;
        }
    }
    return $resultat;
}


// la gestion historique 

function sauvegarder_dans_historique($seq, $type_action = 'visualisation') {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['historique'])) {
        $_SESSION['historique'] = [];
    }
    
    array_unshift($_SESSION['historique'], [
        'sequence' => $seq,
        'type' => $type_action,
        'date' => date('d/m/Y H:i:s'),
        'longueur' => strlen($seq)
    ]);
    
    // Garder seulement les 20 derniers
    if (count($_SESSION['historique']) > 20) {
        $_SESSION['historique'] = array_slice($_SESSION['historique'], 0, 20);
    }
}





// Sauvegarder dernière séquence

function sauvegarder_derniere_sequence($seq) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['derniere_sequence'] = $seq;
}


// Récupérer dernière séquence

function recuperer_derniere_sequence() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['derniere_sequence'] ?? '';
}

// Petit test que j'avais fait pour vérifier (je le laisse commenté)
/*
$test = "ATGC";
echo "Test: $test\n";
echo "Valide? " . (verifier_sequence($test) ? "oui" : "non") . "\n";
echo "Complémentaire: " . complementaire($test) . "\n";
*/

// C4est la recuperationl'historique

function recuperer_historique() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['historique'] ?? [];
}
?>