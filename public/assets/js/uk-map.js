/* Interactive UK Coverage Map — Vue 3 (via CDN) */
const { createApp, ref, computed } = Vue;

createApp({
  setup() {
    const cities = window.UEY_CITIES || [];
    const activeKey = ref('london');
    const active = computed(() => cities.find(c => c.key === activeKey.value) || cities[0]);
    const select = (key) => { activeKey.value = key; };
    return { cities, active, activeKey, select };
  },
  template: `
    <div class="map-wrap">
      <div class="uk-map">
        <svg viewBox="0 0 560 720" xmlns="http://www.w3.org/2000/svg">
          <!-- Stylised UK silhouette (mainland + N. Ireland) -->
          <path class="uk-shape" d="M310 60 L340 70 L355 95 L350 130 L370 145 L385 180 L370 210 L390 235 L380 270 L405 290 L395 325 L420 355 L405 390 L425 420 L410 455 L430 480 L415 510 L440 540 L420 575 L445 605 L425 640 L395 660 L355 670 L310 660 L275 640 L255 605 L235 575 L260 545 L240 510 L255 480 L235 455 L255 425 L235 395 L255 365 L240 335 L260 305 L245 275 L260 245 L245 215 L265 185 L250 155 L275 125 L285 95 Z" />
          <!-- Scotland top -->
          <path class="uk-shape" d="M295 60 L320 50 L350 55 L340 90 L310 100 L285 90 Z" />
          <!-- Northern Ireland -->
          <path class="uk-shape" d="M150 280 L200 270 L215 305 L205 335 L175 345 L145 330 L140 305 Z" />

          <g v-for="c in cities" :key="c.key"
             class="city-pin" :class="{ active: activeKey === c.key }"
             @click="select(c.key)">
            <circle class="outer" :cx="c.x" :cy="c.y" r="14" />
            <circle class="inner" :cx="c.x" :cy="c.y" r="6" />
            <text :x="c.x + 18" :y="c.y + 4">{{ c.name }}</text>
          </g>
        </svg>
      </div>

      <div class="city-detail" :key="active.key">
        <div class="city-img">
          <img :src="active.image" :alt="active.name" />
        </div>
        <div class="city-body">
          <span class="city-status" :class="{ expanding: active.status === 'Expanding' }">{{ active.status }}</span>
          <h3>UEY in {{ active.name }}</h3>
          <p>{{ active.blurb }}</p>
          <div class="city-stats">
            <div class="city-stat">
              <div class="label">Fleet size</div>
              <div class="value">{{ active.fleet }}</div>
            </div>
            <div class="city-stat">
              <div class="label">Average ETA</div>
              <div class="value">{{ active.eta }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  `
}).mount('#uk-map-app');
