<!DOCTYPE html>
<html lang="en">
  <head>
    <?php require "./views/components/head.php" ?>
  </head>
  <body>
    <main class="login">
      <div class="login-left"></div>
      <div class="login-right">
        <a href="/"
          ><img src="/public/assets/img/logo.jpg" alt="logo" class="logo"
        /></a>
        <p class="connection-text">Connexion</p>
        <form class="login-form">
          <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input
              type="email"
              name="email"
              id="email"
              placeholder="ADRESS EMAIL"
              required
            />
          </div>
          <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input
              type="password"
              name="password"
              id="password"
              placeholder="MOT DE PASSE"
              required
            />
          </div>
          <input type="submit" value="Se Connecter" id="submitBtn" />
        </form>
        <p class="new">
          Vous &ecirc;tes nouveau? <a href="/signup">S'inscrire</a>
        </p>
        <div class="login-bottom">
          <p>Retrouvez nous sur</p>
          <div class="login-social-icons">
            <i class="fa-brands fa-google"></i>
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>
