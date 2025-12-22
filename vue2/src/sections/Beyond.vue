<template>
  <section id="beyond">
    <div class="beyond_content">
      <div class="line"></div>
      <h2>Beyond the ordinary</h2>
      <p>
        We invite you to step outside the expected and explore experiences that break the mold. It's about embracing
        the extraordinary in every moment. where creativity, innovation, and human connection come together to create
        something truly remarkable.
      </p>

      <div class="creation_container">
        <a href="#">
          <div class="box_beyond default_box">
            <img class="boximg" :src="assetUrl('files_incentive/img/beyond-01.jpg')" alt="Beyond 01" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="View" />
          </div>
        </a>

        <a href="#">
          <div class="box_beyond">
            <img class="boximg" :src="assetUrl('files_incentive/img/beyond-02.jpg')" alt="Beyond 02" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="View" />
          </div>
        </a>

        <a href="#">
          <div class="box_beyond">
            <img class="boximg" :src="assetUrl('files_incentive/img/beyond-03.jpg')" alt="Beyond 03" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="View" />
          </div>
        </a>

        <a href="#">
          <div class="box_beyond">
            <img class="boximg" :src="assetUrl('files_incentive/img/beyond-04.jpg')" alt="Beyond 04" />
            <img class="btn_play" :src="assetUrl('files_incentive/img/arrow.png')" alt="View" />
          </div>
        </a>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "Beyond",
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
