<script setup lang="ts">
import { CheckIcon, ChevronsUpDownIcon, Plus } from "lucide-vue-next";
import { computed, onMounted, ref, watch } from "vue";
import { Button } from "@/components/ui/button";
import {
  Command,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
} from "@/components/ui/command";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { cn } from "@/lib/utils";
import { storeToRefs } from "pinia";
import { useBranchStore } from "@/stores/branch";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import { useDebounceFn } from "@vueuse/core";
import { useRouter } from "vue-router";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import axiosClient from "@/axios";
import SelectTrigger from "@/components/ui/select/SelectTrigger.vue";
import SelectValue from "@/components/ui/select/SelectValue.vue";
import SelectContent from "@/components/ui/select/SelectContent.vue";
import SelectItem from "@/components/ui/select/SelectItem.vue";
import Select from "@/components/ui/select/Select.vue";
import { Icon } from "@iconify/vue";
import Table from "@/components/ui/table/Table.vue";
import TableHeader from "@/components/ui/table/TableHeader.vue";
import TableRow from "@/components/ui/table/TableRow.vue";
import TableHead from "@/components/ui/table/TableHead.vue";
import TableBody from "@/components/ui/table/TableBody.vue";
import TableCell from "@/components/ui/table/TableCell.vue";
import AlertDialog from "@/components/ui/alert-dialog/AlertDialog.vue";
import AlertDialogTrigger from "@/components/ui/alert-dialog/AlertDialogTrigger.vue";
import AlertDialogContent from "@/components/ui/alert-dialog/AlertDialogContent.vue";
import AlertDialogHeader from "@/components/ui/alert-dialog/AlertDialogHeader.vue";
import AlertDialogTitle from "@/components/ui/alert-dialog/AlertDialogTitle.vue";
import AlertDialogDescription from "@/components/ui/alert-dialog/AlertDialogDescription.vue";
import AlertDialogFooter from "@/components/ui/alert-dialog/AlertDialogFooter.vue";
import AlertDialogCancel from "@/components/ui/alert-dialog/AlertDialogCancel.vue";
import AlertDialogAction from "@/components/ui/alert-dialog/AlertDialogAction.vue";
import { useDepartmentStore } from "@/stores/department";
import { useAuthstore } from "@/stores/auth";
import { toast } from "vue-sonner";
import { Input } from "@/components/ui/input";

const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Departments";

const department = useDepartmentStore();

onMounted(() => {
  if (department.successUpdate) {
    toast.success("Department has been edited");
    department.successUpdate = false;
  }
  if (department.successCreate) {
    toast.success("Department has been created");
    department.successCreate = false;
  }
  if (department.successDelete) {
    toast.success("Department has been deleted");
    department.successDelete = false;
  }
});

const userCompanyAccess = useUserCompanyAccessStore();

const branch = useBranchStore();
const { branches } = storeToRefs(branch);
const { page } = storeToRefs(department);

const open = ref(false);
const branch_id = ref<string>("");

const breadcrumb = useBreadcrumbStore();

const filter = ref<string>("name");
const status = ref<string>("all");
const sort = ref<string>("asc");
const searchKeyword = ref<string>("");

const router = useRouter();

const navigate = (name: string, departmentId: string) => {
  if (name === "DepartmentDetail") {
    router.push({
      name: name,
      params: {
        departmentId,
      },
    });
  } else {
    router.push({
      name: name,
      query: {
        departmentId,
      },
    });
  }
};

interface Department {
  id: string;
  name: string;
  code: string;
  is_active: boolean;
}

const search = ref<string>("");

const searchDepartment = async ({ queryKey }: QueryFunctionContext) => {
  const [, branch_id, page, searchField, search, sort] = queryKey as [
    "deparments",
    string,
    number,
    string,
    string,
    string,
  ];

  if (userCompanyAccess.selected) {
    await branch.getBranchByCompanyId(userCompanyAccess.selected?.company.id);
    if (!branch_id) {
      const res = await axiosClient.get(
        `/api/companies/${userCompanyAccess.selected?.company.id}/departments`,
        {
          params: { page, searchField, search, sort },
        },
      );

      return res.data;
    } else {
      const res = await axiosClient.get(
        `/api/branches/${branch_id}/departments`,
        {
          params: { page, searchField, search, sort },
        },
      );
      return res.data;
    }
  }
};

const departmentQuery = useQuery({
  queryKey: ["departments", branch_id, page, filter, search, sort],
  queryFn: searchDepartment,
  placeholderData: keepPreviousData,
});

const queryClient = useQueryClient();

const deleteDepartment = async (department_id: string) => {
  await axiosClient.delete(`/api/departments/${department_id}`);
};

const deleteDepartmentMutation = useMutation({
  mutationFn: deleteDepartment,
  onSuccess: async () => {
    await queryClient.invalidateQueries({
      queryKey: ["departments"],
    });
  },
});

const handleDelete = (department_id: string) => {
  toast.promise(deleteDepartmentMutation.mutateAsync(department_id), {
    loading: "Deleting department...",
    success: "Department has been deleted",
    error: "Failed to delete department",
  });
};

const debouncedSearch = useDebounceFn(() => {
  search.value = searchKeyword.value;
}, 1000);

watch(searchKeyword, () => {
  debouncedSearch();
});

const filteredDepartments = computed(() => {
  const departments =
    departmentQuery.data.value?.data.departments_paginated.departments ?? [];

  if (!status.value || status.value === "all") return departments;

  if (status.value === "active") {
    return departments.filter(
      (department: Department) => department.is_active === true,
    );
  } else if (status.value === "inactive") {
    return departments.filter(
      (department: Department) => department.is_active === false,
    );
  }
});

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Department List",
  },
]);

const selectBranch = (id: string) => {
  const isSame = branch_id.value === id;

  branch_id.value = isSame ? "" : id;
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  open.value = false;
};

const isLoading = computed(() => {
  return (
    departmentQuery.isFetching.value || deleteDepartmentMutation.isPending.value
  );
});
</script>

<template>
  <div
    v-if="departmentQuery.data.value"
    class="flex w-full h-fit flex-col px-[20px] py-[20px] gap-[30px] text-[13px]"
  >
    <p v-if="!branch_id" class="text-[16px] font-bold">
      Company Departments List
    </p>
    <p v-if="branch_id" class="text-[16px] font-bold">
      Branch Departments List
    </p>
    <Popover v-model:open="open" v-if="branches">
      <PopoverTrigger as-child class="max-w-[300px]">
        <Button
          :disabled="isLoading"
          variant="outline"
          role="combobox"
          :aria-expanded="open"
          class="justify-between"
        >
          {{
            branch_id
              ? branches.find((branch) => branch.id === branch_id)?.name
              : "Select branch"
          }}
          <ChevronsUpDownIcon class="ml-2 size-4 shrink-0 opacity-50" />
        </Button>
      </PopoverTrigger>
      <PopoverContent class="w-fit p-0">
        <Command>
          <CommandInput placeholder="Search branch..." />
          <CommandList>
            <CommandEmpty>No branch found.</CommandEmpty>
            <CommandGroup>
              <CommandItem
                v-for="branch in branches"
                :key="branch.id"
                :value="branch.id"
                @select="selectBranch(branch.id)"
                :class="
                  cn(
                    'hover:cursor-pointer hover:bg-muted',
                    branch_id === branch.id ? 'bg-muted' : 'bg-transparent',
                  )
                "
              >
                <CheckIcon
                  :class="
                    cn(
                      'mr-2 size-4',
                      branch_id === branch.id ? 'opacity-100' : 'opacity-0',
                    )
                  "
                />
                {{ branch.name }}
              </CommandItem>
            </CommandGroup>
          </CommandList>
        </Command>
      </PopoverContent>
    </Popover>
    <div class="flex flex-1 flex-col gap-[10px]">
      <div class="flex justify-between items-center gap-5">
        <div class="flex flex-col md:flex-row gap-5">
          <div class="flex gap-[12px] items-center">
            <Select v-model="filter" class="px-[10px] py-[10px]">
              <SelectTrigger class="hover:cursor-pointer bg-[#f3f3f5] h-full">
                <SelectValue placeholder="Select filter" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="name"> Name </SelectItem>
                <SelectItem value="code"> Code </SelectItem>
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
          <div class="flex items-center w-4/10 space-x-[10px] w-fit">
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
          <div class="flex items-center w-4/10 space-x-[10px] w-fit">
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
        <div class="flex h-full justify-center items-end md:items-center">
          <RouterLink :to="{ name: 'AddDepartment' }">
            <Button
              :disabled="isLoading"
              class="flex bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer"
            >
              <Plus class="size-4" />
              <span class="hidden lg:inline">Add Department</span>
            </Button>
          </RouterLink>
        </div>
      </div>

      <div class="flex flex-col flex-1 gap-[20px]">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead> Department ID </TableHead>

              <TableHead class="">Name</TableHead>
              <TableHead class="">Code</TableHead>
              <TableHead> Main Department </TableHead>
              <TableHead class="text-center">Active Status</TableHead>
              <TableHead class="text-center">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow
              v-if="filteredDepartments"
              v-for="department in filteredDepartments"
            >
              <TableCell class="font-medium"> {{ department.id }} </TableCell>

              <TableCell>{{ department.name }}</TableCell>
              <TableCell>{{ department.code }}</TableCell>
              <TableCell v-if="department.main_department" class="font-medium">
                {{ department.main_department.name }}
              </TableCell>
              <TableCell v-else class="font-medium italic opacity-50">
                Null
              </TableCell>
              <TableCell v-if="department.is_active"
                ><Icon
                  icon="lucide:circle-check"
                  style="
                    width: 20px;
                    height: 20px;
                    color: #2caa2c;
                    margin: auto;
                  "
              /></TableCell>
              <TableCell v-if="!department.is_active"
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
                  :disabled="isLoading"
                  variant="ghost"
                  @click="navigate('EditDepartment', department.id)"
                  class="hover:cursor-pointer bg-transparent"
                >
                  <Icon
                    icon="lucide:square-pen"
                    style="width: 20px; height: 20px; color: #4c41e2"
                  />
                </Button>

                <AlertDialog>
                  <AlertDialogTrigger
                    as-child
                    class="bg-transparent hover:cursor-pointer"
                  >
                    <Button variant="ghost" :disabled="isLoading">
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
                          This action will move this departments data to the
                          trash.
                        </p>
                        <br />
                        <p>You can restore it later.</p>
                      </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                      <AlertDialogCancel class="hover:cursor-pointer"
                        >Cancel</AlertDialogCancel
                      >
                      <AlertDialogAction
                        class="hover:cursor-pointer"
                        @click="handleDelete(department.id)"
                        >Continue</AlertDialogAction
                      >
                    </AlertDialogFooter>
                  </AlertDialogContent>
                </AlertDialog>

                <Button
                  variant="ghost"
                  :disabled="isLoading"
                  @click="navigate('DepartmentDetail', department.id)"
                  class="bg-transparent hover:cursor-pointer"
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
              departmentQuery.data.value.data.departments_paginated
                .departments_pagination.current_page == 1 || isLoading
            "
            @click="department.prevPage"
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Previous</Button
          >
          <Button
            @click="department.nextPage"
            :disabled="
              departmentQuery.data.value.data.departments_paginated
                .departments_pagination.current_page ==
                departmentQuery.data.value.data.departments_paginated
                  .departments_pagination.last_page || isLoading
            "
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Next</Button
          >
        </div>
      </div>
    </div>
  </div>
</template>
