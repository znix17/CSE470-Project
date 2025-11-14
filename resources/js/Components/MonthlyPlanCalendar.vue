<template>
  <div class="calendar-container">
    <!-- months -->
    <div class="flex items-center justify-between mb-4">
      <button @click="prevMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
        ← Prev
      </button>
      <h3 class="text-lg font-bold">
        {{ monthNames[currentMonth] }} {{ currentYear }}
      </h3>
      <button @click="nextMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
        Next →
      </button>
    </div>

    <div class="grid grid-cols-7 gap-1 text-center text-sm">
      <!-- Weekdays -->
      <div v-for="d in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']"
           :key="d"
           class="font-bold p-2 bg-gray-100">
        {{ d }}
      </div>

      <!--empty cells before first day -->
      <div v-for="n in offset" :key="'empty'+n" class="p-2"></div>

      <!-- Days -->
      <div v-for="day in daysInMonth"
           :key="day"
           @click="selectDay(day)"
           class="border rounded p-3 min-h-28 cursor-pointer hover:bg-blue-50 transition"
           :class="{ 'bg-blue-100': isToday(day), 'font-bold': hasPlan(day) }">
        <div class="font-medium text-sm">{{ day }}</div>

        <!--notes -->
        <div v-if="hasPlan(day)" class="text-xs text-gray-700 mt-1 line-clamp-2">
          {{ plan(day).notes }}
        </div>
      </div>
    </div>

    
    <div v-if="selectedDay" class="mt-6 p-6 bg-pink-50 rounded-lg shadow">
      <h4 class="font-bold text-lg mb-3">
        {{ monthNames[currentMonth] }} {{ selectedDay }}, {{ currentYear }}
      </h4>

      <textarea v-model="dayNotes"
                class="w-full p-3 border rounded-lg mb-3"
                placeholder="Add notes for this day..."
                rows="2"></textarea>

      <div class="flex gap-2">
        <button @click="saveDay"
                :disabled="saving"
                class="px-4 py-2 bg-blue-100 text-black rounded hover:bg-blue-400">
          {{ saving ? 'Saving…' : 'Save Plan' }}
        </button>
        <button @click="cancelEdit"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
          Cancel
        </button>
      </div>

      <p v-if="saved" class="mt-3 text-green-600 font-medium">Saved!</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  plans: Object,
  currentMonth: Number,
  currentYear: Number,
});

const selectedDay = ref(null);
const dayNotes = ref('');
const saving = ref(false);
const saved = ref(false);

const monthNames = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

// Compute dynamic values
const daysInMonth = computed(() => new Date(props.currentYear, props.currentMonth + 1, 0).getDate());
const offset = computed(() => new Date(props.currentYear, props.currentMonth, 1).getDay());

const isToday = (day) => {
  const today = new Date();
  return today.getDate() === day &&
         today.getMonth() === props.currentMonth &&
         today.getFullYear() === props.currentYear;
};

const formatDate = (day) => {
  return `${props.currentYear}-${String(props.currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
};

const hasPlan = (day) => !!props.plans[formatDate(day)];
const plan = (day) => props.plans[formatDate(day)] ?? {};

const selectDay = (day) => {
  selectedDay.value = day;
  dayNotes.value = plan(day).notes ?? '';
  saved.value = false;
};

const cancelEdit = () => {
  selectedDay.value = null;
  dayNotes.value = '';
  saved.value = false;
};

const saveDay = () => {
  if (!selectedDay.value) return;

  saving.value = true;
  saved.value = false;

  const form = useForm({
    date: formatDate(selectedDay.value),
    notes: dayNotes.value,
    tasks: plan(selectedDay.value).tasks ?? [],
  });

  form.post(route('plan.store'), {
    onSuccess: () => {
      saving.value = false;
      saved.value = true;
      setTimeout(() => location.reload(), 800);
    },
    onError: () => {
      saving.value = false;
      alert('Error saving plan.');
    },
  });
};

const prevMonth = () => {
  const newMonth = props.currentMonth === 0 ? 11 : props.currentMonth - 1;
  const newYear = props.currentMonth === 0 ? props.currentYear - 1 : props.currentYear;
  window.location.href = route('plan.create', { year: newYear, month: newMonth });
};

const nextMonth = () => {
  const newMonth = props.currentMonth === 11 ? 0 : props.currentMonth + 1;
  const newYear = props.currentMonth === 11 ? props.currentYear + 1 : props.currentYear;
  window.location.href = route('plan.create', { year: newYear, month: newMonth });
};

onMounted(() => {
  // Optional: jump to today
  const today = new Date();
  if (props.currentYear === today.getFullYear() && props.currentMonth === today.getMonth()) {
    selectedDay.value = today.getDate();
    dayNotes.value = plan(today.getDate()).notes ?? '';
  }
});
</script>

<style scoped>
.min-h-28 { min-height: 7rem; }
.line-clamp-3 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
}
</style>
