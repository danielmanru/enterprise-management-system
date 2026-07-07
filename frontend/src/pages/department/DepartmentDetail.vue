<script setup lang="ts">
import axiosClient from "@/axios";
import AlertDialog from "@/components/ui/alert-dialog/AlertDialog.vue";
import AlertDialogAction from "@/components/ui/alert-dialog/AlertDialogAction.vue";
import AlertDialogCancel from "@/components/ui/alert-dialog/AlertDialogCancel.vue";
import AlertDialogContent from "@/components/ui/alert-dialog/AlertDialogContent.vue";
import AlertDialogDescription from "@/components/ui/alert-dialog/AlertDialogDescription.vue";
import AlertDialogFooter from "@/components/ui/alert-dialog/AlertDialogFooter.vue";
import AlertDialogHeader from "@/components/ui/alert-dialog/AlertDialogHeader.vue";
import AlertDialogTitle from "@/components/ui/alert-dialog/AlertDialogTitle.vue";
import AlertDialogTrigger from "@/components/ui/alert-dialog/AlertDialogTrigger.vue";
import Button from "@/components/ui/button/Button.vue";

import { useAuthstore } from "@/stores/auth";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useDepartmentStore } from "@/stores/department";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { Icon } from "@iconify/vue";
import {
  useMutation,
  useQuery,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import { storeToRefs } from "pinia";

import { ref, watchEffect } from "vue";
import { useRoute, useRouter } from "vue-router";
import { toast } from "vue-sonner";

defineProps<{
  departmentId: string;
}>();

const route = useRoute();
const departmentId = route.params.departmentId;

const breadcrumbLabel = ref<string>("");

const departmentData = ref({
  company: "",
  branch: "",
  main_department: "",
  name: "",
  code: "",
  is_active: false,
});

const department = useDepartmentStore();
const getDepartment = async ({ queryKey }: QueryFunctionContext) => {
  const [, departmentId] = queryKey as ["departments", string];
  const res = await axiosClient.get(`/api/departments/${departmentId}`);
  (department.countDepartmentEmployees(departmentId),
    (breadcrumbLabel.value = res.data.data.name));
  departmentData.value.company = res.data.data.company.name;
  if (res.data.data.branch) {
    departmentData.value.branch = res.data.data.branch.name;
  }
  if (res.data.data.main_department) {
    departmentData.value.main_department = res.data.data.main_department.name;
  }
  departmentData.value.name = res.data.data.name;
  departmentData.value.code = res.data.data.code;
  departmentData.value.is_active = res.data.data.is_active;

  return res.data;
};

const getDepartmentQuery = useQuery({
  queryKey: ["departments", departmentId],
  queryFn: getDepartment,
});

// watch(getDepartmentQuery.data.value, (newData) => {
//   if (!newData) return;

//   departmentData.value.company = newData.data.data.company.name;
//   if (newData.data.data.branch) {
//     departmentData.value.branch = newData.data.data.branch.name;
//   }
//   if (newData.data.data.main_department) {
//     departmentData.value.main_department =
//       newData.data.data.main_department.name;
//   }
//   departmentData.value.name = newData.data.data.name;
//   departmentData.value.code = newData.data.data.code;
//   departmentData.value.is_active = newData.data.data.is_active;
// });

const router = useRouter();

const deleteDepartment = async (department_id: string) => {
  await axiosClient.delete(`/api/departments/${department_id}`);
};

const deleteDepartmentMutation = useMutation({
  mutationFn: deleteDepartment,
  onSuccess: () => {
    department.successDelete = true;
    router.replace({
      name: "DepartmentList",
    });
  },
  onError: (_err) => {
    toast.error("Failed to delete department");
  },
});

const handleDelete = (department_id: string) => {
  deleteDepartmentMutation.mutate(department_id);
};

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Departments";

watchEffect(() => {
  breadcrumb.set([
    {
      label: userCompanyAccess.selected?.company.name ?? "",
      to: "/company",
    },
    {
      label: "Department List",
      to: "/departments",
    },
    {
      label: breadcrumbLabel.value,
    },
  ]);
});
</script>
<template>
  <div
    v-if="getDepartmentQuery.data.value"
    class="flex flex-col p-[10px] gap-[15px] text-[13px] max-w-[1000px]"
  >
    <div class="flex justify-between">
      <p class="font-bold text-[16px]">Department Detail</p>
      <div class="flex gap-[10px] justify-center items-center">
        <RouterLink
          :to="{
            name: 'EditDepartment',
            query: {
              departmentId,
              department: departmentData.name,
            },
          }"
        >
          <Button
            variant="ghost"
            class="hover:cursor-pointer"
            :disabled="deleteDepartmentMutation.isPending.value"
          >
            <Icon
              icon="lucide:square-pen"
              style="width: 20px; height: 20px; color: #4c41e2"
            />
          </Button>
        </RouterLink>
        <AlertDialog>
          <AlertDialogTrigger as-child class="hover:cursor-pointer">
            <Button
              variant="ghost"
              :disabled="deleteDepartmentMutation.isPending.value"
            >
              <Icon
                icon="lucide:trash-2"
                style="width: 20px; height: 20px; color: #f60c0c"
              />
            </Button>
          </AlertDialogTrigger>
          <AlertDialogContent>
            <AlertDialogHeader>
              <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
              <AlertDialogDescription>
                <p>This action will move this department data to the trash.</p>
                <br />
                <p>You can restore it later.</p>
              </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
              <AlertDialogCancel>Cancel</AlertDialogCancel>
              <AlertDialogAction
                v-if="typeof departmentId === 'string'"
                @click="handleDelete(departmentId)"
                >Continue</AlertDialogAction
              >
            </AlertDialogFooter>
          </AlertDialogContent>
        </AlertDialog>
      </div>
    </div>
    <div class="flex flex-col gap-[10px]">
      <div v-if="departmentData.company" class="flex flex-col gap-[5px]">
        <p class="font-medium text-[14px]">Company</p>
        <div class="p-2 bg-muted rounded-[8px]">
          <p>{{ departmentData.company }}</p>
        </div>
      </div>
      <div v-if="departmentData.branch" class="flex flex-col gap-[5px]">
        <p class="font-medium text-[14px]">Branch</p>
        <div class="p-2 bg-muted rounded-[8px]">
          <p>{{ departmentData.branch }}</p>
        </div>
      </div>
      <div
        v-if="departmentData.main_department"
        class="flex flex-col gap-[5px]"
      >
        <p class="font-medium text-[14px]">Main Department</p>
        <div class="p-2 bg-muted rounded-[8px]">
          <p>{{ departmentData.main_department }}</p>
        </div>
      </div>
      <div v-if="departmentData.name" class="flex flex-col gap-[5px]">
        <p class="font-medium text-[14px]">Name</p>
        <div class="p-2 bg-muted rounded-[8px]">
          <p>{{ departmentData.name }}</p>
        </div>
      </div>
      <div v-if="departmentData.code" class="flex flex-col gap-[5px]">
        <p class="font-medium text-[14px]">Code</p>
        <div class="p-2 bg-muted rounded-[8px]">
          <p>{{ departmentData.code }}</p>
        </div>
      </div>
    </div>
    <div
      class="flex flex-col mt-[10px] gap-[15px]"
      v-if="department.employeesCount?.length !== 0"
    >
      <p class="font-bold text-[16px]">Positions</p>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[20px]">
        <div
          v-for="position in department.employeesCount"
          :key="position.id"
          class="flex flex-col p-[10px] gap-[10px] rounded-[8px] text-[13px] bg-[#8EC9A9] text-white"
        >
          <p class="font-bold">{{ position.name }}</p>

          <div class="flex justify-between">
            <span>Employees:</span>
            <span class="font-semibold">{{ position.employees_count }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
