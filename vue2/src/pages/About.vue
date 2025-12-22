<template>
  <main>
    <AboutTitle />
    <AboutBio />
    <AboutJourney />
  </main>
</template>

<script>
import AboutTitle from "../sections/AboutTitle.vue";
import AboutBio from "../sections/AboutBio.vue";
import AboutJourney from "../sections/AboutJourney.vue";

export default {
  name: "About",
  components: {
    AboutTitle,
    AboutBio,
    AboutJourney
  }
};
</script>
