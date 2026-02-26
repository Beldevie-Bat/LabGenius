<?php 


include("includes/header.php");
include("functions/dna_functions.php");
include("functions/favoris.php");

// Démarrer la session si pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialiser le carnet s'il n'existe pas
if (!isset($_SESSION['carnet'])) {
    $_SESSION['carnet'] = [];
}




$notes = $_SESSION['carnet'];
?>

<h1 class="page-titre">
    <i data-lucide="notebook"></i>
    Carnet de Laboratoire
</h1>

<?php echo $message; ?>

<div class="grille-2">
    
    <!-- Colonne gauche pour le formulaire d'ajout -->


    <section class="carte">
        <h2 class="section-titre">
            <i data-lucide="edit"></i>
            Nouvelle note
        </h2>
        
        <form method="post" class="champ-groupe">
            <input type="hidden" name="action" value="ajouter_note">
            
            <label class="champ-label">Titre de la note</label>
            <input type="text" name="titre" class="champ-adn" placeholder="Ex: Observation GFP" required>
            
            <label class="champ-label" style="margin-top:15px;">Contenu</label>
            <textarea name="contenu" class="champ-adn" rows="5" placeholder="Mes observations..." required></textarea>
            
            <button type="submit" class="btn btn-primaire" style="margin-top:15px; width:100%;">
                <i data-lucide="save"></i> Enregistrer la note
            </button>
        </form>
    </section>
    
    <!-- Colonne droite: Liste des notes -->
    <section class="carte">
        <h2 class="section-titre">
            <i data-lucide="clipboard-list"></i>
            Mes notes (<?php echo count($notes); ?>)
        </h2>
        
        <?php if (empty($notes)): ?>
            <div style="text-align:center; padding:40px; color:var(--couleur-muted);">
                <i data-lucide="notebook" style="width:48px; height:48px; opacity:0.3;"></i>
                <p>Aucune note pour le moment...</p>
            </div>
        <?php else: ?>
            <?php foreach ($notes as $index => $note): ?>
                <div style="border-bottom:1px solid var(--couleur-bordure); padding:15px 0;">
                    <div style="display:flex; justify-content:space-between; align-items:start;">
                        <div>
                            <h3 style="font-size:1.1rem;"><?php echo htmlspecialchars($note['titre']); ?></h3>
                            <p style="margin:8px 0; font-size:0.9rem; white-space:pre-line;">
                                <?php echo nl2br(htmlspecialchars($note['contenu'])); ?>
                            </p>
                            <small style="color:var(--couleur-muted);"><?php echo $note['date']; ?></small>
                        </div>
                        
                        <form method="post" onsubmit="return confirm('Supprimer cette note ?');">
                            <input type="hidden" name="action" value="supprimer_note">
                            <input type="hidden" name="index" value="<?php echo $index; ?>">
                            <button type="submit" class="btn-icone" title="Supprimer">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<?php include("includes/footer.php"); ?>