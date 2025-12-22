<template>
  <section id="creation_magic">
    <div class="container_magic">
      <div class="line"></div>
      <h2>Creating Magic</h2>
      <p>
        Discover incentive journeys that inspire and delight. We turn every incentive trip into an extraordinary
        experience, creating magical moments that motivate and truly connect participants.
      </p>

      <div class="creation_container">
        <a target="_blank" href="https://www.youtube.com/watch?v=XYvpUrI57Cg" rel="noopener noreferrer">
          <div class="box_magic video01 default_box">
            <img class="boximg" :src="assetUrl('files_incentive/img/riodejaneiro.jpg')" alt="Rio de Janeiro" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="Play" />
          </div>
        </a>

        <a target="_blank" href="https://youtu.be/jLZkaH7P1r0?si=9dV_MIpyUHu4wmlt" rel="noopener noreferrer">
          <div class="box_magic video02">
            <img class="boximg" :src="assetUrl('files_incentive/img/magic-02.jpg')" alt="Magic 02" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="Play" />
          </div>
        </a>

        <a target="_blank" href="https://www.youtube.com/watch?v=mOpTsT2dBME" rel="noopener noreferrer">
          <div class="box_magic video03">
            <img class="boximg" :src="assetUrl('files_incentive/img/magic-03.jpg')" alt="Magic 03" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="Play" />
          </div>
        </a>

        <a target="_blank" href="https://youtu.be/JGZ2JRxQInU?si=K4s85DDB9DF0-Yqd" rel="noopener noreferrer">
          <div class="box_magic video04">
            <img class="boximg" :src="assetUrl('files_incentive/img/magic-04.jpg')" alt="Magic 04" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="Play" />
          </div>
        </a>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "CreationMagic",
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
