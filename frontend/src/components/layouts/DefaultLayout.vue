<script setup lang="ts">
import NavigationBar from "@/components/NavigationBar.vue";
import AppSidebar, { type SidebarGroup } from "@/components/AppSidebar.vue";
import {
  SidebarProvider,
  SidebarInset,
  SidebarTrigger,
} from "@/components/ui/sidebar";
import { onBeforeMount, watch } from "vue";

import { useRouter } from "vue-router";
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbSeparator,
  BreadcrumbPage,
} from "@/components/ui/breadcrumb";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useAuthstore } from "@/stores/auth";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { useUserStore } from "@/stores/user";
import { storeToRefs } from "pinia";
import "vue-sonner/style.css";
import { Toaster } from "@/components/ui/sonner";

const auth = useAuthstore();
const router = useRouter();
const user = useUserStore();

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();
onBeforeMount(async () => {
  await auth.checkAuhtentication();
  await user.getProfile();
  await userCompanyAccess.getCompanyAccess(user.profile?.id);
});

const { isLogged } = storeToRefs(auth);

watch(isLogged, () => {
  if (!isLogged) {
    router.replace({ name: "Login" });
  }
});

const sidebarItems: SidebarGroup[] = [
  {
    groupLabel: "Company",
    groupItems: [
      {
        title: "Company",
        url: "/company",
        icon: "lucide:building",
      },
      {
        title: "Branches",
        url: "/branches",
        icon: "mdi:flowchart-outline",
      },
      {
        title: "Departments",
        url: "/departments",
        icon: "fe:building",
      },
      {
        title: "Positions",
        url: "/positions",
        icon: "mdi:account-tie",
      },
      {
        title: "Employees",
        url: "/employees",
        icon: "fluent:people-team-32-regular",
      },
    ],
  },
];

const { companyAccesses } = storeToRefs(userCompanyAccess);

watch(
  () => auth.sessionExpired,
  (sessionExpired) => {
    if (sessionExpired) {
      router.replace({
        name: "Login",
      });
    }
  },
);
</script>

<template>
  <div
    :style="{ '--nav-height': '60px' }"
    v-if="auth.isLogged && companyAccesses"
  >
    <SidebarProvider class="flex flex-col font-inter h-screen overflow-hidden">
      <NavigationBar />

      <div class="flex flex-1 h-screen overflow-hidden">
        <AppSidebar :items="sidebarItems" />

        <SidebarInset class="flex flex-1 flex-col overflow-hidden">
          <div class="sticky top-0 z-40 flex h-14 items-center gap-4 px-6">
            <SidebarTrigger class="hover:cursor-pointer" />
            <Breadcrumb>
              <BreadcrumbList>
                <template
                  v-for="(item, index) in breadcrumb.items"
                  :key="index"
                >
                  <BreadcrumbItem>
                    <BreadcrumbLink v-if="item.to" :href="item.to">
                      {{ item.label }}
                    </BreadcrumbLink>
                    <BreadcrumbPage v-else>
                      {{ item.label }}
                    </BreadcrumbPage>
                  </BreadcrumbItem>

                  <BreadcrumbSeparator
                    v-if="index < (breadcrumb.items?.length ?? 1) - 1"
                  />
                </template>
              </BreadcrumbList>
            </Breadcrumb>
          </div>
          <main class="flex-1 overflow-y-auto px-6">
            <RouterView />
          </main>
        </SidebarInset>
      </div>
      <Toaster position="top-center" />
    </SidebarProvider>
  </div>
</template>

<style scoped></style>
