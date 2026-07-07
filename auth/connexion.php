<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";
$success = "";
$emailValue = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES);

if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $password = $_POST["password"] ?? "";
    $emailValue = htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES);

    if (!$email || !$password) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_nom"] = $user["nom"];
            $_SESSION["is_admin"] = $user["is_admin"];
            
            if ($user["is_admin"]) {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
include "../includes/header.php";
?>

<section class="auth-section" style="padding: 120px 5%; min-height: 80vh; display: flex; justify-content: center; align-items: center;">
    <div class="auth-card" style="background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 20px; padding: 50px; width: 100%; max-width: 500px; box-shadow: 0 15px 40px rgba(0,0,0,0.4);">
        
        <h1 style="text-align: center; font-size: 35px; color: var(--gold); margin-bottom: 30px;">Connexion</h1>
        
        <?php if ($success): ?>
            <div style="background: rgba(16, 185, 129, 0.12); border-left: 4px solid #10b981; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="background: rgba(255,0,0,0.1); border-left: 4px solid red; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Email</label>
                <input type="email" name="email" value="<?php echo $emailValue; ?>" required placeholder="votre@email.com" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
            </div>
            
            <button type="submit" class="buy-btn" style="margin-top: 10px; width: 100%; font-size: 18px;">Se connecter</button>
        </form>
        
        <p style="text-align: center; margin-top: 25px; color: var(--text-muted);">
            Pas encore de compte ? <a href="inscription.php" style="color: var(--gold); text-decoration: none; font-weight: bold;">S'inscrire</a>
        </p>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
