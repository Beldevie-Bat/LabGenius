<?php 
include("includes/header.php");
include("functions/dna_functions.php");
include("functions/favoris.php"); 

// les actions POST (ajout/suppression favoris)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'ajouter_favori') {
            $nom = $_POST['nom'] ?? 'Sans nom';
            $sequence = $_POST['sequence'] ?? '';
            ajouter_favori($nom, $sequence);
            // la Redirection pour éviter que le formulaire revienne
            header('Location: bibliotheque.php?message=ajoute');
            exit;
        }







        
        if ($_POST['action'] == 'supprimer_favori') {
            $index = $_POST['index'] ?? -1;
            supprimer_favori($index);
            header('Location: bibliotheque.php?message=supprime');
            exit;
        }
    }
}


// Récupérer les favoris pour affichage
$favoris = recuperer_favoris();
$nb_favoris = count($favoris);





// le message de confirmation
$message = '';
if (isset($_GET['message'])) {
    if ($_GET['message'] == 'ajoute') {
        $message = '<div class="msg-success visible">Favori ajouté !</div>';
    }
    if ($_GET['message'] == 'supprime') {
        $message = '<div class="msg-success visible">Favori supprimé !</div>';
    }
}
?>

<h1 class="page-titre">
    <i data-lucide="book-open"></i>
    Bibliothèque Génomique
</h1>

<?php echo $message; ?>


<!-- les 2 colonnes liste à gauche et les détail à droite -->
<div class="grille-2">

    <!-- Colonne gauche Liste des genes -->
    <section class="carte">
        
        <!-- le gene 1 GFP  le vert-->
        <article class="gene-item"
                 data-index="0"
                 data-nom="Gène GFP (Fluorescence Verte)"
                 data-sequence="ATGGTGAGCAAGGGCGAGGAG">
            <div class="gene-icone"><i data-lucide="dna"></i></div>
            
            
        <div class="gene-info">
                <p class="gene-nom">Gène GFP (Fluorescence Verte)</p>
                <div class="gene-seq-meta">
                    <span class="gene-seq">ATG·GTG·AGC·AAG·GGC·GAG</span>
                    <span class="gene-stat">21 bases</span>
                    <span class="gene-stat">GC: 61.9%</span>
                </div>
            </div>
            
            <div class="gene-actions">
                <!-- Formulaire pour ajouter aux favoris -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="ajouter_favori">
                    <input type="hidden" name="nom" value="Gène GFP">
                    <input type="hidden" name="sequence" value="ATGGTGAGCAAGGGCGAGGAG">
                    <button type="submit" class="btn-icone" title="Ajouter aux favoris">
                        <i data-lucide="star"></i>
                    </button>
                </form>
                
                <!-- Bouton copier -->
                <button class="btn-icone btn-copier" title="Copier la séquence">
                    <i data-lucide="copy"></i>
                </button>
            </div>
        </article>

        <!-- 2 gene Résistance Ampicilline -->
        <article class="gene-item"
                 data-index="1"
                 data-nom="Résistance Ampicilline"
                 data-sequence="ATGAGTATTCAACATTTCCGT">
            <div class="gene-icone"><i data-lucide="dna"></i></div>
            <div class="gene-info">
                <p class="gene-nom">Résistance Ampicilline</p>
                <div class="gene-seq-meta">
                    <span class="gene-seq">ATG·AGT·ATT·CAA·CAT·TTC·CGT</span>
                    <span class="gene-stat">22 bases</span>
                    <span class="gene-stat">GC: 36.4%</span>
                </div>
            </div>
            <div class="gene-actions">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="ajouter_favori">
             <input type="hidden" name="nom" value="Résistance Ampicilline">
                    <input type="hidden" name="sequence" value="ATGAGTATTCAACATTTCCGT">
                    <button type="submit" class="btn-icone" title="Ajouter aux favoris">
                        <i data-lucide="star"></i>
                    </button>
                </form>
                <button class="btn-icone btn-copier" title="Copier">
                    <i data-lucide="copy"></i>
                </button>
            </div>
        </article>

        
    <!--LE   3 gene Promoteur T7 -->
        <article class="gene-item"
                 data-index="2"
                 data-nom="Promoteur T7"
                 data-sequence="TAATACGACTCACTATAGGG">
            <div class="gene-icone"><i data-lucide="dna"></i></div>
            <div class="gene-info">
                <p class="gene-nom">Promoteur T7</p>
                
            <div class="gene-seq-meta">
                    <span class="gene-seq">TAA·TAC·GAC·TCA·CTA·TAG·GG</span>
                    <span class="gene-stat">20 bases</span>
                    <span class="gene-stat">GC: 40%</span>
                </div>
            </div>
            <div class="gene-actions">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="ajouter_favori">
                    <input type="hidden" name="nom" value="Promoteur T7">
                    <input type="hidden" name="sequence" value="TAATACGACTCACTATAGGG">
                    <button type="submit" class="btn-icone" title="Ajouter aux favoris">
                        <i data-lucide="star"></i>
                    </button>
                </form>
                <button class="btn-icone btn-copier" title="Copier">
                    <i data-lucide="copy"></i>
                </button>
            </div>
        </article>



        <!--  4 gene Insuline -->
        <article class="gene-item"
                 data-index="3"
                 data-nom="Insuline Humaine (Fragment)"
                 data-sequence="ATGCAGCTTCTGCACCTGGTG">
        <div class="gene-icone"><i data-lucide="dna"></i></div>
    <div class="gene-info">
                <p class="gene-nom">Insuline Humaine (Fragment)</p>
                <div class="gene-seq-meta">
                    <span class="gene-seq">ATG·CAG·CTT·CTG·CAC·CTG·GTG</span>
                    <span class="gene-stat">21 bases</span>
                    <span class="gene-stat">GC: 57.1%</span>
                </div>
            </div>



            <div class="gene-actions">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="ajouter_favori">
                    <input type="hidden" name="nom" value="Insuline Humaine">
                    <input type="hidden" name="sequence" value="ATGCAGCTTCTGCACCTGGTG">
                    <button type="submit" class="btn-icone" title="Ajouter aux favoris">
                        <i data-lucide="star"></i>
                    </button>
                </form>
 <button class="btn-icone btn-copier" title="Copier">
                    <i data-lucide="copy"></i>
                </button>
            </div>
        </article>

        <!-- 5gene CRISPR -->
        <article class="gene-item"
                 data-index="4"
                 data-nom="Séquence CRISPR-Cas9"
                 data-sequence="ATGGACAAGAAGTACTCCATT">
            <div class="gene-icone"><i data-lucide="dna"></i></div>
            <div class="gene-info">
                <p class="gene-nom">Séquence CRISPR-Cas9</p>
                <div class="gene-seq-meta">
                    <span class="gene-seq">ATG·GAC·AAG·AAG·TAC·TCC·ATT</span>
                    <span class="gene-stat">21 bases</span>
                    <span class="gene-stat">GC: 47.6%</span>
                </div>
            </div>
            <div class="gene-actions">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="ajouter_favori">
                    <input type="hidden" name="nom" value="CRISPR-Cas9">
                    <input type="hidden" name="sequence" value="ATGGACAAGAAGTACTCCATT">
                    <button type="submit" class="btn-icone" title="Ajouter aux favoris">
                        <i data-lucide="star"></i>
                    </button>
                </form>
                <button class="btn-icone btn-copier" title="Copier">
                    <i data-lucide="copy"></i>
                </button>
            </div>
        </article>

    </section>

    <!--  a droite Panneau de détail etliste des favoris -->
    <section class="carte">
        <!-- Panneau de détail pour le gène sélectionné-->
        <div class="panneau-detail" id="panneauDetail" style="min-height: auto; margin-bottom: 20px;">
            <i data-lucide="dna"></i>
            <p>Sélectionnez une séquence pour voir les détails</p>
        </div>
        
       
       
 <!-- Section des favoris générée par PHP -->
        <h3 class="section-titre" style="margin-top: 20px;">
            <i data-lucide="star"></i>
            Mes Favoris (<?php echo $nb_favoris; ?>)
        </h3>
        
        <?php if (empty($favoris)): ?>
            <p style="color: var(--couleur-muted); text-align: center; padding: 20px;">
                Aucun favori pour le moment...
            </p>
        <?php else: ?>
            <?php foreach ($favoris as $index => $favori): ?>
                <div style="border-bottom: 1px solid var(--couleur-bordure); padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong><?php echo htmlspecialchars($favori['nom']); ?></strong>
                            <div style="font-family: var(--police-mono); font-size: 0.8rem;">
                                <?php echo htmlspecialchars($favori['sequence']); ?>
                            </div>
                            <small style="color: var(--couleur-muted);">
                                <?php echo $favori['date']; ?> • <?php echo $favori['longueur']; ?> bases
                            </small>
                        </div>
                        <div style="display: flex; gap: 5px;">
                            <!--  leBouton charger -->
                            <form method="get" action="sequenceur.php" style="display:inline;">
                                <input type="hidden" name="seq" value="<?php echo htmlspecialchars($favori['sequence']); ?>">
                                <button type="submit" class="btn-icone" title="Charger dans le séquenceur">
                                    <i data-lucide="dna"></i>
                                </button>
                            </form>
                            
                            
                            
                <!-- leBouton supprimer -->
                            <form method="post" style="display:inline;" onsubmit="return confirm('Supprimer ce favori ?');">
                                <input type="hidden" name="action" value="supprimer_favori">
                                <input type="hidden" name="index" value="<?php echo $index; ?>">
                                <button type="submit" class="btn-icone" title="Supprimer">
                                    <i data-lucide="trash-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</div>

<script>
// Le JavaScript pour l'affichage des détails (similaire à avant)
document.addEventListener('DOMContentLoaded', function() {
    var genes = document.querySelectorAll('.gene-item');
    
    for (var i = 0; i < genes.length; i++) {
        var item = genes[i];
        
        item.addEventListener('click', function(e) {
            // Éviter de déclencher si on clique sur un bouton
            if (e.target.tagName === 'BUTTON' || e.target.closest('button')) {
                return;
            }
            
            var seq = this.dataset.sequence;
            var nom = this.dataset.nom;
            var panneau = document.getElementById('panneauDetail');
            
            // Calculer les stats (avec une fonction JS ou en appelant PHP?)
            // Pour l'instant on garde la version JS
            var stats = calculerStats(seq);
            
            var html = '';
            html += '<h3 style="margin-bottom:1rem;">' + nom + '</h3>';
            html += '<div class="adn-affichage" id="adnBiblio"></div>';
            html += '<div class="rapport-boite" style="margin-top:1rem; display:block;">';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">Longueur</span><span class="rapport-val">' + seq.length + ' bases</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">GC</span><span class="rapport-val">' + stats.GC + '%</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">Complémentaire</span><span class="rapport-val" style="font-family:var(--police-mono); font-size:0.8rem;">' + calculerComplementaire(seq) + '</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">ARN</span><span class="rapport-val" style="font-family:var(--police-mono); font-size:0.8rem;">' + transcrire(seq) + '</span></div>';
            html += '</div>';
            
            panneau.innerHTML = html;
            
            if (window.lucide) lucide.createIcons();
            afficherADN(seq, 'adnBiblio');
            
  // Enleve la classe et selectionne  tous
            for (var j = 0; j < genes.length; j++) {
                genes[j].classList.remove('selectionne');
            }
            this.classList.add('selectionne');
        });
        
        // Bouton copier (reste en JS)
        var btnCop = item.querySelector('.btn-copier');
        if (btnCop) {
            btnCop.addEventListener('click', function(e) {
                e.stopPropagation();
                var parent = this.closest('.gene-item');
                var sequence = parent.dataset.sequence;
                navigator.clipboard.writeText(sequence)
                    .then(function() {
                        alert('Séquence copiée !');
                    });
            });
        }
    }
});
</script>

<?php include("includes/footer.php"); ?>