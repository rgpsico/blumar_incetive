<template>
  <div>
    <section id="login_barra">
      <div class="container_login">
        <div v-if="isAuthenticated" class="logged-in-wrapper">
          <p class="welcome-text">
            Welcome, <strong class="username">{{ userName }}</strong>
          </p>
          <div class="logged-buttons">
            <a href="https://www.blumar.com.br/client_area_2021/index.php" class="btn-client-area">
              <i class="fa fa-user" aria-hidden="true"></i>
              Client Area
            </a>
            <a :href="assetUrl('files_incentive/logout.php')" class="btn-logout">
              <i class="fa fa-sign-out" aria-hidden="true"></i>
              Logout
            </a>
          </div>
        </div>

        <div v-else>
          <p class="text_login">
            LOGIN HERE to our client privileged area to access our rates and other special information.
          </p>

          <div class="login-wrapper">
            <form :action="assetUrl('files_incentive/autenticar.php')" method="post" autocomplete="on">
              <div class="input-wrapper">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input type="text" name="login" placeholder="Username" required autocomplete="username" />
              </div>

              <div class="input-wrapper password-wrapper">
                <i class="fa fa-lock" aria-hidden="true"></i>
                <input type="password" name="pass" placeholder="Password" required autocomplete="current-password" />
              </div>

              <button type="submit" class="login">
                <i class="fa fa-sign-in" aria-hidden="true"></i>
                Login
              </button>
            </form>

            <p class="contact_us">
              Non hai ancora una password?
              <a href="#" class="contactar" @click.prevent="showContactModal = true">CONTATTACI</a>
            </p>
          </div>
        </div>
      </div>
    </section>

    <div class="modal-overlay" v-if="showContactModal" @click="closeModal">
      <div class="modal-box" @click.stop>
        <button class="modal-close" @click="closeModal">&times;</button>
        <h3>Fale Conosco</h3>
        <p>Preencha seus dados que entraremos em contato em breve!</p>

        <form class="modal-form" @submit.prevent="submitContact">
          <input v-model.trim="contact.name" type="text" placeholder="Seu Nome" required />
          <input v-model.trim="contact.email" type="email" placeholder="Seu E-mail" required />
          <input v-model.trim="contact.phone" type="tel" placeholder="Seu Telefone / WhatsApp (opcional)" />
          <textarea v-model.trim="contact.message" placeholder="Sua mensagem..." rows="5" required></textarea>

          <button type="submit" class="modal-send" :disabled="sending">
            {{ sending ? "Enviando..." : "Enviar Mensagem" }}
          </button>

          <div class="modal-status" v-if="statusMessage">{{ statusMessage }}</div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "LoginBar",
  data() {
    return {
      isAuthenticated: window.__AUTH__ === true,
      userName: window.__USER_NAME__ || "User",
      showContactModal: false,
      sending: false,
      statusMessage: "",
      contact: {
        name: "",
        email: "",
        phone: "",
        message: ""
      }
    };
  },
  methods: {
    assetUrl(path) {
      const base = (this.$baseUrl || "").replace(/\/+$/, "");
      const cleanPath = String(path || "").replace(/^\/+/, "");
      if (base) {
        return `${base}/${cleanPath}`;
      }
      return `/${cleanPath}`;
    },
    closeModal() {
      this.showContactModal = false;
      this.statusMessage = "";
    },
    async submitContact() {
      this.sending = true;
      this.statusMessage = "Enviando sua mensagem...";

      const body = new URLSearchParams({
        to: "contato@blumar.com.br",
        subject: `Nova mensagem do site - ${this.contact.name}`,
        message: this.buildMessage(),
        from_name: "Site Blumar Turismo"
      });

      try {
        const response = await fetch(process.env.VUE_APP_CONTACT_API_URL, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body
        });

        const result = await response.json();
        if (result && result.success) {
          this.statusMessage = "Mensagem enviada com sucesso!";
          this.contact = { name: "", email: "", phone: "", message: "" };
        } else {
          this.statusMessage = "Erro ao enviar. Tente novamente.";
        }
      } catch (error) {
        this.statusMessage = "Erro de conexao. Tente novamente.";
      } finally {
        this.sending = false;
      }
    },
    buildMessage() {
      const { name, email, phone, message } = this.contact;
      return `
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
          <h2 style="color: #1a5fb4;">Nova mensagem do site - Blumar Turismo</h2>
          <hr>
          <p><strong>Nome:</strong> ${name}</p>
          <p><strong>E-mail:</strong> ${email}</p>
          ${phone ? `<p><strong>Telefone/WhatsApp:</strong> ${phone}</p>` : ""}
          <p><strong>Mensagem:</strong></p>
          <p style="background:#f8f9fa; padding:15px; border-radius:8px;">${message.replace(/\n/g, "<br>")}</p>
          <hr>
          <small style="color:#666;">Enviado em ${new Date().toLocaleString("pt-BR")}</small>
        </div>
      `;
    }
  }
};
</script>

<style>
#login_barra {
  background: rgba(16, 51, 73, 0.9);
  width: 100%;
  position: fixed;
  bottom: 0;
  left: 0;
  z-index: 9999;
  padding: 18px 0;
  box-shadow: 0 -6px 30px rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(12px);
  font-family: Arial, Helvetica, sans-serif;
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
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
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

#login_barra .logged-in-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 30px;
  flex-wrap: wrap;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.75);
  z-index: 10001;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-box {
  background: #fff;
  width: 90%;
  max-width: 480px;
  border-radius: 12px;
  padding: 30px;
  position: relative;
}

.modal-close {
  position: absolute;
  top: 12px;
  right: 16px;
  font-size: 24px;
  border: none;
  background: none;
  cursor: pointer;
}

.modal-form input,
.modal-form textarea {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
}

.modal-send {
  background: #003087;
  color: #fff;
  border: none;
  padding: 12px 20px;
  border-radius: 6px;
  width: 100%;
  cursor: pointer;
}

.modal-status {
  margin-top: 12px;
  text-align: center;
}
</style>
