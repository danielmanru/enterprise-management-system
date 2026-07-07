<script setup lang="ts">
import axiosClient from "@/axios";
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@/components/ui/alert-dialog";
import Button from "@/components/ui/button/Button.vue";
import { useAuthstore } from "@/stores/auth";
import { useBranchStore } from "@/stores/branch";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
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
  branchId: string;
}>();

const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Branches";
const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

const branch = useBranchStore();
const breadcrumbLabel = ref<string>("");

const route = useRoute();
const branchId = route.params.branchId;

const getBranch = async ({ queryKey }: QueryFunctionContext) => {
  const [, branchId] = queryKey as ["branches", string];
  const res = await axiosClient.get(`/api/branches/${branchId}`);
  breadcrumbLabel.value = res.data.data.name;
  await Promise.allSettled([
    branch.countBranchPositions(branchId),
    branch.countBranchEmployees(branchId),
    branch.getBranchDepartments(branchId),
  ]);
  return res.data;
};

const getBranchQuery = useQuery({
  queryKey: ["branches", branchId],
  queryFn: getBranch,
});

watchEffect(() => {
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
      label: breadcrumbLabel.value,
    },
  ]);
});

const router = useRouter();

const deleteBranch = async (branch_id: string) => {
  await axiosClient.delete(`/api/branches/${branch_id}`);
};

const deleteBranchMutation = useMutation({
  mutationFn: deleteBranch,
  onSuccess: () => {
    branch.successDelete = true;
    router.replace({
      name: "BranchesList",
    });
  },
  onError: (_err) => {
    toast.error("Failed to delete branch");
  },
});

const handleDelete = (branch_id: string) => {
  deleteBranchMutation.mutate(branch_id);
};
</script>

<template>
  <div
    v-if="getBranchQuery.data.value"
    class="flex flex-col px-[20px] py-[20px] gap-[30px] max-w-[700px]"
  >
    <div class="w-full flex justify-between">
      <p class="font-bold text-[16px]">Branch Detail</p>
      <RouterLink
        :to="{
          name: 'EditBranch',
          query: {
            branchId,
            branch: getBranchQuery.data.value.data.name,
          },
        }"
      >
        <Button
          :disabled="deleteBranchMutation.isPending.value"
          class="px-[10px] py-[10px] bg-[#4C41E2] hover:bg-[#4C41E2] hover:cursor-pointer hover:opacity-90 text-white w-[70px]"
          >Edit</Button
        >
      </RouterLink>
    </div>
    <div class="flex flex-col gap-[10px] text-[13px]">
      <div class="flex justify-between w-full">
        <div class="flex flex-col gap-[10px]">
          <p class="font-bold">{{ getBranchQuery.data.value.data.name }}</p>
          <div class="flex gap-[10px]">
            <Icon icon="lucide:map-pin" style="width: 20px; height: 20px" />
            <p>{{ getBranchQuery.data.value.data.address }}</p>
          </div>
          <div class="flex gap-[10px]">
            <Icon icon="lucide:phone" style="width: 20px; height: 20px" />
            <p>{{ getBranchQuery.data.value.data.phone }}</p>
          </div>
          <p v-if="getBranchQuery.data.value.data.is_active">Active</p>
          <p v-if="!getBranchQuery.data.value.data.is_active">Inactive</p>
        </div>
      </div>
      <div class="grid grid-cols-2 mt-5 gap-4">
        <div
          class="col-span-1 flex flex-col p-[10px] gap-[20px] bg-[#f3f3f5] rounded-[8px]"
        >
          <p>Position</p>
          <div v-if="branch.positionsCount">
            <p class="font-bold">{{ branch.positionsCount }}</p>
          </div>
        </div>
        <div
          class="col-span-1 flex flex-col px-[10px] py-[10px] gap-[20px] bg-[#f3f3f5] rounded-[8px]"
        >
          <p>Employees</p>
          <div v-if="branch.employeesCount">
            <p class="font-bold">{{ branch.employeesCount }}</p>
          </div>
        </div>
      </div>
      <div class="flex flex-col py-[10px] gap-[20px] w-full">
        <p class="font-bold text-[16px]">Departments</p>
        <div
          v-if="branch.departments"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[10px] w-full"
        >
          <div
            v-for="dept in branch.departments"
            :key="dept.id"
            class="flex flex-col p-[10px] gap-[5px] rounded-[8px] bg-[#f3f3f5] text-[13px]"
          >
            <p class="font-bold">{{ dept.name }}</p>

            <div class="mt-[5px] flex justify-between">
              <span>Position:</span>
              <span class="font-semibold">{{ dept.positions_count }}</span>
            </div>
            <div class="flex justify-between">
              <span>Employee:</span>
              <span class="font-semibold">{{ dept.employees_count }}</span>
            </div>
          </div>
        </div>

        <div class="flex w-full justify-start">
          <AlertDialog>
            <AlertDialogTrigger
              as-child
              class="px-[10px] py-[10px] bg-red-500 text-white hover:bg-red-500 hover:opacity-90 hover:cursor-pointer"
            >
              <Button :disabled="deleteBranchMutation.isPending.value"
                >Delete</Button
              >
            </AlertDialogTrigger>
            <AlertDialogContent>
              <AlertDialogHeader>
                <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
                <AlertDialogDescription>
                  <p>This action will move this branch data to the trash.</p>
                  <br />
                  <p>You can restore it later.</p>
                </AlertDialogDescription>
              </AlertDialogHeader>
              <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <AlertDialogAction
                  v-if="typeof branchId === 'string'"
                  @click="handleDelete(branchId)"
                  >Continue</AlertDialogAction
                >
              </AlertDialogFooter>
            </AlertDialogContent>
          </AlertDialog>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
