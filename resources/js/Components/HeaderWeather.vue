<script setup>
import axios from 'axios';
import { onMounted, onBeforeUnmount, ref } from 'vue';

const forecast = ref(null);
const loading = ref(true);
const error = ref('');
let coordinates;
let locationWatch;
let fallbackTimer;
let refreshTimer;
let request;
let active = false;

async function refresh() {
  request?.abort();
  const current = new AbortController();
  request = current;
  loading.value = !forecast.value;
  error.value = '';
  try {
    const { data } = await axios.get('/weather', { params: coordinates, signal: current.signal });
    if (!current.signal.aborted) forecast.value = data;
  } catch (e) {
    if (current.signal.aborted) return;
    forecast.value = null;
    error.value = e.response?.status === 422 ? 'Check your profile city' : 'Weather unavailable';
  } finally {
    if (!current.signal.aborted) loading.value = false;
  }
}

function useLocation({ coords }) {
  if (!active) return;
  clearTimeout(fallbackTimer);
  // Weather only needs an approximate position, and small GPS changes should not trigger a lookup.
  const lat = Number(coords.latitude.toFixed(2));
  const lon = Number(coords.longitude.toFixed(2));
  if (coordinates?.lat === lat && coordinates?.lon === lon) return;
  coordinates = { lat, lon };
  refresh();
}

function useProfileCity() {
  if (!active) return;
  clearTimeout(fallbackTimer);
  if (!coordinates && request) return;
  coordinates = undefined;
  refresh();
}

onMounted(() => {
  active = true;
  if (navigator.geolocation && window.isSecureContext) {
    // Keep the card useful even if the permission prompt is left unanswered.
    fallbackTimer = setTimeout(useProfileCity, 2000);
    locationWatch = navigator.geolocation.watchPosition(useLocation, useProfileCity, {
      enableHighAccuracy: false, maximumAge: 300000, timeout: 10000,
    });
  } else {
    useProfileCity();
  }
  refreshTimer = setInterval(() => {
    if (!document.hidden) refresh();
  }, 600000);
});

onBeforeUnmount(() => {
  active = false;
  clearTimeout(fallbackTimer);
  clearInterval(refreshTimer);
  if (locationWatch != null) navigator.geolocation.clearWatch(locationWatch);
  request?.abort();
});
</script>

<template>
  <aside aria-label="Local weather" class="min-w-0 max-w-36 sm:max-w-48 rounded-2xl border border-violet-100 bg-white/80 px-3 py-2 text-right shadow-sm sm:px-5 dark:border-violet-900 dark:bg-slate-800">
    <div aria-live="polite">
      <p v-if="loading" class="text-sm">Loading weather…</p>
      <template v-else-if="forecast">
        <p class="flex items-center justify-end gap-2 font-semibold">
          <span aria-hidden="true">{{ forecast.icon }}</span>
          {{ forecast.temp }}{{ forecast.unit }}
        </p>
        <p class="break-words text-xs sm:text-sm">{{ forecast.city }} · {{ forecast.desc }}</p>
      </template>
      <template v-else>
        <p class="text-xs">{{ error }}</p>
        <button class="text-sm underline" @click="refresh">Retry</button>
      </template>
    </div>
    <a v-if="forecast" href="https://open-meteo.com/" class="text-xs text-violet-800 underline dark:text-violet-200">Open-Meteo</a>
  </aside>
</template>
