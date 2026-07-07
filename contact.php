<?php include 'includes/header.php'; ?>

<section class="contact-section" style="padding: 100px 5%; min-height: 70vh;">
    
    <div class="shop-title">
        <h1>Contactez-nous</h1>
        <p>Nous sommes là pour répondre à toutes vos questions.</p>
    </div>

    <div style="display: flex; gap: 40px; flex-wrap: wrap;">
        
        <div style="flex: 1; background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); min-width: 300px;">
            <h2 style="color: var(--gold); margin-bottom: 30px; font-size: 28px;">Envoyez un message</h2>
            <form style="display: flex; flex-direction: column; gap: 20px;">
                <input type="text" placeholder="Votre Nom" required style="padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; width: 100%;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
                <input type="email" placeholder="Votre Email" required style="padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; width: 100%;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'">
                <textarea placeholder="Votre message..." rows="6" required style="padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none; width: 100%; resize: vertical;" onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--surface-border)'"></textarea>
                <button type="button" onclick="showToast('Message envoyé avec succès !')" class="buy-btn" style="width: 100%;">Envoyer le message</button>
            </form>
        </div>

        <div style="flex: 1; display: flex; flex-direction: column; gap: 30px; min-width: 300px;">
            
            <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--surface-border); border-radius: 20px; padding: 40px;">
                <h3 style="color: white; font-size: 24px; margin-bottom: 15px;"><i class="fa-solid fa-location-dot" style="margin-right: 10px; color: var(--gold);"></i> Notre Boutique</h3>
                <p style="color: var(--text-muted); font-size: 18px; line-height: 1.6;">
                    123 Avenue de l'Élégance<br>
                    Quartier des Affaires<br>
                    Dakar, Sénégal
                </p>
            </div>
            
            <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--surface-border); border-radius: 20px; padding: 40px;">
                <h3 style="color: white; font-size: 24px; margin-bottom: 15px;"><i class="fa-solid fa-phone" style="margin-right: 10px; color: var(--gold);"></i> Téléphone & Email</h3>
                <p style="color: var(--text-muted); font-size: 18px; line-height: 1.6;">
                    +221 77 123 45 67<br>
                    contact@aishastore.com
                </p>
            </div>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
