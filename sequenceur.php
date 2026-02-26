<?php 
include("includes/header.php"); 
include("functions/dna_functions.php"); 
include("functions/favoris.php");

// Récupérer une séquence depuis l'URL (si on vient des favoris)
$sequence_init = 'ATGCGT'; 
if (isset($_GET['seq'])) {
    $seq_get = strtoupper($_GET['seq']);
    if (verifier_sequence($seq_get)) {
        $sequence_init = $seq_get;
        // Sauvegarder comme dernière séquence
        sauvegarder_derniere_sequence($seq_get);
    }
} else {
    //  Sinon essayer de récupérer la dernière séquence
    $derniere = recuperer_derniere_sequence();
    if (!empty($derniere)) {
        $sequence_init = $derniere;
    }
}

// le calcule des statistique pour le pourcentage
$longueur_init = strlen($sequence_init);
$gc_init = pourcentage_gc($sequence_init);
$arn_init = transcrire_arn($sequence_init);
?>

<h1 class="page-titre">
    <i data-lucide="dna"></i>
    Séquenceur ADN
</h1>

<section class="carte">
    <div class="champ-groupe">
        <label class="champ-label" for="inputSequence">
            Entrez une séquence ADN
        </label>

        <div class="champ-rangee">
            <input
                type="text"
                id="inputSequence"
                class="champ-adn"
                value="<?php echo htmlspecialchars($sequence_init); ?>"
                placeholder="Exemple: ATGCGT..."
                autocomplete="off"
            >
            <button class="btn btn-primaire" id="btnCharger">
                Charger
            </button>
        </div>

        <div class="msg-erreur" id="msgErreur">
            <i data-lucide="alert-circle"></i>
            Séquence invalide — utilisez seulement A, T, G, C.
        </div>
    </div>


    <div class="sequence-active-entete">
        <h3>Séquence active</h3>
        <div class="sequence-meta">
            <span id="metaBases"><?php echo $longueur_init; ?> bases</span>
            <span id="metaGC">GC: <?php echo $gc_init; ?>%</span>
            <span id="metaNotation">ARN: <?php echo substr($arn_init, 0, 12); ?>...</span>
        </div>
    </div>

    <div class="adn-affichage" id="adnBoite">
        <!--  cette parieSera rempli par JavaScript -->
    </div>

    <div class="btn-rangee">
        <button class="btn btn-contour" id="btnComplementaire">
            <i data-lucide="arrow-left-right"></i>
            Complémentaire
        </button>

        <button class="btn btn-contour" id="btnMuter">
            <i data-lucide="shuffle"></i>
            Muter
        </button>

        <button class="btn btn-contour" id="btnCopier">
            <i data-lucide="copy"></i>
            Copier
        </button>
    </div>
    
    <!--  Formulaire cacchpour envoyer au séquenceur depuis les favoris -->
    <form id="formChargement" method="get" style="display:none;">
        <input type="hidden" name="seq" id="seqInput" value="">
    </form>
</section>





<script>



document.addEventListener('DOMContentLoaded', function() {
    const inputSeq = document.getElementById('inputSequence');
    const btnCharger = document.getElementById('btnCharger');
    const btnComp = document.getElementById('btnComplementaire');
    const btnMuter = document.getElementById('btnMuter');
    const btnCopier = document.getElementById('btnCopier');
    const msgErreur = document.getElementById('msgErreur');
    
    //  lesFonctions de l'app.js 
    function chargerSequence(seq) {
        msgErreur.style.display = 'none';
        
        //  cette parie Met à jour l'affichage
        if (typeof afficherADN === 'function') {
            afficherADN(seq, 'adnBoite');
        }
        
        // celle la  les métadonnées
        document.getElementById('metaBases').textContent = seq.length + ' bases';
        
        //  cette du Calcul du %GC
        let gcCount = 0;
        for(let i = 0; i < seq.length; i++) {
            if(seq[i] === 'G' || seq[i] === 'C') gcCount++;
        }
        let gcPct = Math.round((gcCount / seq.length) * 100);
        document.getElementById('metaGC').textContent = 'GC: ' + gcPct + '%';
        
        
        let arn = seq.replace(/T/g, 'U');
        document.getElementById('metaNotation').textContent = 'ARN: ' + arn.substring(0, 12) + '...';
    }




     btnCopier.addEventListener('click', function() {
        let seq = inputSeq.value.toUpperCase().trim();
        navigator.clipboard.writeText(seq)
            .then(() => alert('Séquence copiée !'))
            .catch(() => alert('Impossible de copier'));
    });
    
    btnCharger.addEventListener('click', function() {
        let seq = inputSeq.value.toUpperCase().trim();
        
        if (!seq.match(/^[ATGC]+$/)) {
            msgErreur.style.display = 'flex';
            return;
        }
        
        chargerSequence(seq);
    });
    
    btnComp.addEventListener('click', function() {
        let seq = inputSeq.value.toUpperCase().trim();
        
        if (!seq.match(/^[ATGC]+$/)) {
            msgErreur.style.display = 'flex';
            return;
        }
        
        if (typeof calculerComplementaire === 'function') {
            let complement = calculerComplementaire(seq);
            inputSeq.value = complement;
            chargerSequence(complement);
        }
    });
    
    btnMuter.addEventListener('click', function() {
        let seq = inputSeq.value.toUpperCase().trim();
        
        if (!seq.match(/^[ATGC]+$/)) {
            msgErreur.style.display = 'flex';
            return;
        }
        
        if (typeof muter === 'function') {
            let resultat = muter(seq);
            inputSeq.value = resultat.sequence;
            chargerSequence(resultat.sequence);
            alert('Mutation à la position ' + resultat.position + ': ' + resultat.avant + ' → ' + resultat.apres);
        }
    });
    
    
   
    
    //  ca change la séquence initiale
    chargerSequence(inputSeq.value.toUpperCase().trim());
});
</script>

<?php include("includes/footer.php"); ?>