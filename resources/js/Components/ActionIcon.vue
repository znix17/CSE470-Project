<script setup>
defineProps({
  name: { type: String, required: true },
  checked: Boolean,
});
</script>

<template>
  <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
    class="inline-block h-[1.1em] w-[1.1em] shrink-0 align-[-0.15em]">
    <g v-if="name === 'sun'">
      <circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5" />
    </g>
    <path v-else-if="name === 'moon'" d="M20.5 14A8.6 8.6 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z" />
    <g v-else-if="name === 'calendar'">
      <rect x="3" y="5" width="18" height="16" rx="3" /><path d="M7 3v4m10-4v4M3 10h18m-13 5h3" />
    </g>
    <g v-else-if="name === 'notes'">
      <path d="M5 3h14v12l-6 6H5zM13 21v-6h6M8 8h8m-8 4h6" />
    </g>
    <g v-else-if="name === 'list'">
      <path d="m3 6 2 2 3-4m3 3h10M3 14l2 2 3-4m3 3h10" />
    </g>
    <g v-else-if="name === 'pen'">
      <path d="m4 15 12-12 5 5L9 20l-6 1zM14 5l5 5" />
    </g>
    <g v-else-if="name === 'check'">
      <rect x="3" y="3" width="18" height="18" rx="4" /><path v-if="checked" d="m7 12 3 3 7-7" />
    </g>
  </svg>
</template>
