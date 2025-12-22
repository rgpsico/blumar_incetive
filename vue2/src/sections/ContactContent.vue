<template>
  <section id="contact_section">
    <div class="contact_header">
      <h2>
        DMC & INCOMING TOUR OPERATOR
        <span>40 years in business...</span>
      </h2>
      <p>
        with over <strong>40 years of business</strong> experience, designing and operating customized programs. Highly
        personalized services that encompass the main attractions in Brazil as well as the more unique needs of
        travelers who wish to visit lesser known areas of the country.
      </p>
    </div>

    <div class="contact_container">
      <div class="contact_content">
        <div class="contact_info">
          <h3>Get in Touch</h3>
          <p>We're here to help you create unforgettable Brazilian experiences.</p>

          <div class="info_item">
            <div class="info_icon">
              <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <div>
              <h4>Company</h4>
              <p><strong>Blumar Turismo</strong></p>
            </div>
          </div>

          <div class="info_item">
            <div class="info_icon">
              <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            </div>
            <div>
              <h4>Address</h4>
              <p>Rua Siqueira Campos, 43 - cob 2<br />Copacabana - Rio de Janeiro - RJ<br />Brazil - CEP: 22031-901</p>
            </div>
          </div>

          <div class="info_item">
            <div class="info_icon">
              <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
            </div>
            <div>
              <h4>Phone</h4>
              <p>+55 21 2142-9300</p>
            </div>
          </div>

          <div class="info_item">
            <div class="info_icon">
              <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
            </div>
            <div>
              <h4>Business Hours</h4>
              <p>Monday - Friday: 9:00 AM - 6:00 PM<br />Saturday: 9:00 AM - 1:00 PM</p>
            </div>
          </div>
        </div>

        <div class="contact_form">
          <h3>Send us a Message</h3>
          <p>Fill out the form below and we'll get back to you as soon as possible.</p>

          <div v-if="successMessage" class="success_message">{{ successMessage }}</div>
          <div v-if="errorMessage" class="error_message">{{ errorMessage }}</div>

          <form @submit.prevent="submitForm">
            <div class="form_row">
              <div class="form_group">
                <label for="full_name">Full Name *</label>
                <input id="full_name" v-model.trim="form.fullName" type="text" required />
              </div>
              <div class="form_group">
                <label for="company">Company / Agency / Supplier</label>
                <input id="company" v-model.trim="form.company" type="text" />
              </div>
            </div>

            <div class="form_row">
              <div class="form_group">
                <label for="position">Position / Role *</label>
                <input id="position" v-model.trim="form.position" type="text" required />
              </div>
              <div class="form_group">
                <label for="corporate_email">Corporate Email *</label>
                <input id="corporate_email" v-model.trim="form.email" type="email" required />
              </div>
            </div>

            <div class="form_row">
              <div class="form_group">
                <label for="phone">Phone or WhatsApp *</label>
                <input id="phone" v-model.trim="form.phone" type="tel" required />
              </div>
              <div class="form_group">
                <label for="inquiry_type">Type of Inquiry *</label>
                <select id="inquiry_type" v-model="form.inquiry" required>
                  <option value="" disabled>Select an option</option>
                  <option>Request a quotation</option>
                  <option>Check availability</option>
                  <option>Commercial partnership</option>
                  <option>Groups</option>
                  <option>Incentives & Events (MICE)</option>
                  <option>FIT Bookings</option>
                  <option>Other</option>
                </select>
              </div>
            </div>

            <div class="form_group">
              <label for="message">Message *</label>
              <textarea id="message" v-model.trim="form.message" rows="5" required></textarea>
            </div>

            <button type="submit" class="submit_btn" :disabled="submitting">
              <span v-if="!submitting">Send Message</span>
              <span v-else>Sending...</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "ContactContent",
  data() {
    return {
      submitting: false,
      successMessage: "",
      errorMessage: "",
      form: {
        fullName: "",
        company: "",
        position: "",
        email: "",
        phone: "",
        inquiry: "",
        message: ""
      }
    };
  },
  methods: {
    async submitForm() {
      this.successMessage = "";
      this.errorMessage = "";

      if (!this.form.fullName || !this.form.email || !this.form.phone || !this.form.position || !this.form.message) {
        this.errorMessage = "Please fill out all required fields.";
        return;
      }

      this.submitting = true;
      try {
        const payload = new URLSearchParams({
          to: "contato@blumar.com.br",
          subject: `Website Contact: ${this.form.inquiry || "General contact"}`,
          message: this.buildMessage(),
          from_name: this.form.fullName,
          reply_to: this.form.email
        });

        const response = await fetch(process.env.VUE_APP_CONTACT_API_URL, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: payload
        });

        const result = await response.json();
        if (result && result.success) {
          this.successMessage = "Thank you! Your message has been sent successfully.";
          this.form = {
            fullName: "",
            company: "",
            position: "",
            email: "",
            phone: "",
            inquiry: "",
            message: ""
          };
        } else {
          this.errorMessage = "Error sending message. Please try again.";
        }
      } catch (error) {
        this.errorMessage = "Connection error. Check your internet and try again.";
      } finally {
        this.submitting = false;
      }
    },
    buildMessage() {
      const data = this.form;
      return `
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
          <h2 style="color: #1a5fb4;">New message from the site</h2>
          <hr>
          <p><strong>Name:</strong> ${data.fullName}</p>
          <p><strong>Company:</strong> ${data.company || "Not provided"}</p>
          <p><strong>Position:</strong> ${data.position}</p>
          <p><strong>Email:</strong> ${data.email}</p>
          <p><strong>Phone:</strong> ${data.phone}</p>
          <p><strong>Inquiry:</strong> ${data.inquiry || "Not provided"}</p>
          <p><strong>Message:</strong></p>
          <p style="background:#f8f9fa; padding:15px; border-radius:8px;">${(data.message || "").replace(/\n/g, "<br>")}</p>
          <hr>
          <small style="color:#666;">Sent at ${new Date().toLocaleString("pt-BR")}</small>
        </div>
      `;
    }
  }
};
</script>

<style>
#contact_section {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
  padding-bottom: 120px;
}

.contact_header {
  padding: 120px 24px 100px;
  text-align: center;
  color: #fff;
}

.contact_header h2 {
  font-size: 2.5rem;
  font-weight: 800;
  margin: 0 0 24px;
  line-height: 1.1;
}

.contact_header h2 span {
  display: block;
  font-size: 0.75em;
  font-weight: 400;
  opacity: 0.85;
  margin-top: 12px;
  color: #d4af37;
}

.contact_header p {
  font-size: 0.95rem;
  max-width: 800px;
  margin: 0 auto;
  opacity: 0.9;
  line-height: 1.8;
}

.contact_container {
  max-width: 1200px;
  margin: -80px auto 0;
  padding: 0 24px;
}

.contact_content {
  display: grid;
  grid-template-columns: 380px 1fr;
  background: #fff;
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
}

.contact_info {
  background: linear-gradient(160deg, #1e6b7f 0%, #0f4c5c 100%);
  padding: 50px 40px;
  color: #fff;
}

.info_item {
  margin-bottom: 28px;
  display: flex;
  gap: 16px;
}

.info_icon {
  width: 46px;
  height: 46px;
  background: rgba(255, 255, 255, 0.12);
  border-radius: 12px;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}

.info_icon svg {
  width: 22px;
  height: 22px;
  fill: #fff;
}

.contact_form {
  padding: 50px 40px;
}

.form_row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.form_group {
  display: flex;
  flex-direction: column;
  margin-bottom: 16px;
}

.form_group input,
.form_group select,
.form_group textarea {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 12px 14px;
  font-size: 0.95rem;
}

.submit_btn {
  background: #1e6b7f;
  color: #fff;
  border: none;
  padding: 14px 24px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
}

.success_message {
  background: #dcfce7;
  color: #166534;
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
}

.error_message {
  background: #fee2e2;
  color: #b91c1c;
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
}

@media (max-width: 960px) {
  .contact_content {
    grid-template-columns: 1fr;
  }

  .form_row {
    grid-template-columns: 1fr;
  }
}
</style>
