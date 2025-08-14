<!DOCTYPE html>
<html lang="en">
  <head>
    <?php require "./views/components/head.php"?>
  </head>
  <body>
    <main class="signup">
      <div class="signup-left">
        <a href="/"
          ><img src="public/assets/img/logo.jpg" alt="logo" class="logo"
        /></a>
        <div class="inscription-text">Inscription</div>
        <form class="signup-form">
          <div class="signup-form-group">
            <div class="input-group">
              <i class="fa-regular fa-user"></i>
              <input type="text" placeholder="PRENOM" required />
            </div>
            <div class="input-group">
              <i class="fa-regular fa-user"></i>
              <input type="text" placeholder="NOM" required />
            </div>
          </div>
          <div class="input-group">
            <i class="fa-regular fa-envelope"></i>
            <input type="email" required placeholder="ADRESS EMAIL" />
          </div>
          <div class="signup-form-group">
            <div class="input-group">
              <i class="fa-solid fa-phone"></i>
              <input type="tel" required placeholder="Tel" />
            </div>
            <div class="input-group">
              <i class="fa-solid fa-location-dot"></i>
              <input type="text" placeholder="Votre localisation" required />
            </div>
          </div>
          <input type="submit" value="S'inscrire" id="submitBtn" />
        </form>
        <p class="already">
          Vous avez d&eacute;ja un compte? <a href="/login">Connexion</a>
        </p>
        <div class="signup-bottom">
          <p>Retrouvez nous sur</p>
          <div class="signup-social-icons">
            <i class="fa-brands fa-google"></i>
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
          </div>
        </div>
      </div>
      <div class="signup-right"></div>
    </main>
  </body>
</html>
