<script setup lang="ts">
import AccountAndDetailsForm from "@/components/AccountAndDetailsForm.vue";
import EducationForm from "@/components/EducationForm.vue";
import PersonalInformation from "@/components/PersonalInformation.vue";
import { Button } from "@/components/ui/button";

import WorkExperienceForm from "@/components/WorkExperienceForm.vue";
import { useAuthstore } from "@/stores/auth";
import { useBreadcrumbStore, type Breadcrumb } from "@/stores/breadcrumb";
import { useEmployeeStore } from "@/stores/employee";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { Icon } from "@iconify/vue";
import { storeToRefs } from "pinia";
import { onMounted } from "vue";
import { useRoute } from "vue-router";
import { toast } from "vue-sonner";

const employee = useEmployeeStore();
const { updateEmployeeStep } = storeToRefs(employee);
const userCompanyAccess = useUserCompanyAccessStore();
const breadcrumb = useBreadcrumbStore();

const route = useRoute();

const userId = route.query.userId ?? "";
const userName = route.query.userName;

const breadcrumbs: Breadcrumb[] = [
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Employee List",
    to: "/employees",
  },
];

if (userName && typeof userName === "string") {
  breadcrumbs.push({
    label: userName,
    to: `/employees/employee/${userId}`,
  });
}

breadcrumbs.push({
  label: "Edit Employee",
});

breadcrumb.set(breadcrumbs);

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Employees";

function selectMenu(key: string) {
  employee.selectedStep = key;
}

// employee.updateEmployeeStep.user = true;
// employee.updateEmployeeStep.employment_details = true;
// employee.updateEmployeeStep.personal_information = true;
// employee.updateEmployeeStep.education = true;
// employee.updateEmployeeStep.work_experience = true;
// employee.updateEmployeeStep.summary = true;

onMounted(() => {
  if (employee.successCreate) {
    toast.success("Employee data has been recorded");
    employee.successCreate = false;
  }
});
</script>

<template>
  <div class="flex w-full max-w-[1000px] flex-col gap-[10px] p-5">
    <p class="font-bold text-[16px]">Employee Data</p>
    <div class="mt-2 flex w-full flex-1 flex-col gap-5 lg:flex-row">
      <div
        class="flex h-fit w-full shrink-0 flex-col gap-[10px] lg:max-w-[300px]"
      >
        <template v-for="(value, key, index) in updateEmployeeStep" :key="key">
          <Button
            variant="ghost"
            class="flex w-full justify-between gap-3 hover:cursor-pointer"
            @click="selectMenu(key)"
          >
            <p
              class="min-w-0 truncate text-left font-bold"
              :class="
                employee.selectedStep === key ? 'text-[#0077CC]' : 'text-black'
              "
            >
              {{ index + 1 }}.
              {{
                key.replace(/_/g, " ").replace(/\b\w/g, (c) => c.toUpperCase())
              }}
            </p>
            <Icon
              icon="lucide:square-check-big"
              class="shrink-0"
              :style="{
                width: '20px',
                height: '20px',
                color: value ? '#2CAA2C' : 'black',
              }"
            />
          </Button>
        </template>
      </div>

      <div class="min-w-0 flex-1">
        <AccountAndDetailsForm
          v-if="employee.selectedStep === 'account_and_employment_details'"
          :forEdit="true"
        />
        <PersonalInformation
          v-if="employee.selectedStep === 'personal_information'"
          :forEdit="true"
        />
        <EducationForm
          v-if="employee.selectedStep === 'education'"
          :forEdit="true"
        />
        <WorkExperienceForm
          v-if="employee.selectedStep === 'work_experience'"
          :forEdit="true"
        />
      </div>
    </div>
  </div>
</template>

<style scoped></style>
