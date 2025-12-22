<template>
  <div id="app">
    <HeaderMain :alt="!isHome" />
    <LoginBar />
    <router-view />
    <AppFooter />
  </div>
</template>

<script>
import HeaderMain from "./components/HeaderMain.vue";
import LoginBar from "./components/LoginBar.vue";
import AppFooter from "./components/AppFooter.vue";

export default {
  name: "App",
  components: {
    HeaderMain,
    LoginBar,
    AppFooter
  },
  computed: {
    isHome() {
      return this.$route.name === "home";
    }
  }
};
</script>
