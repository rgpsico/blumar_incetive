<template>
  <div>
    <section id="we_believe" class="our_commit">
      <div class="content_believe01">
        <div class="line"></div>
        <h2>Our Commitment</h2>
        <h3>For a better World</h3>
        <p>
          We believe travel should make the world better, for nature, wildlife, and people. At Blumar, we integrate
          sustainability, conservation, and community support into everything we do.<br /><br />
          By carefully choosing partners and experiences that respect the environment and uplift local communities, we
          ensure tourism becomes a force for good.<br /><br />
          Our "For a Better World" initiatives are at the heart of this mission, a collection of projects and actions
          that protect Brazil's treasures and create lasting, positive impact.<br /><br />
          <strong>Travel with us, and be part of the change</strong>
        </p>
      </div>

      <div id="content_believe02">
        <div id="container_drag">
          <div v-for="project in projects" :key="project.title" class="box_believe">
            <img :src="assetUrl(project.img)" :alt="project.title" />
            <div class="line"></div>
            <h3><span>{{ project.category }}</span><br />{{ project.subtitle }}</h3>
            <h4>{{ project.title }}</h4>
            <p>{{ project.description }}</p>
            <button class="btn-read-more" @click="handleReadMore(project)">Read More</button>
          </div>

          <div class="box_believe02">
            <div class="line"></div>
            <h3>to learn more<br />about projects,<br />visit our<br />exclusive<br />area</h3>
          </div>
        </div>
      </div>
    </section>

    <div id="modalOverlay" class="modal-overlay" :style="{ display: showModal ? 'block' : 'none' }"></div>

    <div id="modalLogin" class="modal-login" :style="{ display: showModal ? 'block' : 'none' }">
      <div class="modal-content">
        <span class="close-modal" @click="closeModal">&times;</span>
        <h3>Access Restricted Area</h3>
        <p>Please log in to continue</p>

        <form id="formLoginModal" :action="assetUrl('files_incentive/autenticar.php')" method="POST">
          <input type="hidden" name="redirect_url" :value="redirectUrl" />
          <input type="hidden" name="our_commit" value="1" />
          <label>Login</label>
          <input type="text" name="login" required autocomplete="username" placeholder="Your login" />

          <label>Password</label>
          <input type="password" name="pass" required autocomplete="current-password" placeholder="Your password" />

          <button type="submit">Enter</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "OurCommitContent",
  data() {
    return {
      showModal: false,
      redirectUrl: "",
      isAuthenticated: window.__AUTH__ === true,
      projects: [
        {
          img: "files_incentive/img/ibiti-project-01.jpg",
          title: "Ibiti Project",
          category: "Hotels",
          subtitle: "Sustainable Architecture",
          description:
            "The Ibiti Project is an experimental socio-environmental initiative. It began in 1984 with the acquisition of land near the Ibitipoca reserve with the intention of creating a green belt surrounding...",
          url: "https://www.blumar.com.br/client_area_2021/forabetter_world-ibiti-project.php"
        },
        {
          img: "files_incentive/img/vidalivre.jpg",
          title: "Instituto Vida Livre",
          category: "Sustainable and Social Projects",
          subtitle: "Sustainability/Conservation projects",
          description:
            "Instituto Vida Livre is a Brazilian non-governmental organization dedicated to the rehabilitation and release of animals in distress in Rio de Janeiro. The institute...",
          url: "https://www.blumar.com.br/client_area_2021/forabetter_vida_livre.php"
        },
        {
          img: "files_incentive/img/favelaorg.jpg",
          title: "Favela Organica",
          category: "More Projects",
          subtitle: "Sustainability",
          description:
            "Favela Organica is a pioneering initiative that began in the Babilonia and Chapéu Mangueira communities in the southern zone of Rio de Janeiro. Founded in September 2011 with ...",
          url: "https://www.blumar.com.br/client_area_2021/forabetter_favela_organica.php"
        },
        {
          img: "files_incentive/img/think.webp",
          title: "Think Twice Brasil",
          category: "More Projects",
          subtitle: "Transformation",
          description:
            "Think Twice Brasil TTB is a social impact organization founded in 2013 with the mission to promote Education for Peace and Human Rights to break cycles of violence and ...",
          url: "https://www.blumar.com.br/client_area_2021/forabetter_think_twice.php"
        }
      ]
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
    handleReadMore(project) {
      if (this.isAuthenticated && project.url) {
        window.location.href = project.url;
        return;
      }
      this.redirectUrl = project.url || "";
      this.showModal = true;
      document.body.style.overflow = "hidden";
    },
    closeModal() {
      this.showModal = false;
      document.body.style.overflow = "auto";
    }
  }
};
</script>

<style>
.modal-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.75);
  z-index: 1001;
}

.modal-login {
  display: none;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: #fff;
  width: 90%;
  max-width: 420px;
  border-radius: 12px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
  z-index: 1002;
  padding: 40px 30px;
  text-align: center;
}

.modal-login h3 {
  margin: 0 0 10px 0;
  color: #003087;
}

.modal-login p {
  margin-bottom: 25px;
  color: #666;
}

.close-modal {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 32px;
  color: #aaa;
  cursor: pointer;
  line-height: 1;
}

.close-modal:hover {
  color: #000;
}

.modal-login input[type="text"],
.modal-login input[type="password"] {
  width: 100%;
  padding: 14px;
  margin: 12px 0;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-sizing: border-box;
  font-size: 16px;
}

.modal-login button {
  background: #003087;
  color: white;
  border: none;
  padding: 14px 40px;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  margin-top: 10px;
  width: 100%;
}

.modal-login button:hover {
  background: #00255e;
}

.btn-read-more {
  background: transparent;
  border: 2px solid #003087;
  color: #003087;
  padding: 10px 25px;
  border-radius: 30px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s;
}

.btn-read-more:hover {
  background: #003087;
  color: white;
}
</style>
