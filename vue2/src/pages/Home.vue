<template>
  <main>
    <VideoBanner />
    <WeBelieve />
    <LeadingDmc />
    <CreationMagic />
    <Beyond />
    <WhyBlumar />
  </main>
</template>

<script>
import VideoBanner from "../sections/VideoBanner.vue";
import WeBelieve from "../sections/WeBelieve.vue";
import LeadingDmc from "../sections/LeadingDmc.vue";
import CreationMagic from "../sections/CreationMagic.vue";
import Beyond from "../sections/Beyond.vue";
import WhyBlumar from "../sections/WhyBlumar.vue";

export default {
  name: "Home",
  components: {
    VideoBanner,
    WeBelieve,
    LeadingDmc,
    CreationMagic,
    Beyond,
    WhyBlumar
  }
};
</script>
