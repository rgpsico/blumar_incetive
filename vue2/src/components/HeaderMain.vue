<template>
  <header :class="{ 'header--alt': alt }">
    <div class="container_top">
      <img
        class="logo"
        :src="assetUrl('files_incentive/img/logo_blumar.png')"
        style="width: 5%; margin-top: 20px;"
        alt="Blumar"
      />

      <div id="google_translate_element" style="display: none;"></div>

      <div class="header_right_actions">
        <div class="language_selector">
          <div class="dropdown">
            <button id="translateBtn" class="dropbtn">
              <img
                class="bandeiras_drop"
                id="currentFlag"
                :src="assetUrl('files_incentive/img/flags/br.png')"
                alt=""
              />
              <span class="drop_flag_emoji flag_emoji" style="display: none;" id="currentEmoji"></span>
              <span class="drop_label" id="currentLabel">Português</span>
            </button>

            <div class="dropdown-content" id="langDropdown">
              <a href="#" @click.prevent="translate('pt', 'files_incentive/img/flags/br.png', 'Português', '')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/br.png')" alt="" />
                Português
              </a>
              <a href="#" @click.prevent="translate('en', 'files_incentive/img/flags/us.png', 'English', '')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/us.png')" alt="" />
                English
              </a>
              <a href="#" @click.prevent="translate('es', 'files_incentive/img/flags/es.png', 'Español', '')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/es.png')" alt="" />
                Español
              </a>
              <a href="#" @click.prevent="translate('fr', 'files_incentive/img/flags/fr.png', 'Français', '????')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/fr.png')" alt="" />
                Français
              </a>
              <a href="#" @click.prevent="translate('de', 'files_incentive/img/flags/germany.png', 'Deutsch', '????')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/germany.png')" alt="" />
                Deutsch
              </a>
              <a href="#" @click.prevent="translate('it', 'files_incentive/img/flags/italy.png', 'Italiano', '????')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/italy.png')" alt="" />
                Italiano
              </a>
              <a href="#" @click.prevent="translate('ja', 'files_incentive/img/flags/japan.png', '???', '????')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/japan.png')" alt="" />
                ???
              </a>
              <a href="#" @click.prevent="translate('ar', 'files_incentive/img/flags/saudi.png', '???????', '????')">
                <img class="bandeiras_drop" :src="assetUrl('files_incentive/img/flags/saudi.png')" alt="" />
                ???????
              </a>
            </div>
          </div>
        </div>

        <div class="menu_top">
          <div class="line_burg"></div>
          <div class="line_burg02"></div>
          <div class="line_burg03"></div>
        </div>
      </div>
    </div>

    <div class="open_menu">
      <div class="close_menu">
        <div class="line_close"></div>
        <div class="line_close02"></div>
      </div>
      <div class="content_links">
        <component
          v-for="item in menuItems"
          :key="item.label"
          :is="item.to ? 'router-link' : 'a'"
          :to="item.to"
          :href="item.href"
          :target="item.target"
          :rel="item.target === '_blank' ? 'noopener noreferrer' : null"
        >
          {{ item.label }}
        </component>
      </div>
    </div>
  </header>
</template>

<script>
export default {
  name: "HeaderMain",
  props: {
    alt: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      menuItems: [
        { label: "Home", to: "/" },
        { label: "About Us", to: "/about" },
        { label: "Our Commitment", to: "/our-commit" },
        { label: "Brazil", to: "/brazil" },
        {
          label: "Congress and Events",
          href: "https://eventos.blumar.com.br/calendar",
          target: "_blank"
        },
        {
          label: "Blog",
          href: "https://www.blumar.com.br/blog/",
          target: "_blank"
        },
        { label: "Contact Us", to: "/contact" }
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
    translate(lang, flagPath, label, emoji) {
      if (typeof window.translateLanguage === "function") {
        window.translateLanguage(lang, flagPath, label, emoji || "");
      }
    }
  }
};
</script>

<style>
.header--alt {
  background: linear-gradient(135deg, #103349 0%, #1a4d6d 100%);
}
</style>
