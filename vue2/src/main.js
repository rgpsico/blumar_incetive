import Vue from "vue";
import App from "./App.vue";
import router from "./router";

Vue.config.productionTip = false;
Vue.prototype.$baseUrl = process.env.VUE_APP_BASE_URL || "";

new Vue({
  router,
  render: (h) => h(App)
}).$mount("#app");
