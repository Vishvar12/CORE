<?php 
require('config/settings.php');

// --- 1. TRAITEMENT DU FORMULAIRE (AJOUT EN BDD) ---
// On vérifie si le formulaire a été envoyé [cite: 30]
if (!empty($_POST)) {
    // On récupère et on nettoie les données
    $name = $_POST['name'] ?? '';
    $product = $_POST['product'] ?? '';
    $message = $_POST['message'] ?? '';
    $rating = $_POST['rating'] ?? 5;

    if (!empty($name) && !empty($message)) {
        // Requête préparée pour éviter les injections SQL [cite: 28, 32]
        $insert = $sql->prepare('INSERT INTO reviews (name, product, message, rating) VALUES (:n, :p, :m, :r)');
        $insert->execute([
            ':n' => $name,
            ':p' => $product,
            ':m' => $message,
            ':r' => $rating
        ]);
        
        // Redirection pour éviter de renvoyer le formulaire en rafraîchissant la page
        header('Location: index.php#reviews');
        exit();
    }
}

// --- 2. RÉCUPÉRATION DES AVIS (AFFICHAGE DEPUIS BDD) ---
// On récupère tous les avis triés par date décroissante [cite: 31]
$query = $sql->query('SELECT * FROM reviews ORDER BY created_at DESC');
$reviews_from_db = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CORE - The Power of Taste</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
</head>
<body>

<div class="toast" id="toast"></div>

<!-- CART OVERLAY -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

<!-- CART DRAWER -->
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-head">
    <h3>🛒 Panier <span class="cart-head-badge" id="cartHeadBadge">0 article</span></h3>
    <button class="cart-close" onclick="toggleCart()">✕</button>
  </div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-footer" id="cartFooter" style="display:none">
    <!-- Coupon -->
    <div id="couponSection">
      <div class="coupon-row">
        <input class="coupon-input" id="couponInput" placeholder="Code promo" />
        <button class="coupon-btn" onclick="applyCoupon()">Appliquer</button>
      </div>
    </div>
    <!-- Summary -->
    <div class="cart-summary" id="cartSummary"></div>
    <!-- Total -->
    <div class="summary-total">
      <span class="summary-total-label">Total TTC</span>
      <span class="summary-total-amount" id="cartTotalAmount">0.00€</span>
    </div>
    <button class="checkout-btn" onclick="showToast('🚀 Paiement à connecter au backend !')">Commander →</button>
    <div class="checkout-secure">🔒 Paiement 100% sécurisé · Livraison offerte</div>
  </div>
</div>

<nav class="nav" id="navbar">
  <a href="#home" class="logo"><img src="img/logo.png" alt="CORE" class="logo-img"></a>
  <ul class="nav-links">
    <li><a href="#about">Histoire</a></li>
    <li><a href="#products">Boutique</a></li>
    <li><a href="#impact">Impact</a></li>
    <li><a href="#reviews">Avis</a></li>
  </ul>
  <button class="cart-btn" onclick="toggleCart()">
    🛒 Panier
    <span class="cart-count" id="cartCount">0</span>
  </button>
</nav>

<header class="hero" id="home">
  <video class="hero-video" autoplay muted loop playsinline>
    <source src="img/video.mp4" type="video/mp4">
  </video>
  <div class="hero-video-overlay"></div>
  <div class="hero-content">
    <div class="hero-label">Upcycling Alimentaire · Innovation</div>
    <h1>THE HEART OF WASTE,<br><span class="accent">THE POWER OF TASTE.</span></h1>
    <p>L'upcycling alimentaire propulsé par l'innovation technique. Rien ne se perd, tout s'optimise.</p>
    <div class="hero-btns">
      <a href="#products" class="btn-primary">Découvrir nos produits</a>
      <a href="#about" class="btn-secondary">Notre histoire</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num" id="stat1">0</div>
        <div class="stat-label">Tonnes sauvées</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" id="stat2">0</div>
        <div class="stat-label">Clients satisfaits</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" id="stat3">0</div>
        <div class="stat-label">Produits upcyclés</div>
      </div>
    </div>
  </div>
</header>

<!-- ABOUT -->
<section class="section" id="about">
  <div class="container">
    <div class="fade-in">
      <div class="section-tag">Notre Mission</div>
      <div class="section-title">L'Essence de <span class="accent">CORE</span></div>
      <p class="section-subtitle">Du déchet à l'exception, voici notre philosophie.</p>
    </div>
    <div class="about-grid">
      <div class="about-text fade-in">
        <p>En botanique, le <strong>core</strong> est le cœur du fruit, la partie la plus souvent jetée. En informatique, c'est le cœur du processeur, là où tout se décide.</p>
        <p>Nous fusionnons ces deux mondes. Nous récupérons les pépins, les peaux et les fruits déclassés pour créer des produits d'exception. Chaque gramme compte, rien ne se perd.</p>
        <p>Notre technologie d'upcycling transforme ce que l'industrie considère comme des déchets en aliments à haute valeur nutritionnelle.</p>
      </div>
      <div class="about-visual fade-in">
        <div class="about-visual-icon">🌿</div>
        <h3 style="font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:1px;margin-bottom:20px">Notre Procédé</h3>
        <div class="process-steps">
          <div class="step">
            <div class="step-num">1</div>
            <div>
              <div class="step-text">Collecte des Fruits Déclassés</div>
              <div class="step-sub">Partenariats avec les producteurs locaux</div>
            </div>
          </div>
          <div class="step">
            <div class="step-num">2</div>
            <div>
              <div class="step-text">Transformation Technique</div>
              <div class="step-sub">Séchage, extraction, déshydratation</div>
            </div>
          </div>
          <div class="step">
            <div class="step-num">3</div>
            <div>
              <div class="step-text">Produit d'Exception</div>
              <div class="step-sub">100% naturel, zéro additifs</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section products-bg" id="products">
  <div class="container">
    <div class="fade-in">
      <div class="section-tag">La Boutique</div>
      <div class="section-title" style="color:var(--pearl)">Nos <span class="accent">Créations</span></div>
    </div>
    <div class="product-grid" id="productGrid">
        </div>
  </div>
</section>

<!-- IMPACT CALCULATOR -->
<section class="section" id="impact">
  <div class="container">
    <div class="fade-in" style="text-align:center">
      <div class="section-tag">Calculateur d'Impact</div>
      <div class="section-title">Votre <span class="accent">Contribution</span></div>
      <p class="section-subtitle" style="margin:0 auto">Chaque snack compte. Visualisez votre impact réel.</p>
    </div>
    <div class="calc-wrapper fade-in">
      <div class="snack-controls">
        <button class="qty-btn" onclick="changeQty(-1)">−</button>
        <div class="qty-display" id="qtyDisplay">0</div>
        <button class="qty-btn" onclick="changeQty(1)">+</button>
      </div>
      <p style="color:rgba(255,250,221,.5);font-size:.8rem;margin-bottom:24px">snacks CORE / semaine</p>
      <div class="impact-result">
        <div class="result-grid">
          <div class="result-item">
            <div class="result-num" id="wasteSaved" style="color:var(--radiate)">0g</div>
            <div class="result-unit">Déchets évités</div>
          </div>
          <div class="result-item">
            <div class="result-num" id="co2Saved" style="color:var(--gleam)">0g</div>
            <div class="result-unit">CO₂ économisé</div>
          </div>
          <div class="result-item">
            <div class="result-num" id="waterSaved" style="color:#5DCAA5">0L</div>
            <div class="result-unit">Eau préservée</div>
          </div>
        </div>
        <div class="impact-bar" style="margin-top:24px">
          <div class="impact-bar-fill" id="impactBar"></div>
        </div>
        <p style="color:rgba(255,250,221,.35);font-size:.7rem;margin-top:10px;text-align:left">Sur une échelle de 1000g sauvés / semaine</p>
      </div>
    </div>
  </div>
</section>


<section class="section reviews-section" id="reviews">
  <div class="container">
    <div class="fade-in" style="text-align:center">
      <div class="section-tag">Communauté</div>
      <div class="section-title">La Famille <span class="accent">CORE</span></div>
    </div>
    <div class="review-grid">
      <?php foreach($reviews_from_db as $review): ?>
        <div class="review-card">
          <div class="review-stars" style="color:#ED7A13;">
              <?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?>
          </div>
          <div class="review-text">"<?= h($review['message']) ?>"</div>
          <div class="review-author">
            <div class="review-avatar"><?= strtoupper(substr($review['name'], 0, 2)) ?></div>
            <div>
              <div class="review-name"><?= h($review['name']) ?></div>
              <div class="review-date">
                <?= h($review['product']) ?> · 
                <?= date('d/m/Y', strtotime($review['created_at'] ?? 'now')) ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="form-section">
  <div class="form-wrapper fade-in">
    <h3>Partagez votre expérience</h3>
    <form method="POST" action="index.php#reviews">
        <input type="hidden" name="rating" id="ratingInput" value="5">
        
        <div style="margin-bottom:16px">
          <label>Votre note</label>
          <div class="rating-stars" id="ratingStars">
            <span class="star active" onclick="setRating(1)">★</span>
            <span class="star active" onclick="setRating(2)">★</span>
            <span class="star active" onclick="setRating(3)">★</span>
            <span class="star active" onclick="setRating(4)">★</span>
            <span class="star active" onclick="setRating(5)">★</span>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="name" required placeholder="Marie">
          </div>
          <div class="form-group">
            <label>Produit</label>
            <select name="product">
              <option value="Cuirs de Fruits">Cuirs de Fruits</option>
              <option value="Infusion Cascara">Infusion Cascara</option>
              <option value="Granola Upcyclé">Granola Upcyclé</option>
            </select>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:24px">
          <label>Votre avis</label>
          <textarea name="message" required placeholder="Votre message..."></textarea>
        </div>
        <button type="submit" class="submit-btn">Publier mon avis ✓</button>
    </form>
  </div>
</div>

<footer>
  <div class="footer-logo">CORE<span>.</span></div>
  <p>© 2026 CORE — Projet de Partiels B1 MDS</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>