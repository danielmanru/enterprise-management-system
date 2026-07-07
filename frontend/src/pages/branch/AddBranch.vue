<script setup lang="ts">
import { Button } from "@/components/ui/button";
import Input from "@/components/ui/input/Input.vue";
import Label from "@/components/ui/label/Label.vue";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { ref } from "vue";

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Branches";

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Branch List",
    to: "/branches",
  },
  {
    label: "Add Branch",
    // to: "/branches/add",
  },
]);

const form = ref({
  company: "",
  name: "",
  address: "",
  phone: "",
});

form.value.company = userCompanyAccess.selected?.company.name ?? "";

import { useBranchStore } from "@/stores/branch";
import { storeToRefs } from "pinia";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { useRouter } from "vue-router";
import { useAuthstore } from "@/stores/auth";
import { toast } from "vue-sonner";

const branch = useBranchStore();

const handleAddBranch = async () => {
  if (!userCompanyAccess.selected) return;
  try {
    await branch.addBranch(form.value, userCompanyAccess.selected.company.id);
    router.push({
      name: "BranchesList",
    });
  } catch (error) {
    toast.error("Failed to add branch");
  }
};

const { validationErrors } = storeToRefs(branch);
const router = useRouter();
</script>

<template>
  <div class="max-w-[850px] flex flex-col px-[20px] py-[20px] gap-[30px]">
    <div class="w-full">
      <p class="font-bold text-[16px]">Add Branch</p>
    </div>
    <form class="flex flex-col gap-[30px]" @submit.prevent="handleAddBranch">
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
      </div>
      <Button
        type="submit"
        :disabled="branch.loading"
        class="px-[20px] py-[15px] m-auto bg-[#2caa2c] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#2caa2c]"
        ><Spinner v-if="branch.loading" />Add</Button
      >
    </form>
  </div>
</template>

<style scoped></style>
