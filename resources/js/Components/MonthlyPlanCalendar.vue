<template>
  <div class="calendar-container">
    <!-- months -->
    <div class="flex items-center justify-between mb-4">
      <button @click="prevMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
        Prev
      </button>
      <h3 class="text-lg font-bold">
        {{ monthNames[currentMonth] }} {{ currentYear }}
      </h3>
      <button @click="nextMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
        Next
      </button>
    </div>

    <div class="grid grid-cols-7 gap-1 text-center text-sm">
      <!-- Weekdays -->
      <div v-for="d in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']"
           :key="d"
           class="font-bold p-2 bg-gray-100">
        {{ d }}
      </div>

      <!-- empty cells before first day -->
      <div v-for="n in offset" :key="'empty'+n" class="p-2"></div>

      <!-- Days -->
      <div v-for="day in daysInMonth"
           :key="day"
           @click="selectDay(day)"
           class="border rounded p-3 min-h-28 cursor-pointer hover:bg-blue-50 transition"
           :class="{ 'bg-blue-100': isToday(day), 'font-bold': hasPlan(day) }">
        <div class="font-medium text-sm">{{ day }}</div>

        <!-- notes -->
        <div v-if="hasPlan(day)" class="text-xs text-gray-700 mt-1 line-clamp-2">
          {{ plan(day).notes }}
        </div>
      </div>
    </div>

    <!-- TODAY'S TO-DO LIST -->
    <div v-if="isTodayMonth" class="mt-8 p-6 bg-purple-50 rounded-lg shadow-lg border-2 border-pink-300">
      <h3 class="text-lg font-bold text-black mb-3 flex items-center">
        <span class="mr-2">Here's what we have to do today!ᕙ(  •̀ ᗜ •́  )ᕗ</span>
        <span class="text-sm font-normal text-blue-400">
          
        </span>
      </h3>

      <!-- delete tasks-->
      <transition-group name="fade" tag="div" class="space-y-2">
        <div
          v-for="(task, index) in todayPlan.tasks"
          :key="index"
          class="flex items-center gap-2 bg-white p-2 rounded shadow-sm"
        >
          <!-- checkbox -->
          <input
            type="checkbox"
            :checked="task.done"
            @change="toggleTask(index, $event.target.checked)"
            class="w-5 h-5 text-green-300 rounded focus:ring-green-500"
          />

          <!--task list-->
          <span
            :class="{ 'line-through text-gray-500': task.done, 'text-gray-800': !task.done }"
            class="flex-1 text-sm"
          >
            {{ task.text }}
          </span>

          <!-- dlete tasks -->
          <button
            @click.stop="deleteTask(index)"
            class="text-red-400 hover:text-red-600 transition"
            title="Delete task"
          >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
  <path d="M2 3a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H2Z" />
  <path fill-rule="evenodd" d="M2 7.5h16l-.811 7.71a2 2 0 0 1-1.99 1.79H4.802a2 2 0 0 1-1.99-1.79L2 7.5Zm5.22 1.72a.75.75 0 0 1 1.06 0L10 10.94l1.72-1.72a.75.75 0 1 1 1.06 1.06L11.06 12l1.72 1.72a.75.75 0 1 1-1.06 1.06L10 13.06l-1.72 1.72a.75.75 0 0 1-1.06-1.06L8.94 12l-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
</svg>

          </button>
        </div>
      </transition-group>

      <!-- Empty State -->
      <p v-if="!todayPlan?.tasks?.length" class="text-sm text-gray-600 italic">
        Nothing for today!
      </p>

      <!-- add new task -->
      <div class="mt-4 flex gap-2">
        <input
          v-model="newTask"
          @keyup.enter="addTask"
          type="text"
          placeholder="add new task...."
          class="flex-1 px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-700"
        /> *ੈ✩‧₊˚
        <button
          @click="addTask"
          class="px-4 py-2 bg-blue-200 text-black text-sm rounded hover:bg-blue-400 transition"
        >
          Add
        </button>
      </div>
    </div>

    <!-- Set reminder -->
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
          {{ saving ? 'Saving…' : 'Set Reminder' }}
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

const props = defineProps({
  plans: Object,
  currentMonth: Number,
  currentYear: Number,
});

const selectedDay = ref(null);
const dayNotes = ref('');
const saving = ref(false);
const saved = ref(false);
const newTask = ref('');

const today = new Date();
const monthNames = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

// Compute dynamic values
const daysInMonth = computed(() => new Date(props.currentYear, props.currentMonth + 1, 0).getDate());
const offset = computed(() => new Date(props.currentYear, props.currentMonth, 1).getDay());

const isToday = (day) => {
  return today.getDate() === day &&
         today.getMonth() === props.currentMonth &&
         today.getFullYear() === props.currentYear;
};

const isTodayMonth = computed(() => 
  props.currentYear === today.getFullYear() && 
  props.currentMonth === today.getMonth()
);

const formatDate = (day) => {
  return `${props.currentYear}-${String(props.currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
};

const hasPlan = (day) => !!props.plans[formatDate(day)];
const plan = (day) => props.plans[formatDate(day)] ?? { notes: '', tasks: [] };
const todayPlan = computed(() => plan(today.getDate()));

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

// === sticky note like effect ===
const addTask = () => {
  if (!newTask.value.trim()) return;

  const updatedTasks = [
    ...(todayPlan.value.tasks || []),
    { text: newTask.value.trim(), done: false }
  ];

  saveTasks(updatedTasks);
  newTask.value = '';
};

const toggleTask = (index, done) => {
  const updatedTasks = [...todayPlan.value.tasks];
  updatedTasks[index].done = done;
  saveTasks(updatedTasks);
};

// NEW: DELETE TASK
const deleteTask = (index) => {
  if (!confirm('Delete this task?')) return;

  const updatedTasks = todayPlan.value.tasks.filter((_, i) => i !== index);
  saveTasks(updatedTasks);
};

// === SAVE TASKS ===
const saveTasks = (tasks) => {
  const form = useForm({
    date: formatDate(today.getDate()),
    notes: todayPlan.value.notes || '',
    tasks: tasks,
  });

  form.post(route('plan.store'), {
    preserveScroll: true,
    onFinish: () => location.reload(),
  });
};

// Navigation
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
  if (props.currentYear === today.getFullYear() && props.currentMonth === today.getMonth()) {
    selectedDay.value = today.getDate();
    dayNotes.value = plan(today.getDate()).notes ?? '';
  }
});
</script>

<style scoped>
.min-h-28 { min-height: 7rem; }
.line-clamp-2 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

/* Fade animation for delete */
.fade-enter-active, .fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
