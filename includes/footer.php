</main>

<section class="newsletter">
    <h2>Rejoignez le Club AISHA_STORE</h2>
    <p>Abonnez-vous pour recevoir nos offres exclusives et les dernières tendances mode.</p>
    <form class="newsletter-form" onsubmit="event.preventDefault(); showToast('Merci pour votre inscription !');">
        <input type="email" placeholder="Votre adresse email" required>
        <button type="submit">S'abonner</button>
    </form>
</section>
<footer>

  <div class="footer-content">
    <div class="footer-col">
      <h3>© 2026 AISHA_STORE</h3>
      <p></p>
    </div>
    
    <div class="footer-col">
      <h4>Contact</h4>
      <p><i class="fa-solid fa-mobile-screen" style="margin-right: 10px; color: var(--gold);"></i> +221 78 190 83 89</p>
      <p><i class="fa-regular fa-envelope" style="margin-right: 10px; color: var(--gold);"></i> contact@aisha-store.sn</p>
    </div>
    
    <div class="footer-col">
      <h4>Suivez-nous</h4>
      <div class="social">
        <a href="#">Instagram</a>
        <a href="#">Snapchat</a>
        <a href="#">TikTok</a>
      </div>
    </div>
  </div>
  
  <div class="footer-bottom">
    <p>L’univers de la mode masculine . Tous droits réservés.</p>
  </div>
</footer>

<div id="toast-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999; display: flex; flex-direction: column; gap: 15px;"></div>
<style>
.toast {
    background: rgba(15, 23, 42, 0.95);
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    border-left: 5px solid var(--gold);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    font-size: 16px;
    backdrop-filter: blur(10px);
    transform: translateX(120%);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}
.toast.show {
    transform: translateX(0);
    opacity: 1;
}
</style>
<script>
function showToast(message, redirectUrl = null) {
    const container = document.getElementById("toast-container");
    const toast = document.createElement("div");
    toast.className = "toast";
    toast.innerHTML = message;
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add("show");
    }, 10);
    
    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 400);
        if (redirectUrl) {
            window.location.href = redirectUrl;
        }
    }, 3000);
}
</script>
    <script src="/assets/js/main.js"></script>
</body>

</html>