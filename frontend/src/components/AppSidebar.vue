<script setup lang="ts">
import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarHeader,
} from "@/components/ui/sidebar";

import { Icon } from "@iconify/vue";

import CompanySwitcher from "./CompanySwitcher.vue";
import { useAuthstore } from "@/stores/auth";
import { storeToRefs } from "pinia";

export interface SidebarItems {
  title: string;
  url: string;
  icon: string;
}

export interface SidebarGroup {
  groupLabel: string;
  groupItems: SidebarItems[];
}

defineProps<{
  items: SidebarGroup[];
}>();

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);
</script>

<template>
  <Sidebar
    collapsible="icon"
    variant="sidebar"
    class="outline-1 outline-[#8e8e8e]/20 top-(--nav-height) h-[calc(100svh-var(--nav-height))]! font-inter"
  >
    <SidebarContent>
      <SidebarHeader>
        <CompanySwitcher />
      </SidebarHeader>
      <SidebarGroup class="py-0" v-for="item in items">
        <SidebarGroupLabel class="text-[12px]">{{
          item.groupLabel
        }}</SidebarGroupLabel>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem
              v-for="groupItem in item.groupItems"
              :key="groupItem.title"
            >
              <SidebarMenuButton
                as-child
                :class="[
                  selectedSidebarMenu === groupItem.title
                    ? 'bg-white'
                    : 'hover:bg-white',
                ]"
              >
                <RouterLink :to="groupItem.url">
                  <Icon
                    :icon="groupItem.icon"
                    style="width: 20px; height: 20px"
                  />
                  <span class="text-[13px]">{{ groupItem.title }}</span>
                </RouterLink>
              </SidebarMenuButton>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>
    </SidebarContent>

    <!-- <div class="flex justify-end">
      
    </div> -->
  </Sidebar>
</template>
