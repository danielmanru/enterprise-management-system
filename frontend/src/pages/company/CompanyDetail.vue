<script setup lang="ts">
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { Icon } from "@iconify/vue";
import { onMounted } from "vue";
import { Button } from "@/components/ui/button";
import { useCompanyStore } from "@/stores/company";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useAuthstore } from "@/stores/auth";
import { storeToRefs } from "pinia";

const userCompanyAccess = useUserCompanyAccessStore();
const company = useCompanyStore();
const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Company";

const breadcrumb = useBreadcrumbStore();

onMounted(async () => {
  breadcrumb.set([
    {
      label: "Company",
    },
  ]);

  const companyId = userCompanyAccess.selected?.company.id;
  await Promise.allSettled([
    company.countCompanyBranches(companyId ?? ""),
    company.countCompanyDepartments(companyId ?? ""),
    company.countCompanyPositions(companyId ?? ""),
    company.countCompanyEmployees(companyId ?? ""),
  ]);
});
</script>

<template>
  <div class="flex flex-col flex-1 gap-[20px]">
    <div
      class="p-[15px] flex flex-col items-center md:items-start gap-[30px]"
      v-if="userCompanyAccess.selected"
    >
      <div class="w-fit">
        <p class="font-bold text-[16px]">Company Detail</p>
      </div>
      <div class="w-fit h-fit flex gap-[20px] flex-col md-flex-row">
        <div class="flex flex-1 justify-center md:justify-start">
          <img
            src="https://res.cloudinary.com/df9r7fwib/image/upload/v1767277446/company-logo-dummy.png"
            class="h-[100px] w-[100px] object-contain"
          />
        </div>
        <div class="flex flex-col gap-[10px] px-[20px]">
          <p class="font-bold text=[13px]">
            {{ userCompanyAccess.selected.company.name }}
          </p>
          <div class="flex gap-[10px]">
            <Icon icon="lucide:map-pin" style="width: 20px; height: 20px" />
            <p class="text=[13px]">
              {{ userCompanyAccess.selected.company.address }}
            </p>
          </div>
          <div class="flex gap-[10px]">
            <Icon icon="lucide:phone" style="width: 20px; height: 20px" />
            <p class="text=[13px]">
              {{ userCompanyAccess.selected.company.phone }}
            </p>
          </div>
          <p
            class="text=[13px]"
            v-if="userCompanyAccess.selected.company.is_active"
          >
            Active
          </p>
          <p
            class="text=[13px]"
            v-if="!userCompanyAccess.selected.company.is_active"
          >
            Inactive
          </p>
        </div>
      </div>
      <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-[10px] p-[10px]"
      >
        <RouterLink :to="{ name: 'BranchesList' }">
          <Button
            variant="outline"
            class="flex flex-col gap-[20px] px-[10px] py-[10px] w-[214px] h-fit hover:cursor-pointer bg-[#8EC9A9] text-white"
          >
            <div class="w-full h-fit">
              <p class="text-left font-normal">Branch</p>
            </div>
            <div
              class="flex justify-between w-full"
              v-if="company.branchesCount"
            >
              <p class="font-bold text-[13px]">{{ company.branchesCount }}</p>
              <Icon
                icon="lucide:chevron-right"
                style="width: 20px; height: 20px"
              />
            </div>
          </Button>
        </RouterLink>
        <RouterLink :to="{ name: 'DepartmentList' }">
          <Button
            variant="outline"
            class="flex flex-col gap-[20px] px-[10px] py-[10px] w-[214px] h-fit hover:cursor-pointer bg-[#8EC9A9] text-white"
            :disable="company.branchesCount == null"
          >
            <div class="w-full h-fit">
              <p class="text-left font-normal">Departments</p>
            </div>
            <div
              class="flex justify-between w-full"
              v-if="company.departmentsCount"
            >
              <p class="font-bold text-[13px]">
                {{ company.departmentsCount }}
              </p>
              <Icon
                icon="lucide:chevron-right"
                style="width: 20px; height: 20px"
              />
            </div>
          </Button>
        </RouterLink>
        <RouterLink :to="{ name: 'PositionsList' }">
          <Button
            variant="outline"
            class="flex flex-col gap-[20px] px-[10px] py-[10px] w-[214px] h-fit hover:cursor-pointer bg-[#8EC9A9] text-white"
            :disable="company.branchesCount == null"
          >
            <div class="w-full h-fit">
              <p class="text-left font-normal">Positions</p>
            </div>
            <div
              class="flex justify-between w-full"
              v-if="company.positionsCount"
            >
              <p class="font-bold text-[13px]">{{ company.positionsCount }}</p>
              <Icon
                icon="lucide:chevron-right"
                style="width: 20px; height: 20px"
              />
            </div>
          </Button>
        </RouterLink>
        <RouterLink :to="{ name: 'EmployeesList' }">
          <Button
            variant="outline"
            class="flex flex-col gap-[20px] px-[10px] py-[10px] w-[214px] h-fit hover:cursor-pointer bg-[#8EC9A9] text-white"
            :disable="company.branchesCount == null"
          >
            <div class="w-full h-fit">
              <p class="text-left font-normal">Employees</p>
            </div>
            <div
              class="flex justify-between w-full"
              v-if="company.employeesCount"
            >
              <p class="font-bold text-[13px]">{{ company.employeesCount }}</p>
              <Icon
                icon="lucide:chevron-right"
                style="width: 20px; height: 20px"
              />
            </div>
          </Button>
        </RouterLink>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
