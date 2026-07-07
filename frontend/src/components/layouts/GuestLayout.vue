<template>
  <div
    class="flex min-h-full flex-1 flex-col justify-center px-6 py-12 lg:px-8"
  >
    <div class="flex justify-center scale-200 sm:mx-auto sm:w-full sm:max-w-sm">
      <Building2 />
    </div>
    <slot></slot>
  </div>
</template>

<script setup lang="ts">
import { Building2 } from "lucide-vue-next";
</script>

<style scoped></style>
