<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ScheduleEditor from '@/Components/ScheduleEditor.vue';
defineOptions({ layout: AuthenticatedLayout });
defineProps({ schedule: Object });
</script>

<template><ScheduleEditor :schedule="schedule" /></template>
