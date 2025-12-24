<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true
    }
});
</script>

<template>
  <div class="flex justify-center space-x-1 mt-4">
    <template v-for="(link, index) in links" :key="index">
      <Link
        v-if="link && link.url"
        :href="link.url"
        v-html="link.label"
        class="px-4 py-2 border rounded bg-white hover:bg-gray-100"
        :class="{ 'bg-blue-500 text-white': link.active }"
      />

      <!-- Disabled link -->
      <span
        v-else
        v-html="link?.label"
        class="px-4 py-2 border rounded opacity-50 cursor-not-allowed"
      />
    </template>
  </div>
</template>

