<template>
  <footer>
    <div class="blumar_info">
      <div class="info_container">
        <img
          class="logo_rp"
          :src="assetUrl('files_incentive/img/logo_blumar.png')"
          alt="Blumar"
        />
        <p>{{ company.address }}</p>
        <p class="phone"><i class="material-icons">&#xe0cd;</i> {{ company.phone }}</p>
        <p class="mail"><i class="material-icons">&#xe0e1;</i> {{ company.email }}</p>
      </div>
    </div>

    <div class="blumar_logos">
      <div class="logos_rodape_gerais">
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/virtuoso.jpg" alt="Virtuoso" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/blta.png" alt="ILTM" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/iglta.jpg" alt="IGLTA" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/iata.jpg" alt="IATA" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/ustoa.jpg" alt="USTOA" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/brasil.jpg" alt="Brasil" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/travelest.jpg" alt="Travelest" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/nest.jpg" alt="Nest" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/afluent.jpg" alt="Affluent" />
        <a
          href="//www.securitymetrics.com/site_certificate?id=1573522&tk=bd5f2e80d96e3b26851900933aba8165"
          target="_blank"
          rel="noopener noreferrer"
        >
          <img
            src="https://www.securitymetrics.com/portal/app/ngsm/assets/img/BlueContent_Credit_Card_Safe_White_Rec.png"
            alt="SecurityMetrics card safe certification logo"
          />
        </a>
      </div>

      <div class="logos_rodape_compliance">
        <h4>We are in compliance with:</h4>
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/turismo_consc.jpg" alt="Turismo Consciente" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/turismo_respo.jpg" alt="Turismo Responsavel" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/safe.jpg" alt="Safe" />
      </div>

      <div class="logos_rodape_represented">
        <h4>Represented by:</h4>
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/logo-gps.png" alt="GPS" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/wendy.jpg" alt="Wendy" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/feel.jpg" alt="Feel" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/world.jpg" alt="World" />
        <img src="https://www.blumar.com.br/main_site_2021/images/logos_rodape/logo-latisur-nero.png" alt="Latisur" />
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: "AppFooter",
  data() {
    return {
      company: {
        address:
          "Rua Siqueira Campos, 43 - cob 2 - Copacabana - Rio de Janeiro - RJ - Brazil - CEP: 22031-901",
        phone: "+ 55 21 2142-9300",
        email: "operacao@blumar.com.br"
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
    }
  }
};
</script>
