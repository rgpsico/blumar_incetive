<style>
/* ==================================
   BARRA DE LOGIN – IDÊNTICA À IMAGEM
   ================================== */

#login_barra {
  background: rgba(13, 31, 45, 0.70);
  width: 100%;
  position: fixed;
  bottom: 0;
  left: 0;
  z-index: 9999;
  padding: 18px 0;
  box-shadow: 0 -6px 30px rgba(0,0,0,0.5);
  backdrop-filter: blur(12px);
  font-family: Arial, Helvetica, sans-serif;
  height: 70px;
}

#login_barra .container_login {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 15px 40px;
}

#login_barra .text_login {
  width: 10%;
  flex: 0 0 100%;
  text-align: center;
  color: #ffffff;
  font-size: 11.5px;
  font-weight: 400;
  letter-spacing: 0.4px;
  margin: 0 0 8px 0;
  opacity: 0.95;
}

/* ==================================
   FORMULÁRIO DE LOGIN (NÃO LOGADO)
   ================================== */

#login_barra .login-wrapper {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  width: 100%;
  margin-left: 25%;
}

#login_barra .input-wrapper {
  position: relative;
}

#login_barra .input-wrapper i {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #999;
  font-size: 13px;
  pointer-events: none;
}

#login_barra input {
  width: 300px;
  height: 36px;
  background: #fff;
  border: none;
  border-radius: 4px;
  padding: 0 12px 0 38px;
  font-size: 12px;
  outline: none;
  transition: box-shadow 0.3s;
}

#login_barra input:focus {
  box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.4);
}

#login_barra input::placeholder {
  color: #aaa;
}

#login_barra .input-wrapper.password-wrapper {
  width: 37.2%;
}

#login_barra button.login {
  height: 36px;
  background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%);
  color: white;
  border: none;
  border-radius: 4px;
  padding: 0 38px;
  font-size: 12px;
  font-weight: bold;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(255,107,53,0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: all 0.3s;
}

#login_barra button.login:hover {
  background: linear-gradient(135deg, #ff9f5a 0%, #ff8040 100%);
  box-shadow: 0 6px 20px rgba(255,107,53,0.5);
  transform: translateY(-2px);
}

#login_barra .contact_us {
  color: #ffffff;
  font-size: 11.5px;
  margin: 0;
  white-space: nowrap;
  opacity: 0.9;
  width: 10%;
  float: left;
}

#login_barra .contact_us a {
  color: #ff8c42;
  text-decoration: none;
  font-weight: bold;
}

#login_barra .contact_us a:hover {
  color: #ffad6a;
  text-decoration: underline;
}

/* ==================================
   ESTADO LOGADO
   ================================== */

#login_barra .logged-in-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 30px;
  flex-wrap: wrap;
}

#login_barra .welcome-text {
  color: #fff;
  font-size: 14px;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

#login_barra .username {
  color: #ff8c42;
  font-weight: bold;
}

#login_barra .logged-buttons {
  display: flex;
  gap: 12px;
  align-items: center;
}

#login_barra .btn-client-area,
#login_barra .btn-logout {
  height: 36px;
  border: none;
  border-radius: 4px;
  padding: 0 24px;
  font-size: 12px;
  font-weight: bold;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: all 0.3s;
  text-decoration: none;
}

#login_barra .btn-client-area {
  background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%);
  color: white;
  box-shadow: 0 4px 15px rgba(255,107,53,0.4);
}

#login_barra .btn-client-area:hover {
  background: linear-gradient(135deg, #ff9f5a 0%, #ff8040 100%);
  box-shadow: 0 6px 20px rgba(255,107,53,0.5);
  transform: translateY(-2px);
}

#login_barra .btn-logout {
  background: rgba(255, 255, 255, 0.1);
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

#login_barra .btn-logout:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: rgba(255, 255, 255, 0.5);
  transform: translateY(-2px);
}

/* ==================================
   MENSAGEM DE ERRO
   ================================== */

.alert-error {
  background: rgba(255,82,82,0.95);
  color: white;
  padding: 10px 20px;
  margin-bottom: 12px;
  border-radius: 4px;
  font-size: 12px;
  text-align: center;
  flex: 1 1 100%;
  max-width: 600px;
}

/* ==================================
   RESPONSIVO
   ================================== */

@media (max-width: 768px) {
  #login_barra .container_login { 
    padding: 0 20px; 
  }
  
  #login_barra .login-wrapper {
    order: 2;
    width: 100%;
    justify-content: center;
    margin-left: 0;
  }
  
  #login_barra input,
  #login_barra button.login {
    width: 100%;
    max-width: 300px;
  }
  
  #login_barra .input-wrapper.password-wrapper {
    width: 100%;
  }
  
  #login_barra .contact_us {
    order: 3;
    text-align: center;
    width: 100%;
    white-space: normal;
    float: none;
  }
  
  /* Estado logado - mobile */
  #login_barra .logged-in-wrapper {
    flex-direction: column;
    gap: 15px;
  }
  
  #login_barra .logged-buttons {
    width: 100%;
    justify-content: center;
  }
  
  #login_barra .btn-client-area,
  #login_barra .btn-logout {
    flex: 1;
    max-width: 150px;
  }
}

#login_barra .text_login {
    margin-bottom: 0; /* reduz o espaço */
}

#login_barra .login-wrapper {
    margin-top: 0; /* remove o espaço empurrando para baixo */
}

</style>

<!-- BARRA DE LOGIN -->
<section id="login_barra">
  <div class="container_login">

    <?php if (isset($_SESSION['user'])): ?>

      <!-- ==========================
           BARRA QUANDO ESTÁ LOGADO
           ========================== -->
      <div class="logged-in-wrapper">
        <p class="welcome-text">
          Welcome,
          <strong class="username">
            <?php echo htmlspecialchars($_SESSION['nome_user'] ?? 'User'); ?>
          </strong>
        </p>

        <div class="logged-buttons">
          <a href="https://www.blumar.com.br/client_area_2021/index.php" class="btn-client-area">
            <i class="fa fa-user" aria-hidden="true"></i>
            Client Area
          </a>

          <a href="files_incentive/logout.php" class="btn-logout">
            <i class="fa fa-sign-out" aria-hidden="true"></i>
            Logout
          </a>
        </div>
      </div>

    <?php else: ?>

      <!-- ==========================
           FORMULÁRIO DE LOGIN
           ========================== -->
      <p class="text_login">
        LOGIN HERE to our client privileged area to access our rates and other special information.
      </p>

      <?php
      if (isset($_SESSION['erro_login'])) {
        echo '<div class="alert-error">' . htmlspecialchars($_SESSION['erro_login']) . '</div>';
        unset($_SESSION['erro_login']);
      }
      ?>

      <div class="login-wrapper">
        <form action="files_incentive/autenticar.php" method="post" autocomplete="on">

          <div class="input-wrapper">
            <i class="fa fa-user" aria-hidden="true"></i>
            <input type="text" name="login" placeholder="Username" required autocomplete="username">
          </div>

          <div class="input-wrapper password-wrapper">
            <i class="fa fa-lock" aria-hidden="true"></i>
            <input type="password" name="pass" placeholder="Password" required autocomplete="current-password">
          </div>

          <button type="submit" class="login">
            <i class="fa fa-sign-in" aria-hidden="true"></i>
            Login
          </button>
        </form>

        <p class="contact_us">
          Non hai ancora una password? <a href="#contact">CONTATTACI</a>
        </p>
      </div>

    <?php endif; ?>

  </div>
</section>