<template>
  <main>
    <BrazilSection />
    <BrazilInfo />
  </main>
</template>

<script>
import BrazilSection from "../sections/BrazilSection.vue";
import BrazilInfo from "../sections/BrazilInfo.vue";

export default {
  name: "Brazil",
  components: {
    BrazilSection,
    BrazilInfo
  }
};
</script>
