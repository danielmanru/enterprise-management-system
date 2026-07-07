<script setup lang="ts">
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { computed, onMounted, ref, watch } from "vue";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Icon } from "@iconify/vue";
import { useRouter } from "vue-router";

import { Button } from "@/components/ui/button";
import { useBranchStore } from "@/stores/branch";
import { storeToRefs } from "pinia";
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
} from "@tanstack/vue-query";
import axiosClient from "@/axios";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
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
const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Branches";

const breadcrumb = useBreadcrumbStore();

const filter = ref<string>("name");
const status = ref<string>("all");
const sort = ref<string>("asc");
const searchKeyword = ref<string>("");

const router = useRouter();
const navigate = (name: string, branchId: string) => {
  if (name === "BranchDetail") {
    router.push({
      name: name,
      params: {
        branchId,
      },
    });
  } else {
    router.push({
      name: name,
      query: {
        branchId,
      },
    });
  }
};

// interface Branch {
//   id: string;
//   name: string;
//   address: string;
//   phone: string;
//   is_active: boolean;
// }

const branch = useBranchStore();

const { page } = storeToRefs(branch);

const userCompanyAccess = useUserCompanyAccessStore();
import type { QueryFunctionContext } from "@tanstack/vue-query";
import { useDebounceFn } from "@vueuse/core";
import { useAuthstore } from "@/stores/auth";
import { toast } from "vue-sonner";

const searchCompanyBranches = async ({ queryKey }: QueryFunctionContext) => {
  const [, page, searchField, search, sort, status] = queryKey as [
    "branches",
    number,
    string,
    string,
    string,
    string,
  ];
  const res = await axiosClient.get(
    `/api/companies/${userCompanyAccess.selected?.company.id}/branches`,
    {
      params: { page, searchField, search, sort, status },
    },
  );
  return res.data;
};

const search = ref<string>("");

const companyBranchesSearchQuery = useQuery({
  queryKey: ["branches", page, filter, search, sort, status],
  queryFn: searchCompanyBranches,
  placeholderData: keepPreviousData,
});

const queryClient = useQueryClient();

const deleteBranch = async (branch_id: string) => {
  await axiosClient.delete(`/api/branches/${branch_id}`);
};

const deleteBranchMutation = useMutation({
  mutationFn: deleteBranch,
  onSuccess: () => {
    queryClient.invalidateQueries({ queryKey: ["branches"] });
  },
});

const handleDelete = (branch_id: string) => {
  toast.promise(deleteBranchMutation.mutateAsync(branch_id), {
    loading: "Deleting branch...",
    success: "Branch has been deleted",
    error: "Failed to delete branch",
  });
};

const debouncedSearch = useDebounceFn(() => {
  search.value = searchKeyword.value;
}, 1000);

watch(searchKeyword, () => {
  debouncedSearch();
});

const filteredBranches = computed(() => {
  const branches =
    companyBranchesSearchQuery.data.value?.data.branches_paginated.branches ??
    [];

  return branches;
});

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Branch List",
  },
]);

onMounted(() => {
  if (branch.successUpdate) {
    toast.success("Branch has been edited");
    branch.successUpdate = false;
  }
  if (branch.successCreate) {
    toast.success("Branch has been created");
    branch.successCreate = false;
  }

  if (branch.successDelete) {
    toast.success("Branch has been deleted");
    branch.successDelete = false;
  }
});

const isLoading = computed(() => {
  return (
    companyBranchesSearchQuery.isFetching.value ||
    deleteBranchMutation.isPending.value
  );
});
</script>

<template>
  <div
    v-if="companyBranchesSearchQuery.data.value"
    class="flex w-full h-fit flex-col px-[20px] py-[20px] gap-[30px] text-[13px]"
  >
    <p class="text-[16px] font-bold">Branch List</p>
    <div class="flex flex-1 flex-col gap-[10px]">
      <div class="flex justify-between gap-5">
        <div class="flex flex-col md:flex-row max-w-[800px] gap-[20px]">
          <div class="flex gap-[12px] items-center">
            <Select v-model="filter" class="px-[10px] py-[10px]">
              <SelectTrigger class="hover:cursor-pointer bg-[#f3f3f5]">
                <SelectValue placeholder="Select filter" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="name"> Name </SelectItem>
                <SelectItem value="address"> Address </SelectItem>
                <SelectItem value="phone"> Phone </SelectItem>
              </SelectContent>
            </Select>

            <div class="flex flex-1 space-x-[5px]">
              <Input
                type="text"
                name="search"
                id="search"
                required
                v-model="searchKeyword"
                class="w-full"
              />
            </div>
          </div>
          <div class="flex items-center w-4/10 gap-[10px] w-fit">
            <div class="flex justify-center items-center">
              <p>Status</p>
            </div>
            <div>
              <Select v-model="status" class="flex flex-1">
                <SelectTrigger
                  class="px-[10px] py-[10px] border border-[#8e8e8e]/70 focus:ring-2 focus:ring-[#8e8e8e]/70 focus:border-[#8e8e8e]/70 hover:cursor-pointer flex flex-1"
                >
                  <SelectValue placeholder="Select Status" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="all">All</SelectItem>
                  <SelectItem value="active">Active</SelectItem>
                  <SelectItem value="inactive">Inactive</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>
          <div class="flex items-center w-4/10 gap-[10px] w-fit">
            <div class="flex justify-center items-center">
              <p>Sort</p>
            </div>
            <div>
              <Select v-model="sort" class="flex flex-1">
                <SelectTrigger
                  class="px-[10px] py-[10px] border border-[#8e8e8e]/70 focus:ring-2 focus:ring-[#8e8e8e]/70 focus:border-[#8e8e8e]/70 hover:cursor-pointer flex flex-1"
                >
                  <SelectValue placeholder="Select sort" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="asc">Ascending</SelectItem>
                  <SelectItem value="desc">Descending</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>
        </div>
        <div class="flex flex-1 items-end md:items-start">
          <RouterLink :to="{ name: 'AddBranch' }">
            <Button
              :disabled="isLoading"
              class="flex px-[10px] py-[10px] gap-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer"
            >
              <Icon icon="lucide:plus" style="width: 20px; height: 20px" />
              <span class="hidden md:flex">Add Branch</span>
            </Button>
          </RouterLink>
        </div>
      </div>

      <div class="flex flex-col flex-1 gap-[20px]">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead> Branch ID </TableHead>
              <TableHead class="">Name</TableHead>
              <TableHead class="">Address</TableHead>
              <TableHead class="">Phone</TableHead>
              <TableHead class="text-center">Active Status</TableHead>
              <TableHead class="text-center">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow
              v-if="filteredBranches"
              v-for="branch in filteredBranches"
            >
              <TableCell class="font-medium"> {{ branch.id }} </TableCell>
              <TableCell>{{ branch.name }}</TableCell>
              <TableCell>{{ branch.address }}</TableCell>
              <TableCell>{{ branch.phone }}</TableCell>
              <TableCell v-if="branch.is_active"
                ><Icon
                  icon="lucide:circle-check"
                  style="
                    width: 20px;
                    height: 20px;
                    color: #2caa2c;
                    margin: auto;
                  "
              /></TableCell>
              <TableCell v-if="!branch.is_active"
                ><Icon
                  icon="lucide:circle-x"
                  style="
                    width: 20px;
                    height: 20px;
                    color: #f60c0c;
                    margin: auto;
                  "
              /></TableCell>

              <TableCell class="text-center space-x-[10px]">
                <Button
                  variant="ghost"
                  :disabled="isLoading"
                  @click="navigate('EditBranch', branch.id)"
                  class="hover:cursor-pointer bg-transparent"
                >
                  <Icon
                    icon="lucide:square-pen"
                    style="width: 20px; height: 20px; color: #4c41e2"
                  />
                </Button>

                <AlertDialog>
                  <AlertDialogTrigger as-child class="hover:cursor-pointer">
                    <Button
                      :disabled="isLoading"
                      class="bg-transparent"
                      variant="ghost"
                    >
                      <Icon
                        icon="lucide:trash-2"
                        style="width: 20px; height: 20px; color: #f60c0c"
                      />
                    </Button>
                  </AlertDialogTrigger>
                  <AlertDialogContent>
                    <AlertDialogHeader>
                      <AlertDialogTitle
                        >Are you absolutely sure?</AlertDialogTitle
                      >
                      <AlertDialogDescription>
                        <p>
                          This action will move this branch data to the trash.
                        </p>
                        <br />
                        <p>You can restore it later.</p>
                      </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                      <AlertDialogCancel>Cancel</AlertDialogCancel>
                      <AlertDialogAction @click="handleDelete(branch.id)"
                        >Continue</AlertDialogAction
                      >
                    </AlertDialogFooter>
                  </AlertDialogContent>
                </AlertDialog>

                <Button
                  variant="ghost"
                  :disabled="isLoading"
                  @click="navigate('BranchDetail', branch.id)"
                  class="hover:cursor-pointer bg-transparent"
                >
                  <Icon
                    icon="lucide:info"
                    style="width: 20px; height: 20px; color: #2caa2c"
                  />
                </Button>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>

        <div class="flex w-full justify-end gap-[10px]">
          <Button
            :disabled="
              companyBranchesSearchQuery.data.value.data.branches_paginated
                .branches_pagination.current_page == 1 || isLoading
            "
            @click="branch.prevPage"
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Previous</Button
          >
          <Button
            @click="branch.nextPage"
            :disabled="
              companyBranchesSearchQuery.data.value.data.branches_paginated
                .branches_pagination.current_page ==
                companyBranchesSearchQuery.data.value.data.branches_paginated
                  .branches_pagination.last_page || isLoading
            "
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Next</Button
          >
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
