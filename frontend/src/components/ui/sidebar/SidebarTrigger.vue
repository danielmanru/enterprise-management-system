<script setup lang="ts">
import type { HTMLAttributes } from "vue";
import { Icon } from "@iconify/vue";
import { cn } from "@/lib/utils";
import { Button } from "@/components/ui/button";
import { useSidebar } from "./utils";

const props = defineProps<{
  class?: HTMLAttributes["class"];
}>();

const { open, toggleSidebar, isMobile } = useSidebar();
</script>

<template>
  <Button
    data-sidebar="trigger"
    data-slot="sidebar-trigger"
    variant="ghost"
    size="icon"
    :class="cn('min-h-7 min-w-7', props.class)"
    @click="toggleSidebar"
  >
    <Icon
      :icon="
        isMobile
          ? 'lucide:sidebar-open'
          : open
            ? 'lucide:sidebar-close'
            : 'lucide:sidebar-open'
      "
      style="width: 24px; height: 24px"
    />
    <span class="sr-only">Toggle Sidebar</span>
  </Button>
</template>
