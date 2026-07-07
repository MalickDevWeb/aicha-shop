<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";
$nomValue = htmlspecialchars($_POST["nom"] ?? "", ENT_QUOTES);
$emailValue = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $password = $_POST["password"] ?? "";

    if (!$nom) {
        $error = "Le nom est requis.";
    } elseif (!$email) {
        $error = "Veuillez saisir une adresse email valide.";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cette adresse email est déjà utilisée.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (nom, email, password) VALUES (?, ?, ?)");
            $insert->execute([$nom, $email, $hash]);
            header("Location: connexion.php?registered=1");
            exit;
        }
    }
}
include "../includes/header.php";
?>

<section class="auth-section" style="padding: 120px 5%; min-height: 80vh; display: flex; justify-content: center; align-items: center;">
    <div class="auth-card" style="background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 20px; padding: 50px; width: 100%; max-width: 500px; box-shadow: 0 15px 40px rgba(0,0,0,0.4);">
        
        <h1 style="text-align: center; font-size: 35px; color: var(--gold); margin-bottom: 30px;">Inscription</h1>
        
        <?php if ($error): ?>
            <div style="background: rgba(255,0,0,0.1); border-left: 4px solid red; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;" onsubmit="return validerInscription()">
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Nom Complet</label>
                <input type="text" name="nom" id="nom" value="<?php echo $nomValue; ?>" required placeholder="Votre nom" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Email</label>
                <input type="email" name="email" id="email" value="<?php echo $emailValue; ?>" required placeholder="votre@email.com" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Mot de passe</label>
                <input type="password" name="password" id="password" required placeholder="••••••••" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
            </div>
            
            <button type="submit" class="buy-btn" style="margin-top: 10px; width: 100%; font-size: 18px;">Créer un compte</button>
        </form>
        
        <p style="text-align: center; margin-top: 25px; color: var(--text-muted);">
            Déjà un compte ? <a href="connexion.php" style="color: var(--gold); text-decoration: none; font-weight: bold;">Se connecter</a>
        </p>
    </div>
</section>

<script>
function validerInscription() {
    const pwd = document.getElementById("password").value;
    if (pwd.length < 8) {
        showToast("Le mot de passe doit contenir au moins 8 caractères.");
        return false;
    }
    return true;
}
</script>

<?php include "../includes/footer.php"; ?>
