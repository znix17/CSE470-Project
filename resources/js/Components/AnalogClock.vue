<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';

const now = ref(new Date());
const hands = computed(() => {
  const seconds = now.value.getSeconds();
  const minutes = now.value.getMinutes() + seconds / 60;
  return {
    hour: (now.value.getHours() % 12 + minutes / 60) * 30,
    minute: minutes * 6,
    second: seconds * 6,
  };
});
const timeFormat = new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' });
let tick;
onMounted(() => { tick = window.setInterval(() => { now.value = new Date(); }, 1000); });
onUnmounted(() => window.clearInterval(tick));
</script>

<template>
  <div class="dial" role="img" :aria-label="'Local time: ' + timeFormat.format(now)">
    <div v-for="hour in 12" :key="hour" aria-hidden="true" class="marker" :style="{ '--angle': (hour * 30) + 'deg' }">
      <span>{{ hour }}</span>
    </div>
    <i class="hand hour" :style="{ transform: 'rotate(' + hands.hour + 'deg)' }"></i>
    <i class="hand minute" :style="{ transform: 'rotate(' + hands.minute + 'deg)' }"></i>
    <i class="hand second" :style="{ transform: 'rotate(' + hands.second + 'deg)' }"></i>
  </div>
</template>

<style scoped>
.dial {
  position: relative;
  width: clamp(5.25rem, 10vw, 7.5rem);
  aspect-ratio: 1;
  border-radius: 50%;
  border: 3px solid #fff;
  background: linear-gradient(135deg, #fff8f4, #f4ecff);
  box-shadow: 0 0 0 1px #ddd3eb, 0 3px 10px #47325c12;
  color: #554460;
}
.marker { position: absolute; inset: 3%; text-align: center; transform: rotate(var(--angle)); }
.marker span { display: inline-block; vertical-align: top; font: 600 clamp(8px, 1vw, 11px)/1.1 system-ui; transform: rotate(calc(-1 * var(--angle))); }
.hand { position: absolute; bottom: 50%; left: 50%; transform-origin: bottom center; border-radius: 1rem; background: #584364; }
.hour { width: 4px; margin-left: -2px; height: 23%; }
.minute { width: 2px; margin-left: -1px; height: 33%; }
.second { width: 1px; margin-left: -.5px; height: 35%; background: #b65b7e; }
.dial::after { content: ''; position: absolute; inset: 50% auto auto 50%; width: 7px; height: 7px; transform: translate(-50%, -50%); border-radius: 50%; background: #584364; }
@media (prefers-reduced-motion: reduce) { .second { display: none; } }
</style>
