<style>
    /* ==================================
   LOGIN BARRA - Estilização Moderna e Usável
   ================================== */

#login_barra {
  background: linear-gradient(135deg, rgba(16, 51, 73, 0.15) 0%, rgba(26, 77, 109, 0.15) 100%);
  width: 100%;
  position: fixed;
  bottom: 0;
  z-index: 99;
  padding: 1.2vw 0;
  box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(5px);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  opacity: 0.3;
}

/* Estado hover - barra acende */
#login_barra:hover {
  background: linear-gradient(135deg, #103349 0%, #1a4d6d 100%);
  box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
  opacity: 1;
  padding: 1.5vw 0;
}

#login_barra .container_login {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 2vw;
  transition: all 0.4s ease;
}

#login_barra form {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1vw;
  flex-wrap: wrap;
}

#login_barra form .text_login {
  color: #fff;
  font-size: clamp(12px, 0.9vw, 16px);
  margin: 0;
  width: 100%;
  text-align: center;
  font-weight: 300;
  letter-spacing: 0.5px;
  margin-bottom: 0.8vw;
  opacity: 0.7;
  transition: opacity 0.4s ease;
}

#login_barra:hover form .text_login {
  opacity: 1;
}

/* Melhora a visibilidade dos elementos no estado transparente */
#login_barra .input-wrapper,
#login_barra button,
#login_barra .logged-in-info {
  transition: all 0.4s ease;
  opacity: 0.8;
}

#login_barra:hover .input-wrapper,
#login_barra:hover button,
#login_barra:hover .logged-in-info {
  opacity: 1;
}

/* Opcional: adiciona um indicador visual sutil */
#login_barra::before {
  content: '';
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 3px;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 0 0 3px 3px;
  transition: all 0.4s ease;
}

#login_barra:hover::before {
  width: 100px;
  background: rgba(255, 255, 255, 0.6);
}
</style>
<section id="login_barra">
    <div class="container_login">
        <?php if (isset($_SESSION['user'])): ?>
            <!-- Usuário está logado -->
            <div class="logged-in-info">
                <p class="welcome-message">
                    <i class="fa fa-user-circle" aria-hidden="true"></i>
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['nome_user'] ?? 'User'); ?></strong>!
                </p>
                <div class="logged-actions">
                    <a href="https://www.blumar.com.br/client_area_2021/index.php" class="btn-admin">
                        <i class="fa fa-lock" aria-hidden="true"></i> Access Client Area
                    </a>
                    <a href="files_incentive/logout.php" class="btn-logout">
                        <i class="fa fa-sign-out" aria-hidden="true"></i> Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Formulário de login -->
            <form action="files_incentive/autenticar.php" method="post" autocomplete="on">
                <?php
                // Exibe mensagem de erro se houver
                if (isset($_SESSION['erro_login'])) {
                    echo '<div class="alert-error">' . htmlspecialchars($_SESSION['erro_login']) . '</div>';
                    unset($_SESSION['erro_login']);
                }
                ?>

                <p class="text_login">LOGIN HERE to our client privileged area to access our rates and other special information.</p>

                <div class="input-wrapper">
                    <i class="fa fa-user input-icon" aria-hidden="true"></i>
                    <input
                        type="text"
                        name="login"
                        id="login"
                        placeholder="Username"
                        aria-label="Username"
                        autocomplete="username"
                        required>
                </div>

                <div class="input-wrapper">
                    <i class="fa fa-lock input-icon" aria-hidden="true"></i>
                    <input
                        type="password"
                        name="pass"
                        id="pass"
                        placeholder="Password"
                        aria-label="Password"
                        autocomplete="current-password"
                        required>
                </div>

                <button class="login" type="submit" aria-label="Login to client area">
                    <i class="fa fa-sign-in" aria-hidden="true"></i> Login
                </button>

                <p class="contact_us">Don't have a password yet? <a href="#contact">CONTACT US</a></p>
            </form>
        <?php endif; ?>
    </div>
</section>