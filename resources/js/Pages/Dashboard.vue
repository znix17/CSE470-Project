<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';

const weather = ref(null);
const loadingWeather = ref(true);
const weatherError = ref(null);

async function loadWeather(lat = null, lon = null) {
  try {
    const url = lat && lon
      ? `/weather?lat=${lat}&lon=${lon}`
      : `/weather`;

    const res = await fetch(url);
    const data = await res.json();

    if (data.error) {
      weatherError.value = "Unable to load weather.";
      return;
    }

    weather.value = {
      city: data.city,
      temp: data.temp,
      feels: data.feels,
      desc: data.desc ?? data.status,
      icon: data.icon,
    };
  } catch (e) {
    weatherError.value = "Unable to load weather.";
  }
}


const weatherGradient = computed(() => {
  if (!weather.value) {
    return "from-gray-200 to-gray-300";
  }

  const d = weather.value.desc.toLowerCase();

  if (d.includes("clear")) return "from-yellow-200 to-orange-300";
  if (d.includes("cloud")) return "from-gray-200 to-gray-300";
  if (d.includes("rain")) return "from-blue-200 to-blue-400";
  if (d.includes("storm")) return "from-indigo-300 to-gray-500";
  if (d.includes("snow")) return "from-blue-100 to-white";
  if (d.includes("fog") || d.includes("mist") || d.includes("haze"))
    return "from-gray-300 to-gray-400";

  return "from-gray-200 to-gray-300";
});


onMounted(async () => {
  try {

    // ----------------------------------------------------
    // geolocation detection(can be implemented later), will use Dhaka city as default for now
    
    /*
    navigator.geolocation.getCurrentPosition(
      async position => {
        await loadWeather(position.coords.latitude, position.coords.longitude);
        loadingWeather.value = false;
      },

      async () => {
       
        try {
          const ipRes = await fetch('https://ipapi.co/json/');
          const ip = await ipRes.json();

          if (ip.latitude && ip.longitude) {
            await loadWeather(ip.latitude, ip.longitude);
          } else {
            await loadWeather(); 
          }
        } catch (e) {
          await loadWeather(); 
        }

        loadingWeather.value = false;
      }
    );
    return;
    */
    // ----------------------------------------------------

    //load Dhaka for now
    await loadWeather();

  } catch (e) {
    await loadWeather(); 
  } finally {
    loadingWeather.value = false;
  }
});


const quotes = [
  "Every day is a new chance to grow.",
  "You are capable of amazing things.",
  "Small steps still move you forward.",
  "Breathe. You’re doing great.",
  "good things come to those who work for it!."
];



const quote = ref("");
const typedQuote = ref("");
let index = 0;

function typeWriter() {
  if (index < quote.value.length) {
    typedQuote.value += quote.value.charAt(index);
    index++;
    setTimeout(typeWriter, 40);
  }
}

onMounted(() => {
  quote.value = quotes[Math.floor(Math.random() * quotes.length)];
  

  setTimeout(() => {
    typeWriter();
  }, 300);
});

// ----------------------------------------------------
// Analog Clock (Modern Glassy Pastel)
// ----------------------------------------------------
const hourDeg = ref(0);
const minuteDeg = ref(0);
const secondDeg = ref(0);

function updateClock() {
  const now = new Date();
  const sec = now.getSeconds();
  const min = now.getMinutes();
  const hr = now.getHours() % 12;

  secondDeg.value = sec * 6;             // 360 / 60
  minuteDeg.value = min * 6 + sec * 0.1; // smooth movement
  hourDeg.value   = hr * 30 + min * 0.5; // 360 / 12

  requestAnimationFrame(updateClock);
}

onMounted(() => {
  updateClock();
});

</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
    </template>

    <div class="py-8">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

        <!-- Greetings + Clock + Quote -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-4">

          <!-- Greeting -->
          <div
            class="bg-white/70 backdrop-blur-md shadow-sm rounded-xl p-5 border border-gray-100 
                   transition-all duration-300 hover:shadow-md"
          >
            <h1 class="text-2xl font-bold text-gray-800">
              Greetings |˶˙ᵕ˙ ﾉﾞ! {{ $page.props.auth.user.name }}!
            </h1>
            <p class="text-gray-600 mt-2 text-sm">Ready to take on the day?</p>
          </div>

          <!-- Clock -->
          <div class="clock-container">

            <!--hrs-->
            <div
              v-for="i in 12"
              :key="i"
              class="clock-hour-mark"
              :style="{ transform: `rotate(${i * 30}deg)` }"
            >
              <span
                class="clock-hour-label"
                :style="{ transform: `rotate(-${i * 30}deg)` }"
              >
                {{ i }}
              </span>
            </div>

            <!--clock hands-->
            <div class="hand hand-hour" :style="{ transform: `rotate(${hourDeg}deg)` }"></div>
            <div class="hand hand-minute" :style="{ transform: `rotate(${minuteDeg}deg)` }"></div>
            <div class="hand hand-second" :style="{ transform: `rotate(${secondDeg}deg)` }"></div>

            <!-- Center -->
            <div class="clock-center"></div>
          </div>

          <!-- Quote of the Day -->
          <div>
            <p class="text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">
              Here's your quote of the day!
            </p>
            <p class="text-lg font-medium leading-snug min-h-[100px]">
              {{ typedQuote }}
            </p>
          </div>

        </div>

        <!-- Weather Widget -->
        <div
          class="shadow-sm rounded-2xl p-3 mb-4 bg-gradient-to-br max-w-sm border border-white/40
                 backdrop-blur-sm"
          :class="weatherGradient"
        >
          <template v-if="loadingWeather">
            <p class="text-gray-600">Loading weather...</p>
          </template>

          <template v-else-if="weatherError">
            <p class="text-red-600">{{ weatherError }}</p>
          </template>

          <template v-else>
            <div class="flex items-center gap-3">
              <img
                :src="'https://openweathermap.org/img/wn/' + weather.icon + '@2x.png'"
                alt="weather icon"
                class="w-12 h-12 drop-shadow-sm"
              />
              <div>
                <h3 class="text-lg font-semibold text-gray-700">{{ weather.city }}</h3>
                <p class="text-gray-800 text-base font-medium">{{ weather.temp }}°C</p>
                <p class="text-gray-600 capitalize text-sm">{{ weather.desc }}</p>
                <p class="text-gray-500 text-xs">Feels like: {{ weather.feels }}°C</p>
              </div>
            </div>
          </template>
        </div>

        <!-- Quick Access -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

          <div
            class="group bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-100 
                   hover:shadow-md cursor-pointer transition-all"
          >
            <div class="text-lg font-semibold mb-2 text-gray-800">Plan Your Day</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/plan/create" class="block hover:underline">Create Today's Plan</Link>
              <Link href="/plan" class="block hover:underline">View Plans</Link>
            </div>
          </div>

          <div
            class="group bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-100 
                   hover:shadow-md cursor-pointer transition-all"
          >
            <div class="text-lg font-semibold mb-2 text-gray-800">Schedule</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/schedule/create" class="block hover:underline">Create Schedule</Link>
              <Link href="/schedule" class="block hover:underline">View Schedules</Link>
            </div>
          </div>

          <div
            class="group bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-100 
                   hover:shadow-md cursor-pointer transition-all"
          >
            <div class="text-lg font-semibold mb-2 text-gray-800">Journal</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/journal/create" class="block hover:underline">Create New Journal</Link>
              <Link href="/journal" class="block hover:underline">View Journals</Link>
            </div>
          </div>

        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.clock-container {
  width: 180px;
  height: 180px;
  border-radius: 9999px;
  position: relative;
  backdrop-filter: blur(12px);
  background: rgba(255, 255, 255, 0.35);
  border: 1px solid rgba(255, 255, 255, 0.55);
  box-shadow: 0 4px 16px rgba(206, 155, 212, 0.486);
}

/* Hands */
.hand {
  position: absolute;
  left: 50%;
  bottom: 50%;
  transform-origin: bottom center;
  border-radius: 6px;
}

.hand-hour {
  width: 5px;
  height: 48px;
  background: #9fe0f0;
}

.hand-minute {
  width: 4px;
  height: 55px;
  background: #d8abc4;
}

.hand-second {
  width: 2px;
  height: 65px;
  background: #000703;
}

.clock-center {
  width: 10px;
  height: 10px;
  background: rgb(85, 75, 75);
  border: 2px solid rgba(0,0,0,0.07);
  border-radius: 50%;
  position: absolute;
  top: calc(50% - 5px);
  left: calc(50% - 5px);
}

.clock-hour-mark {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0; left: 0;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}
.clock-hour-label {
  font-size: 0.75rem;
  font-weight: 600;
  color: rgba(0, 0, 0, 0.65);
  margin-top: 5.5px;
}
</style>
