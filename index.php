<?php 
include("includes/header.php");
include("functions/favoris.php");
include("functions/dna_functions.php");

$nb_favoris = compter_favoris();
$nb_sequences = count(recuperer_historique());

// Ailrécupère la dernière séquence pour l'afficher
$derniere_seq = recuperer_derniere_sequence();
?>

<section class="hero-lab">
    <!-- L'image en arriere -->
    <div class="hero-overlay-image"></div>
    
    <!-- Le contenu texte par-dessus l'image -->
    <div class="hero-content">
        <h1 class="hero-titre">
            🧬 LabGenius
        </h1>
        <p class="hero-sous-titre">
            Exploration génomique et synthèse moléculaire
        </p>
    </div>
</section>

<section>
    <div class="grille-4"> <!-- Grille de 4 colonnes -->

        <!--les F Séquences stockées -->
        <article class="stat-carte cyan">
            <i data-lucide="database"></i>
            <span class="stat-label">Séquences stockées</span>
            <span class="stat-nombre"><?php echo $nb_sequences; ?></span> <!-- Dynamique -->
        </article>

        <!-- la Synthèses réussies -->
        <article class="stat-carte jaune">
            <i data-lucide="flask-conical"></i>
            <span class="stat-label">Synthèses réussies</span>
            <span class="stat-nombre">12</span> <!-- À rendre dynamique plus tard -->
        </article>

        <!--  les Mutations -->
        <article class="stat-carte vert">
            <i data-lucide="activity"></i>
            <span class="stat-label">Mutations effectuées</span>
            <span class="stat-nombre">8</span> <!-- À rendre dynamique plus tard -->
        </article>

        <!-- lesFavoris -->
        <article class="stat-carte rose">
            <i data-lucide="star"></i>
            <span class="stat-label">Favoris</span>
            <span class="stat-nombre"><?php echo $nb_favoris; ?></span> <!-- Dynamique -->
        </article>

    </div>
</section>

<!--  le journalbiblio-->
<section class="carte">
    <h2 class="section-titre">
        <i data-lucide="clipboard-list"></i>
        Journal du Laboratoire
    </h2>

    <ul class="journal-liste">
        <li class="journal-entree">
            <i data-lucide="clock"></i>
            <div>
                <div class="journal-meta">
                    <span class="journal-date">2026-02-25</span>
                    <span class="journal-tag analyse">Analyse BRCA1</span>
                </div>
                <p class="journal-texte">Séquence BRCA1 analysée — taux GC de 42%.</p>
            </div>
        </li>
        <li class="journal-entree">
            <i data-lucide="clock"></i>
            <div>
                <div class="journal-meta">
                    <span class="journal-date">2026-02-24</span>
                    <span class="journal-tag mutation">Mutation TP53</span>
                </div>
                <p class="journal-texte">Mutation à la position 7.</p>
            </div>
        </li>
        <li class="journal-entree">
            <i data-lucide="clock"></i>
            <div>
                <div class="journal-meta">
                    <span class="journal-date">2026-02-23</span>
                    <span class="journal-tag synthese">Synthèse MYC</span>
                </div>
                <p class="journal-texte">Synthèse réussie ! Taux de succès : 88%.</p>
            </div>
        </li>
    </ul>
</section>

<section class="carte">
    <div class="derniere-sequence">
        <h3 class="section-titre">
            <i data-lucide="microscope"></i> 
            Analyse du dernier échantillon
        </h3>
        
        <!-- le js va tout afficher -->
        <div class="adn-affichage" id="adnDashboard">
            <?php if (!empty($derniere_seq)): ?>
                <!-- Si une dernière séquence existe on le verra ici -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (typeof afficherADN === 'function') {
                            afficherADN('<?php echo $derniere_seq; ?>', 'adnDashboard');
                        }
                    });
                </script>
            <?php else: ?>
                <p class="placeholder-text">Aucune séquence en cours...</p>
            <?php endif; ?>
        </div>

        <!-- Bouton pour aller au séquenceur -->
        <div class="btn-rangee">
            <a href="sequenceur.php" class="btn btn-primaire">
                <i data-lucide="external-link"></i> 
                Ouvrir le Séquenceur
            </a>
        </div>
    </div>
</section>

<div class="page">
    <div class="hero-dark">
        <h1>
            <i data-lucide="terminal"></i> 
            Terminal LabGenius 
            <span class="blink">_</span>
        </h1>
        <p>Système de séquençage actif - Prêt pour l'analyse</p>
    </div>

    <!-- une grill dans le dahs comme un terminal -->
    <div class="grille-4">
        <div class="stat-carte">
            <i data-lucide="database" class="icon-neon-blue"></i>
            <div>
                <span class="stat-label">Séquences</span>
                <span class="stat-nombre">128</span>
            </div>
        </div>
        <div class="stat-carte">
            <i data-lucide="zap" class="icon-neon-green"></i>
            <div>
                <span class="stat-label">Stabilité</span>
                <span class="stat-nombre">99.2%</span>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>