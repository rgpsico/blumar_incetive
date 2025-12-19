<style>
/* ==================================
   BARRA DE LOGIN – IDÊNTICA À IMAGEM
   ================================== */

#login_barra {
  background: rgb(16 51 73 / 90%);
  width: 100%;
  position: fixed;
  bottom: 0;
  left: 0;
  z-index: 9999;
  padding: 18px 0;
  box-shadow: 0 -6px 30px rgba(0,0,0,0.5);
  backdrop-filter: blur(12px);
  font-family: Arial, Helvetica, sans-serif;
  height: auto;
}

#login_barra .container_login {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px 24px;
}

#login_barra .text_login {
  flex: 1 1 100%;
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
  justify-content: center;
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
  width: clamp(220px, 24vw, 320px);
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
  width: clamp(220px, 24vw, 320px);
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
  flex: 1 1 auto;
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

@media (max-width: 1100px) {
  #login_barra .container_login {
    padding: 0 24px;
    justify-content: center;
  }
  #login_barra .login-wrapper {
    margin-left: 0;
  }
  #login_barra .contact_us {
    width: 100%;
    text-align: center;
    white-space: normal;
  }
}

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

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.55);
  backdrop-filter: blur(3px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 20000;
  opacity: 0;
  pointer-events: none;
  transition: opacity .25s ease;
}

.modal-overlay.show {
  opacity: 1;
  pointer-events: auto;
}

.modal-box {
  background: #fff;
  width: 420px;
  max-width: 90%;
  padding: 30px 25px;
  border-radius: 10px;
  box-shadow: 0 10px 50px rgba(0,0,0,0.25);
  animation: modalZoom .25s ease;
  position: relative;
  color: #103349;
  font-family: Arial, sans-serif;
}

@keyframes modalZoom {
  from { transform: scale(0.85); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

.modal-close {
  position: absolute;
  top: 10px;
  right: 12px;
  font-size: 24px;
  background: none;
  border: none;
  cursor: pointer;
  color: #103349;
}

.modal-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 15px;
}

.modal-form input,
.modal-form textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #cfd8e2;
  border-radius: 6px;
  font-size: 14px;
  outline: none;
  resize: none;
}

.modal-form input:focus,
.modal-form textarea:focus {
  border-color: #e89127;
  box-shadow: 0 0 0 3px rgba(232,145,39,.2);
}

.modal-send {
  padding: 12px 0;
  background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%);
  border: none;
  color: #fff;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  margin-top: 10px;
  transition: .2s ease;
}

.modal-send:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255,107,53,.4);
}


</style>
<div id="contactModal" class="modal-overlay">
  <div class="modal-box">
    <button class="modal-close" id="closeContactModal">×</button>

    <h3>Fale Conosco</h3>
    <p>Preencha seus dados que entraremos em contato em breve!</p>

    <form id="contactForm" class="modal-form">
      <input type="text" id="nome" placeholder="Seu Nome" required>
      <input type="email" id="email" placeholder="Seu E-mail" required>
      <input type="tel" id="telefone" placeholder="Seu Telefone / WhatsApp (opcional)">

      <textarea id="mensagem" placeholder="Sua mensagem..." rows="5" required></textarea>

      <button type="submit" class="modal-send" id="btnEnviar">
        Enviar Mensagem
      </button>

      <div id="status" style="margin-top:15px; font-weight:bold; text-align:center;"></div>
    </form>
  </div>
</div>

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

          <a href="<?php echo BASE_URL; ?>/files_incentive/logout.php" class="btn-logout">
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
        <form action="https://www.blumar.com.br/files_incentive/autenticar.php" method="post" autocomplete="on">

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
    Non hai ancora una password?
    <a href="#" class="contactar" id="openContactModal">CONTATTACI</a>
  </p>

      </div>

    <?php endif; ?>

  </div>
</section>
<script>
// ABRIR E FECHAR O MODAL
document.getElementById("openContactModal")?.addEventListener("click", function(e) {
  e.preventDefault();
  document.getElementById("contactModal").classList.add("show");
});

document.getElementById("closeContactModal").addEventListener("click", () => {
  document.getElementById("contactModal").classList.remove("show");
  document.getElementById("status").innerHTML = "";
});

document.getElementById("contactModal").addEventListener("click", function(e) {
  if (e.target === this) {
    this.classList.remove("show");
    document.getElementById("status").innerHTML = "";
  }
});

// ENVIO DO E-MAIL
document.getElementById("contactForm").addEventListener("submit", async function(e) {
  e.preventDefault();

  const btn = document.getElementById("btnEnviar");
  const status = document.getElementById("status");

  btn.disabled = true;
  btn.textContent = "Enviando...";
  status.innerHTML = '<span style="color:#0066cc;">Enviando sua mensagem...</span>';

  const nome     = document.getElementById("nome").value.trim();
  const email    = document.getElementById("email").value.trim();
  const telefone = document.getElementById("telefone").value.trim();
  const mensagem = document.getElementById("mensagem").value.trim();

  // Monta o corpo do e-mail em HTML bonito
  const corpoEmail = `
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
      <h2 style="color: #1a5fb4;">Nova mensagem do site - Blumar Turismo</h2>
      <hr>
      <p><strong>Nome:</strong> ${nome}</p>
      <p><strong>E-mail:</strong> ${email}</p>
      ${telefone ? `<p><strong>Telefone/WhatsApp:</strong> ${telefone}</p>` : ''}
      <p><strong>Mensagem:</strong></p>
      <p style="background:#f8f9fa; padding:15px; border-radius:8px;">${mensagem.replace(/\n/g, '<br>')}</p>
      <hr>
      <small style="color:#666;">Enviado em ${new Date().toLocaleString('pt-BR')}</small>
    </div>
  `;

  try {
    const resposta = await fetch('https://www.blumar.com.br/client_area_2021/api/enviar_email.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        to: 'contato@blumar.com.br',                    // ← MUDE AQUI PARA O E-MAIL QUE VAI RECEBER (ou webmaster@blumar.com.br)
        subject: `Nova mensagem do site - ${nome}`,
        message: corpoEmail,
        from_name: 'Site Blumar Turismo'
      })
    });

    const resultado = await resposta.json();

    if (resultado.success) {
      status.innerHTML = '<span style="color:green;">Mensagem enviada com sucesso! Entraremos em contato em breve.</span>';
      this.reset();
    } else {
      status.innerHTML = `<span style="color:red;">Erro: ${resultado.error || 'Tente novamente'}</span>`;
    }
  } catch (erro) {
    status.innerHTML = '<span style="color:red;">Erro de conexão. Tente novamente.</span>';
    console.error(erro);
  } finally {
    btn.disabled = false;
    btn.textContent = "Enviar Mensagem";
  }
});
</script>
