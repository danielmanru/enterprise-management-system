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
import { usePositionStore } from "@/stores/position";
import { toast } from "vue-sonner";

const userCompanyAccess = useUserCompanyAccessStore();
const breadcrumb = useBreadcrumbStore();
const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Positions";

const form = ref({
  company: "",
  branch: "",
  main_department: "",
  sub_department: "",
  name: "",
});

const position = usePositionStore();

const { validationErrors } = storeToRefs(position);
const router = useRouter();

const route = useRoute();
const positionId = route.query.positionId;
const positionName = route.query.position;

const getPosition = async ({ queryKey }: QueryFunctionContext) => {
  const [, positionId] = queryKey as ["positions", string];
  const res = await axiosClient.get(`/api/positions/${positionId}`);
  const result = res.data.data;
  form.value.company = result.company_name;
  form.value.branch = result.branch_name;
  form.value.main_department = result.department.main_department
    ? result.department.main_department.name
    : result.department.name;
  form.value.sub_department = result.department.main_department
    ? result.department.name
    : null;
  form.value.name = result.name;
  return res.data;
};

const getPositionQuery = useQuery({
  queryKey: ["positions", positionId],
  queryFn: getPosition,
});

const handleEditPosition = async () => {
  if (typeof positionId !== "string") return;
  try {
    await position.editPosition(form.value, positionId);
    router.replace({
      name: "PositionsList",
    });
  } catch (error) {
    toast.error("Failed to edit position");
  }
};

const breadcrumbs: Breadcrumb[] = [
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Positions List",
    to: "/positions",
  },
];

if (positionName && typeof positionName === "string") {
  breadcrumbs.push({
    label: positionName,
    to: `/positions/position/${positionId}`,
  });
}

breadcrumbs.push({
  label: "Edit Position",
});

breadcrumb.set(breadcrumbs);
</script>

<template>
  <div class="max-w-[850px] flex flex-col p-[20px] gap-[30px] text-[13px]">
    <div class="w-full">
      <p class="font-bold text-[16px]">Edit Position</p>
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
        <Label for="department">Department</Label>
        <Input
          disabled
          id="department"
          type="text"
          placeholder="Null"
          v-model="form.main_department"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <div class="flex flex-col gap-[6px]">
        <Label for="sub_department">Sub Department</Label>
        <Input
          disabled
          id="sub_department"
          type="text"
          placeholder="Null"
          v-model="form.sub_department"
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
      <Button
        @click="handleEditPosition"
        :disabled="position.loading || getPositionQuery.isFetching.value"
        class="px-[20px] py-[15px] m-auto bg-[#4C41E2] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#4C41E2]"
        ><Spinner v-if="position.loading" />Save Changes</Button
      >
    </div>
  </div>
</template>

<style scoped></style>
