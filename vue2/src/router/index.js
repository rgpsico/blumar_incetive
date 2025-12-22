import Vue from "vue";
import Router from "vue-router";
import Home from "../pages/Home.vue";
import About from "../pages/About.vue";
import OurCommit from "../pages/OurCommit.vue";
import Brazil from "../pages/Brazil.vue";
import Contact from "../pages/Contact.vue";

Vue.use(Router);

export default new Router({
  mode: "hash",
  routes: [
    { path: "/", name: "home", component: Home },
    { path: "/about", name: "about", component: About },
    { path: "/our-commit", name: "our-commit", component: OurCommit },
    { path: "/brazil", name: "brazil", component: Brazil },
    { path: "/contact", name: "contact", component: Contact }
  ],
  scrollBehavior() {
    return { x: 0, y: 0 };
  }
});
