<script setup lang="ts">
import Input from "@/components/ui/input/Input.vue";
import Label from "@/components/ui/label/Label.vue";
import { useBreadcrumbStore, type Breadcrumb } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { ref } from "vue";
import { Button } from "@/components/ui/button";
import { storeToRefs } from "pinia";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { useAuthstore } from "@/stores/auth";
import { useQuery, type QueryFunctionContext } from "@tanstack/vue-query";
import axiosClient from "@/axios";
import { useRoute, useRouter } from "vue-router";
import { useDepartmentStore } from "@/stores/department";
import Checkbox from "@/components/ui/checkbox/Checkbox.vue";
import { toast } from "vue-sonner";

const userCompanyAccess = useUserCompanyAccessStore();
const breadcrumb = useBreadcrumbStore();
const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Departments";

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
    label: "Edit Department",
    // to: "/departments/edit",
  },
]);

const form = ref({
  company: "",
  branch: "",
  main_department: "",
  name: "",
  code: "",
  is_active: false,
});

const department = useDepartmentStore();

const { validationErrors } = storeToRefs(department);
const router = useRouter();

const route = useRoute();
const departmentId = route.query.departmentId;
const departmentName = route.query.department;

const getBranch = async ({ queryKey }: QueryFunctionContext) => {
  const [, departmentId] = queryKey as ["departments", string];
  const res = await axiosClient.get(`/api/departments/${departmentId}`);
  form.value.company = res.data.data.company.name;
  if (res.data.data.branch) {
    form.value.branch = res.data.data.branch.name;
  }
  if (res.data.data.main_department) {
    form.value.main_department = res.data.data.main_department.name;
  }
  form.value.name = res.data.data.name;
  form.value.code = res.data.data.code;
  form.value.is_active = res.data.data.is_active;
  return res.data;
};

const getDepartmentQuery = useQuery({
  queryKey: ["departments", departmentId],
  queryFn: getBranch,
});

const handleEditDepartment = async () => {
  if (typeof departmentId !== "string") return;
  try {
    await department.editDepartment(form.value, departmentId);
    router.push({
      name: "DepartmentList",
    });
  } catch (error) {
    toast.error("Event has not been created");
  }
};

const breadcrumbs: Breadcrumb[] = [
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Department List",
    to: "/departments",
  },
];

if (departmentName && typeof departmentName === "string") {
  breadcrumbs.push({
    label: departmentName,
    to: `/departments/department/${departmentId}`,
  });
}

breadcrumbs.push({
  label: "Edit Department",
});

breadcrumb.set(breadcrumbs);
</script>

<template>
  <div
    class="max-w-[850px] flex flex-col px-[20px] py-[20px] gap-[30px] text-[13px]"
  >
    <div class="w-full">
      <p class="font-bold text-[16px]">Edit Department</p>
    </div>
    <div class="flex flex-col gap-[20px]">
      <div class="flex flex-col gap-[6px]">
        <Label for="company">Company</Label>
        <Input
          disabled
          id="company"
          type="text"
          placeholder="Null"
          v-model="form.company"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <div class="flex flex-col gap-[6px]">
        <Label for="branch">Branch</Label>
        <Input
          disabled
          id="branch"
          type="text"
          placeholder="Null"
          v-model="form.branch"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <div class="flex flex-col gap-[6px]">
        <Label for="branch">Main Department</Label>
        <Input
          disabled
          id="branch"
          type="text"
          placeholder="Null"
          v-model="form.main_department"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <div class="flex flex-col gap-[6px]">
        <Label for="name">Department Name</Label>
        <Input id="name" type="text" placeholder="Name" v-model="form.name" />
        <div class="text-sm text-red-600 mt-2" v-if="validationErrors.name">
          <div v-for="(msg, index) in validationErrors.name" :key="index">
            {{ msg }}
          </div>
        </div>
      </div>
      <div class="flex flex-col gap-[6px]">
        <Label for="code">Department Code</Label>
        <Input id="code" type="text" placeholder="Code" v-model="form.code" />
        <div class="text-sm text-red-600 mt-2" v-if="validationErrors.code">
          <div v-for="(msg, index) in validationErrors.code" :key="index">
            {{ msg }}
          </div>
        </div>
      </div>
      <div class="flex gap-[20px] justify-start items-center">
        <Label for="inactive">Active</Label>
        <Checkbox
          class="border border-2 border-black"
          id="inactive"
          v-model="form.is_active"
        />
      </div>
    </div>
    <Button
      @click="handleEditDepartment"
      :disabled="department.loading || getDepartmentQuery.isLoading.value"
      class="px-[20px] py-[15px] m-auto bg-[#4C41E2] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#4C41E2]"
      ><Spinner v-if="department.loading" />Save Changes</Button
    >
  </div>
</template>

<style scoped></style>
