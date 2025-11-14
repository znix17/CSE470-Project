<template>
  <div class="calendar-container">

    <div class="top-10 left-0 z-10">
      <button
        @click="weeklyOpen = !weeklyOpen"
        class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pink-300 to-purple-400 text-white rounded-bl-lg shadow-lg hover:from-pink-600 hover:to-purple-700 transition"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        Weekly Goals
        <svg :class="{'rotate-180': weeklyOpen}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
      <!-- Expanded panel -->
      <transition name="slide">
        <div v-if="weeklyOpen"
             class=" right-0 mt-2 w-80 bg-blue rounded-lg shadow-xl border p-4">
          <h4 class="font-bold text-lg mb-3 flex items-center">
            You got this!
            ₊✩‧₊˚౨ৎ˚₊✩‧₊
            <button @click.stop="addGoal" class="ml-auto text-green-600 hover:text-green-800">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </button>
          </h4>
      <transition-group name="fade" tag="div" class="space-y-2">
            <div v-for="(goal, idx) in weeklyGoals" :key="idx"
                 class="flex items-center gap-2 bg-gray-50 p-2 rounded">
              <input type="checkbox"
                     :checked="goal.done"
                     @change="toggleGoal(idx, $event.target.checked)"
                     class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500"/>
              <input v-model="weeklyGoals[idx].text"
                     @blur="saveWeeklyGoals"
                     @keyup.enter="saveWeeklyGoals"
                     class="flex-1 bg-transparent border-b border-transparent focus:border-indigo-500 focus:outline-none"
                     :class="{ 'line-through text-gray-500': goal.done }" />
              <button @click.stop="removeGoal(idx)" class="text-red-500 hover:text-red-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </transition-group>
          <p v-if="!weeklyGoals.length" class="text-sm text-gray-500 italic">
            Let's be productive this week! Click + to add goals (˶ᵔ ᵕ ᵔ˶)
          </p>

          <div class="mt-3 flex justify-end">
            <button @click="saveWeeklyGoals"
                    :disabled="savingWeekly"
                    class="px-3 py-1 bg-blue-300 text-white text-sm rounded hover:bg-blue-500 disabled:opacity-50">
              {{ savingWeekly ? 'Saving...' : 'Save' }}
            </button>
          </div>
        </div>
      </transition>
    </div>


    <!-- months -->
    <div class="flex items-center justify-between mb-4">
      <button @click="prevMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
        Prev
      </button>
      <h3 class="text-lg font-bold">
        {{ monthNames[currentMonth] }} {{ currentYear }}
      </h3>
      <button @click="nextMonth" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray nxt">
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
    <div v-if="isTodayMonth" class="mt-8 p-6 bg-purple-50 rounded-lg shadow-lg border-2 border-purple-50">
      <h3 class="text-lg font-bold text-black mb-3 flex items-center">
        <span class="mr-2">Here's what we have to do today!ᕙ(  •̀ ᗜ •́  )ᕗ</span>
        <span class="text-sm font-normal text-blue-400"></span>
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

          <!-- delete tasks -->
          <button
            @click.stop="deleteTask(index)"
            class="text-red-400 hover:text-red-600 transition"
            title="Delete task"
          >
           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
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
          class="flex-1 px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400"
        />*ੈ✩‧₊˚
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
                placeholder="Set reminders and events!"
                rows="2"></textarea>

      <div class="flex gap-2">
        <button @click="saveDay"
                :disabled="saving"
                class="px-4 py-2 bg-blue-100 text-black rounded hover:bg-blue-400">
          Save
        </button>
        <button @click="cancelEdit"
                class="px-4 py-2 bg-gray-200 text-black rounded hover:bg-gray-300">
          Cancel
              
        </button>
        𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼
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
  weeklyGoals:  Array,
});
// Weekly Goals 
const weeklyOpen = ref(false);
const weeklyGoals = ref([]);          
const savingWeekly = ref(false);
const selectedDay = ref(null);
const dayNotes = ref('');
const saving = ref(false);
const saved = ref(false);
const newTask = ref('');
//from props 
onMounted(() => {
  if (Array.isArray(props.weeklyGoals)) {
    weeklyGoals.value = props.weeklyGoals.map(g => ({
      text: g.text ?? g,   
      done: !!g.done
    }));
  }
});

// ───── Weekly Goal Helpers ─────
const addGoal = () => {
  weeklyGoals.value.push({ text: '', done: false });
};

const toggleGoal = (idx, done) => {
  weeklyGoals.value[idx].done = done;
  saveWeeklyGoals();
};
import { nextTick } from 'vue';
const removeGoal = async(idx) => {
  if (confirm('Delete this goal?')) {
    weeklyGoals.value.splice(idx, 1);
    await nextTick();
    saveWeeklyGoals();
  }
};

const saveWeeklyGoals = async () => {
  if (savingWeekly.value) return;
  savingWeekly.value = true;

  const validGoals = weeklyGoals.value
    .map(g => ({ text: (g.text || '').trim(), done: !!g.done }))
    .filter(g => g.text.length > 0);

  const form = useForm({ weekly_goals: validGoals });

  form.post(route('plan.weekly.store'), {
    preserveScroll: true,
    onSuccess: () => {
      savingWeekly.value = false;
     
      //alert(ok);
    },
    onError: (errors) => {
      savingWeekly.value = false;
      console.error('Weekly save error:', errors);
      alert('Save failed: ' + Object.values(errors).join(', '));
    },
  });
};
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
const plan = (day) => {
  const dateKey = formatDate(day);
  if (isToday(day)) {
    return todayPlan.value;
  }
  return props.plans[dateKey] ?? { notes: '', tasks: [] };
};
const todayPlan = ref({ notes: '', tasks: [] });


onMounted(() => {
  const todayKey = formatDate(today.getDate());
  const freshPlan = props.plans[todayKey] ?? { notes: '', tasks: [] };
  todayPlan.value = {
    notes: freshPlan.notes ?? '',
    tasks: Array.isArray(freshPlan.tasks) ? [...freshPlan.tasks] : []
  };

  // current month highlighted
  if (props.currentYear === today.getFullYear() && props.currentMonth === today.getMonth()) {
    selectedDay.value = today.getDate();
    dayNotes.value = todayPlan.value.notes ?? '';
  }
});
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
    onError: (errors) => {
      saving.value = false;
      console.error('Save day error:', errors);
      alert('Error saving notes: ' + JSON.stringify(errors));
    },
  });
};

// === sticky note like effect ===

const saveTasks = async (updatedTasks) => {
  
  todayPlan.value.tasks = updatedTasks;

  const form = useForm({
    date: formatDate(today.getDate()),
    notes: todayPlan.value.notes || '',
    tasks: updatedTasks,
  });

  // send to server
  form.post(route('plan.store'), {
    preserveScroll: true,
    preserveState: true,
    replace: true,
  
    onSuccess: () => {
      //will add if necessary
      //alert('Seize the Day!');
    },
    // On error: revert changes
    onError: (errors) => {
      console.error('Task save failed:', errors);
      alert('Failed to save task. Reverting...');
      // Re-fetch plans to revert
      window.location.reload();
    },
  });
};

const addTask = () => {
  if (!newTask.value.trim()) return;

  const newTaskObj = { text: newTask.value.trim(), done: false };
  const updatedTasks = [...(todayPlan.value.tasks || []), newTaskObj];

  saveTasks(updatedTasks);
  newTask.value = '';
};

const toggleTask = (index, done) => {
  const updatedTasks = [...todayPlan.value.tasks];
  updatedTasks[index].done = done;
  saveTasks(updatedTasks);
};

const deleteTask = (index) => {
  if (!confirm('Delete this task?')) return;

  const updatedTasks = todayPlan.value.tasks.filter((_, i) => i !== index);
  saveTasks(updatedTasks);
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


.fade-enter-active, .fade-leave-active {
  transition: all 0.3s ease;
}
/* Fade effect for the lists */
.fade-enter-active, .fade-leave-active { transition: all .25s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-8px); }


.slide-enter-active, .slide-leave-active { transition: all .3s ease; }
.slide-enter-from, .slide-leave-to { opacity: 0; transform: translateY(-12px); }
.fade-enter-from, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
