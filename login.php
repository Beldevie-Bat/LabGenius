<?php include("includes/header.php"); ?>

<div class="login">
    <div class="login-card">
        <div class="login-header">
            <i data-lucide="shield-check" class="login-icon"></i>
            <h1>Accès LabGenius</h1>
            <p>Authentification requise</p>
        </div>
        
        <form method="post" class="login-form">
            <div class="champ-groupe">
                <label class="champ-label">
                    <i data-lucide="user"></i> Identifiant
                </label>
                <input type="text" name="username" class="champ-adn" placeholder="admin" required>
            </div>

            <div class="champ-groupe">
                <label class="champ-label">
                    <i data-lucide="lock"></i> Mot de passe
                </label>
                <input type="password" name="password" class="champ-adn" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primaire btn-full">
                <i data-lucide="log-in"></i> Se connecter
            </button>
            
            <a href="index.php" class="btn-retour">← Retour à l'accueil</a>
        </form>
        
        <?php
        // Vérification des identifiants
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            if ($username === "admin" && $password === "labgenius") {
                echo "<div class='msg-success visible'>Accès autorisé ! Redirection...</div>";
                // Redirection après 1 seconde
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'index.php';
                    }, 1000);
                </script>";
            } else {
                echo "<div class='msg-erreur visible'>Identifiants incorrects</div>";
            }
        }
        ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>