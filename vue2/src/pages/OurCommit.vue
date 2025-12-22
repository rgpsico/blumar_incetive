<template>
  <main>
    <OurCommitContent />
    <TomorrowAir />
  </main>
</template>

<script>
import OurCommitContent from "../sections/OurCommitContent.vue";
import TomorrowAir from "../sections/TomorrowAir.vue";

export default {
  name: "OurCommit",
  components: {
    OurCommitContent,
    TomorrowAir
  }
};
</script>
