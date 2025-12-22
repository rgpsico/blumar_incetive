<template>
  <div>
    <section id="we_believe">
      <div class="content_believe01">
        <div class="line"></div>
        <h2>We believe<br />the best journeys<br />start with people.</h2>
        <p>
          Our team travels across Brazil - exploring, experiencing and connecting - so they can share not just
          destinations, but deep, personal insight. <br /><br />
          <strong>Let them inspire you with stories, discoveries and the very best Brazil has to offer.</strong>
        </p>
      </div>
      <div id="content_believe02">
        <div id="container_drag">
          <div v-for="card in cards" :key="card.reportKey" class="box_believe">
            <img :src="assetUrl(card.img)" :alt="card.alt" />
            <div class="line"></div>
            <h3><span>Inspection By</span><br />{{ card.name }}</h3>
            <h4>{{ card.title }}</h4>
            <p>{{ card.description }}</p>
            <button type="button" class="open-auth-modal" @click="handleReadMore(card)">Read More</button>
          </div>
        </div>
      </div>
    </section>

    <div id="authModal" class="auth-modal" :class="{ show: showModal }" aria-hidden="true">
      <div class="auth-modal__backdrop" @click="closeModal"></div>
      <div class="auth-modal__dialog" role="dialog" aria-modal="true">
        <button class="auth-modal__close" aria-label="Close authentication modal" @click="closeModal">&times;</button>
        <h3>Sign in to continue</h3>
        <p class="auth-modal__subtitle">Authenticate to read the full inspection report.</p>
        <form class="auth-modal__form" :action="assetUrl('files_incentive/autenticar.php')" method="post" autocomplete="on">
          <input type="hidden" name="redirect_report" :value="redirectReport" />
          <input type="hidden" name="redirect_report_url" :value="redirectReportUrl" />
          <label>
            <span>Username</span>
            <input type="text" name="login" placeholder="Username" autocomplete="username" required />
          </label>
          <label>
            <span>Password</span>
            <input type="password" name="pass" placeholder="Password" autocomplete="current-password" required />
          </label>
          <button type="submit" class="auth-modal__submit">Authenticate</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "WeBelieve",
  data() {
    return {
      showModal: false,
      redirectReport: "",
      redirectReportUrl: "",
      isAuthenticated: window.__AUTH__ === true,
      cards: [
        {
          img: "files_incentive/img/foto01.png",
          alt: "Tucano Boat",
          name: "Carolina Hue",
          title: "Tucano Boat",
          reportKey: "carolina",
          reportUrl:
            "https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=125&id=22",
          description:
            "We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report."
        },
        {
          img: "files_incentive/img/ibitipoca.jpg",
          alt: "Projeto Ibiti",
          name: "Maria Paula",
          title: "Projeto Ibiti",
          reportKey: "maria",
          reportUrl:
            "https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=159&id=2",
          description:
            "We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report."
        },
        {
          img: "files_incentive/img/kaiara.jpg",
          alt: "Kaiara",
          name: "Roberta Diniz",
          title: "Kaiara",
          reportKey: "roberta",
          reportUrl:
            "https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=160&id=132",
          description:
            "We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report."
        },
        {
          img: "files_incentive/img/manaus_lodge.jpg",
          alt: "Manaus Hotels & Lodges",
          name: "Claudia Duarte",
          title: "Manaus Hotels & Lodges",
          reportKey: "claudia",
          reportUrl:
            "https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=165&id=14",
          description:
            "I recently went to Manaus to revisit some lodges and explore a few new options. During this trip, I traveled through two regions where the lodges are concentrated: Careiro and Manacapuru in the Rio Ariau area."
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
    handleReadMore(card) {
      if (this.isAuthenticated && card.reportUrl) {
        window.location.href = card.reportUrl;
        return;
      }
      this.redirectReport = card.reportKey || "";
      this.redirectReportUrl = card.reportUrl || "";
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    }
  }
};
</script>

<style>
.open-auth-modal {
  cursor: pointer;
}
</style>
