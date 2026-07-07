<script setup lang="ts">
import { ChevronsUpDown } from "lucide-vue-next";

import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";

import {
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  useSidebar,
} from "@/components/ui/sidebar";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { useRoute, useRouter } from "vue-router";

const userCompanyAccess = useUserCompanyAccessStore();

const { isMobile } = useSidebar();

const router = useRouter();
const route = useRoute();

function chooseCompany(companyId: string) {
  const company = userCompanyAccess.companyAccesses?.can_access_company.find(
    (company) => {
      return company.company.id === companyId;
    },
  );
  if (company && userCompanyAccess.selected) {
    userCompanyAccess.selected.company = company.company;
    userCompanyAccess.selected.roles = company.roles;
    userCompanyAccess.selected.selectedRole = "";

    if (route.name === "CompanyDetail") {
      router.go(0);
    } else {
      router.replace({
        name: "Home",
      });
    }
  }
}
</script>

<template>
  <SidebarMenu>
    <SidebarMenuItem>
      <DropdownMenu>
        <DropdownMenuTrigger as-child>
          <SidebarMenuButton
            size="lg"
            class="bg-white data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground hover:cursor-pointer"
          >
            <div
              class="flex aspect-square size-8 items-center justify-center rounded-[8px] text-sidebar-primary-foreground"
            >
              <img
                src="https://res.cloudinary.com/df9r7fwib/image/upload/v1767277446/company-logo-dummy.png"
                class="w-full h-full object-contain"
              />
            </div>
            <div class="flex-1 text-left text-sm">
              <span class="truncate font-medium">
                {{ userCompanyAccess.selected?.company.name }}
              </span>
            </div>
            <ChevronsUpDown class="ml-auto" />
          </SidebarMenuButton>
        </DropdownMenuTrigger>
        <DropdownMenuContent
          class="w-[--reka-dropdown-menu-trigger-width] min-w-56 rounded-lg"
          align="start"
          :side="isMobile ? 'bottom' : 'right'"
          :side-offset="4"
        >
          <DropdownMenuLabel class="text-xs text-muted-foreground">
            Companies
          </DropdownMenuLabel>
          <DropdownMenuItem
            v-for="company in userCompanyAccess.companyAccesses
              ?.can_access_company"
            :key="company.company.id"
            class="p-[10px] hover:cursor-pointer"
            @click="chooseCompany(company.company.id)"
          >
            <div
              class="flex aspect-square size-6 items-center justify-center rounded-[8px] text-sidebar-primary-foreground"
            >
              <img
                src="https://res.cloudinary.com/df9r7fwib/image/upload/v1767277446/company-logo-dummy.png"
                class="w-full h-full object-contain"
              />
            </div>
            {{ company.company.name }}
          </DropdownMenuItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </SidebarMenuItem>
  </SidebarMenu>
</template>
