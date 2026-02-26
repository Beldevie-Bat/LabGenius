<?php 

include("includes/header.php"); 
?>


<h1 class="page-titre">
    <i data-lucide="flask-conical"></i>
    Machine de Synthèse
</h1>

<!-- Grille 2 colonnes: formulaire à gaucheetle rapport à droite -->
<div class="grille-2">

    
    <section class="carte">
        <h2 class="section-titre">
            <i data-lucide="settings"></i>
            Paramètres
        </h2>

        <!-- pour saisie -->
        <div class="champ-groupe">
            <label class="champ-label" for="inputSynth">
                Séquence à synthétiser
            </label>
            <input
                type="text"
                id="inputSynth"
                class="champ-adn"
                placeholder="Exemple: ATGCGT..."
                autocomplete="off"
            >
            
            <!-- les bases autorisées -->
            <span style="font-size:0.72rem; color:var(--couleur-muted); margin-top:4px; display:block;">
                Bases autorisées : A · T · G · C
            </span>

            <!-- Message d'erreur si séquence ne correspond ps -->
            <div class="msg-erreur" id="msgErrSynth">
                <i data-lucide="alert-circle"></i>
                Séquence invalide.
            </div>
        </div>

        <!-- l'ADN en petit carre  colorés  -->
        <div class="adn-affichage" id="adnBoiteSynth"
             style="min-height:44px; background:var(--couleur-fond); border:1.5px solid var(--couleur-bordure); border-radius:8px; padding:10px;">
            <!-- cette pzrti sera rempli par JavaScript -->
        </div>

        <!--  le Bouton pour lancer la synthèse -->
        <button class="btn btn-primaire" id="btnLancer"
                style="width:100%; justify-content:center; margin-top:1rem;">
            <i data-lucide="play"></i>
            Lancer la Synthèse
        </button>

        
        <div style="margin-top:1rem;">
            <!-- l'étape et le pourcentage -->
            <div class="progression-entete">
                <span id="progressEtape">En attente...</span>
                <span id="progressPct">0%</span>
            </div>
            
            <div class="progression-piste">
                <div class="progression-fill" id="progressFill"></div>
            </div>
        </div>
    </section>

    
    <section class="carte">
        <h2 class="section-titre">
            <i data-lucide="file-text"></i>
            Rapport de Synthèse
        </h2>

        <!-- Le rapport (eelle est cachee jusqu'à la fin de la synthèse) -->
        <div class="rapport-boite" id="rapportBoite">


            <!-- LSéquence complémentaire -->
            <div class="rapport-ligne">
                <span class="rapport-cle">Séquence</span>
                <span class="rapport-val" id="rapportSeq"
                      style="font-family:var(--police-mono); letter-spacing:2px;">—</span>
            </div>
            <!-- ensuite la Longueur -->
            <div class="rapport-ligne">
                <span class="rapport-cle">Longueur</span>
                <span class="rapport-val" id="rapportLen">—</span>
            </div>
            <!-- aptes laComplexité (% GC) -->
            <div class="rapport-ligne">
                <span class="rapport-cle">Complexité</span>
                <span class="rapport-val" id="rapportComplexite">—</span>
            </div>
            <!-- la  Taux de réussite  -->
            <div class="rapport-ligne">
                <span class="rapport-cle">Taux de réussite</span>
                <span class="rapport-val" id="rapportTaux">—</span>
            </div>



            <!-- et en fin la resulmtat -->
            <div class="rapport-ligne">
                <span class="rapport-cle">Résultat</span>
                <span class="rapport-val" id="rapportResultat">—</span>
            </div>
        </div>

        <!-- le message d'attente -->
        <p style="font-size:0.83rem; color:var(--couleur-muted);" id="msgAttenteRapport">
            Le rapport s'affichera ici après la synthèse.
        </p>
    </section>

</div>

<?php include("includes/footer.php"); ?>