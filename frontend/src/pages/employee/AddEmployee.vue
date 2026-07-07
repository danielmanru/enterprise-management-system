<script setup lang="ts">
import AccountAndDetailsForm from "@/components/AccountAndDetailsForm.vue";

import { useAuthstore } from "@/stores/auth";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { storeToRefs } from "pinia";

const userCompanyAccess = useUserCompanyAccessStore();
const breadcrumb = useBreadcrumbStore();

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Employees";

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Employees List",
    to: "/employees",
  },
  {
    label: "Add Employee",
    // to: "/add",
  },
]);
</script>

<template>
  <div class="p-5">
    <AccountAndDetailsForm />
  </div>
</template>

<style scoped></style>
