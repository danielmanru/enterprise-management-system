<script setup lang="ts">
import { Button } from "@/components/ui/button";
import Input from "@/components/ui/input/Input.vue";
import Label from "@/components/ui/label/Label.vue";
import { useBreadcrumbStore, type Breadcrumb } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { ref } from "vue";

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();
const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Branches";

import { useBranchStore } from "@/stores/branch";
import { storeToRefs } from "pinia";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { useRoute, useRouter } from "vue-router";
import axiosClient from "@/axios";
import { useQuery, type QueryFunctionContext } from "@tanstack/vue-query";
import Checkbox from "@/components/ui/checkbox/Checkbox.vue";
import { useAuthstore } from "@/stores/auth";
import { toast } from "vue-sonner";

const branch = useBranchStore();

const form = ref({
  company: userCompanyAccess.selected?.company.name ?? "",
  name: "",
  address: "",
  phone: "",
  is_active: false,
});

const { validationErrors } = storeToRefs(branch);
const router = useRouter();

const route = useRoute();
const branchId = route.query.branchId;
const branchName = route.query.branch;

const getBranch = async ({ queryKey }: QueryFunctionContext) => {
  const [, branchId] = queryKey as ["branches", string];
  const res = await axiosClient.get(`/api/branches/${branchId}`);
  form.value.name = res.data.data.name;
  form.value.address = res.data.data.address;
  form.value.phone = res.data.data.phone;
  form.value.is_active = res.data.data.is_active;
  return res.data;
};

const getBranchQuery = useQuery({
  queryKey: ["branches", branchId],
  queryFn: getBranch,
  enabled: !!branchId, // Only fetch when branchId exists
});

const handleEditBranch = async () => {
  if (typeof branchId !== "string") return;
  try {
    await branch.editBranch(form.value, branchId);
    router.push({
      name: "BranchesList",
    });
  } catch (error) {
    toast.error("Failed to delete branch");
  }
};

const breadcrumbs: Breadcrumb[] = [
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Branch List",
    to: "/branches",
  },
];

if (branchName && typeof branchName === "string") {
  breadcrumbs.push({
    label: branchName,
    to: `/branches/branch/${branchId}`,
  });
}

breadcrumbs.push({
  label: "Edit Branch",
});

breadcrumb.set(breadcrumbs);
</script>

<template>
  <div class="max-w-[850px] flex flex-col px-[20px] py-[20px] gap-[30px]">
    <div class="w-full">
      <p class="font-bold text-[16px]">Edit Branch</p>
    </div>
    <form class="flex flex-col gap-[30px]" @submit.prevent="handleEditBranch">
      <div class="flex flex-col gap-[20px]">
        <div class="flex flex-col gap-[6px]">
          <Label for="company">Company</Label>
          <Input
            disabled
            id="company"
            type="text"
            placeholder="Company"
            v-model="form.company"
            class="disable:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
          />
        </div>
        <div class="flex flex-col gap-[6px]">
          <Label for="name">Name</Label>
          <Input
            id="name"
            type="text"
            placeholder="Branch Name"
            v-model="form.name"
          />
          <div class="text-sm text-red-600 mt-2" v-if="validationErrors.name">
            <div v-for="(msg, index) in validationErrors.name" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div class="flex flex-col gap-[6px]">
          <Label for="address">Address</Label>
          <Input
            id="address"
            type="text"
            placeholder="Address"
            v-model="form.address"
          />
          <div
            class="text-sm text-red-600 mt-2"
            v-if="validationErrors.address"
          >
            <div v-for="(msg, index) in validationErrors.address" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div class="flex flex-col gap-[6px]">
          <Label for="phone">Phone</Label>
          <Input
            id="phone"
            type="text"
            placeholder="Phone"
            v-model="form.phone"
          />
          <div class="text-sm text-red-600 mt-2" v-if="validationErrors.phone">
            <div v-for="(msg, index) in validationErrors.phone" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div class="flex flex-col gap-3">
          <Label for="terms">Active</Label>
          <Checkbox
            id="terms"
            v-model="form.is_active"
            class="border border-2 border-black"
          />
        </div>
      </div>
      <Button
        type="submit"
        :disabled="branch.loading || getBranchQuery.isLoading.value"
        class="px-[20px] py-[15px] m-auto bg-[#4C41E2] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#4C41E2]"
        ><Spinner v-if="branch.loading" />Save Changes</Button
      >
    </form>
  </div>
</template>

<style scoped></style>
