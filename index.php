<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HomePlate</title>
  <link rel="stylesheet" href="assets/css/styles.css"/>
</head>
<body>

  <header class="navbar">
    <div class="logo">
      <a href="index.php"><img src="assets/img/logo.png" alt="Logo"/></a>
    </div>
    <div class="search-bar">
      <input type="text" placeholder="Search..."/>
    </div>
    <div class="auth-buttons">
      <a href="login.php"><button class="btn-outline">Login</button></a>
      <a href="register.php"><button class="btn-filled">Signup</button></a>
    </div>
  </header>

  <section class="hero">
    <div class="hero-image">
      <img src="assets/img/hero.png" alt="Hero"/>
    </div>
    <div class="hero-content">
      <h1>Real foods.<br/>Real homes.<br/>Real close.</h1>
      <p>
        Discover homemade meals from talented cooks in your<br/>
        neighborhood. Order authentic home-cooked food delivered<br/>
        to your door.
      </p>
      <div class="hero-buttons">
        <button class="btn-dark" onclick="window.location.href='customer/meals.php'">Browse meals</button>
        <button class="btn-light" onclick="window.location.href='cook/register.php'">Become a cook</button>
      </div>
    </div>
  </section>

  <section class="how-it-works">
    <img src="assets/img/hero2.png" alt="Background"/>
    <div class="overlay">
      <h3>How it works</h3>
      <h2>We Picked Best<br/>Local Chefs</h2>
      <p>
        Our team finds the finest local cooks to deliver quality, homemade meals<br/>
        packed with flavor and freshness.
      </p>
    </div>
  </section>

  <section class="feedback">
    <h2>Feedback For Our Chefs</h2>
    <div class="cards">
      <div class="card">
        <div class="chef-profile">
          <img src="assets/img/user.png" alt="User"/>
          <div class="chef-info">
            Chef J.Karu<br/>
            <span>⭐ 4.8 • 1000+ orders</span>
          </div>
        </div>
        <p class="feedback-text">
          I will DEFINITELY keep my subscriptions. The food tastes like it came directly from a mother's kitchen. AMAZING!
        </p>
        <div class="customer-name">Buddika</div>
      </div>
      <div class="card">
        <div class="chef-profile">
          <img src="assets/img/user.png" alt="User"/>
          <div class="chef-info">
            Chef M.Silva<br/>
            <span>⭐ 4.9 • 800+ orders</span>
          </div>
        </div>
        <p class="feedback-text">
          The authentic Sri Lankan flavors remind me of my grandmother's cooking. Fresh ingredients and perfect spices every time!
        </p>
        <div class="customer-name">Amara</div>
      </div>
      <div class="card">
        <div class="chef-profile">
          <img src="assets/img/user.png" alt="User"/>
          <div class="chef-info">
            Chef R.Fernando<br/>
            <span>⭐ 4.7 • 1200+ orders</span>
          </div>
        </div>
        <p class="feedback-text">
          Quick delivery and meals that taste like home. The variety of dishes keeps me coming back for more. Highly recommended!
        </p>
        <div class="customer-name">Kasun</div>
      </div>
    </div>

    <div class="cta">
      <h2>Making every meal feel like home.</h2>
      <p>
        Every plate we serve is a warm hug in the form of food with locally sourced ingredients and recipes<br/>
        crafted with care. We bring the comforting flavors of home to your table.
      </p>
      <div class="cta-buttons">
        <button class="btn-dark" onclick="window.location.href='customer/meals.php'">Browse meals</button>
        <button class="btn-green" onclick="window.location.href='cook/register.php'">Become a cook</button>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-logo">
        <img src="assets/img/logo_black.png" alt="Logo"/>
      </div>
      <div class="footer-links">
        <ul>
          <li><a href="help.php">Get help</a></li>
          <li><a href="cook/register.php">Become a cook</a></li>
          <li><a href="delivery/register.php">Sign up to deliver</a></li>
        </ul>
      </div>
      <div class="footer-links">
        <ul>
          <li><a href="about.php">About us</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="terms.php">Terms & Conditions</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-note">&copy; 2025 HomePlate, All rights reserved</div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>