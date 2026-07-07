<script setup lang="ts">
import { CheckIcon, ChevronsUpDownIcon } from "lucide-vue-next";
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
import { usePositionStore } from "@/stores/position";
import { Input } from "@/components/ui/input";
import { toast } from "vue-sonner";

const auth = useAuthstore();

const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Positions";

const department = useDepartmentStore();
const userCompanyAccess = useUserCompanyAccessStore();

const branch = useBranchStore();
const { branches } = storeToRefs(branch);
const position = usePositionStore();
const { page } = storeToRefs(position);

const branch_id = ref<string>("");
const department_id = ref<string>("");
const sub_department_id = ref<string>("");

const breadcrumb = useBreadcrumbStore();

const filter = ref<string>("name");
const sort = ref<string>("asc");
const searchKeyword = ref<string>("");

const router = useRouter();

const navigate = (name: string, positionId: string) => {
  if (name === "PositionDetail") {
    router.push({
      name: name,
      params: {
        positionId,
      },
    });
  } else {
    router.push({
      name: name,
      query: {
        positionId,
      },
    });
  }
};

// interface Position {
//   id: string;
//   name: string;
//   code: string;
//   is_active: boolean;
// }

const search = ref<string>("");

const searchPositions = async ({ queryKey }: QueryFunctionContext) => {
  const [
    ,
    branch_id,
    departmentId,
    subDepartmentId,
    page,
    searchField,
    search,
    sort,
  ] = queryKey as [
    "positions",
    string,
    string,
    string,
    number,
    string,
    string,
    string,
  ];

  if (userCompanyAccess.selected) {
    await branch.getBranchByCompanyId(userCompanyAccess.selected?.company.id);
    if (!branch_id) {
      await department.getDepartmentByCompanyId(
        userCompanyAccess.selected?.company.id,
      );
      const res = await axiosClient.get(
        `/api/companies/${userCompanyAccess.selected?.company.id}/positions`,
        {
          params: {
            page,
            departmentId,
            subDepartmentId,
            searchField,
            search,
            sort,
          },
        },
      );

      return res.data;
    } else {
      await department.getDepartmentByBranchId(branch_id);
      const res = await axiosClient.get(
        `/api/branches/${branch_id}/positions`,
        {
          params: {
            page,
            departmentId,
            subDepartmentId,
            searchField,
            search,
            sort,
          },
        },
      );
      return res.data;
    }
  }
};

const positionQuery = useQuery({
  queryKey: [
    "positions",
    branch_id,
    department_id,
    sub_department_id,
    page,
    filter,
    search,
    sort,
  ],
  queryFn: searchPositions,
  placeholderData: keepPreviousData,
});

const queryClient = useQueryClient();

const deletePosition = async (position_id: string) => {
  await axiosClient.delete(`/api/positions/${position_id}`);
};

const deletePositionMutation = useMutation({
  mutationFn: deletePosition,
  onSuccess: () => {
    queryClient.invalidateQueries({ queryKey: ["positions"] });
  },
});

const handleDelete = (position_id: string) => {
  toast.promise(deletePositionMutation.mutateAsync(position_id), {
    loading: "Deleting position...",
    success: "Position has been deleted",
    error: "Failed to delete position",
  });
};

const debouncedSearch = useDebounceFn(() => {
  search.value = searchKeyword.value;
}, 1000);

watch(searchKeyword, () => {
  debouncedSearch();
});

onMounted(() => {
  if (position.successUpdate) {
    toast.success("Position has been edited");
    position.successUpdate = false;
  }
  if (position.successCreate) {
    toast.success("Position has been created");
    position.successCreate = false;
  }
  if (position.successDelete) {
    toast.success("Position has been deleted");
    position.successDelete = false;
  }
});

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Position List",
  },
]);

const branchOpen = ref<boolean>(false);
const departmentOpen = ref<boolean>(false);
const subDepartmentOpen = ref<boolean>(false);

const selectBranch = (id: string) => {
  const isSame = branch_id.value === id;

  branch_id.value = isSame ? "" : id;
  department_id.value = "";
  sub_department_id.value = "";
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  branchOpen.value = false;
};

const selectDepartment = (id: string) => {
  const isSame = department_id.value === id;

  department_id.value = isSame ? "" : id;
  sub_department_id.value = "";
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  departmentOpen.value = false;
};

const selectSubDepartment = (id: string) => {
  const isSame = sub_department_id.value === id;

  sub_department_id.value = isSame ? "" : id;
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  subDepartmentOpen.value = false;
};

const { departments } = storeToRefs(department);

interface Department {
  id: string;
  name: string;
  main_department: Department | null;
}

const mainDepartments = computed<Department[]>(() => {
  return (departments.value ?? []).filter(
    (department) => department.main_department === null,
  );
});

const subDepartments = computed<Department[]>(() => {
  if (department_id.value) {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id === department_id.value,
    );
  } else {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id === department_id.value,
    );
  }
});

const isLoading = computed(() => {
  return (
    positionQuery.isFetching.value || deletePositionMutation.isPending.value
  );
});
</script>

<template>
  <div
    v-if="positionQuery.data.value"
    class="flex w-full h-fit flex-col px-[20px] py-[20px] gap-[30px] text-[13px]"
  >
    <p v-if="!branch_id" class="text-[16px] font-bold">Company Position List</p>
    <p v-if="branch_id" class="text-[16px] font-bold">Branch Position List</p>
    <div class="max-w-[1000px] flex flex-wrap gap-[15px]">
      <!-- branch -->
      <Popover v-model:open="branchOpen" v-if="branches">
        <PopoverTrigger as-child class="max-w-[300px]">
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="branchOpen"
            class="justify-between"
          >
            {{
              branch_id
                ? branches.find((branch) => branch.id === branch_id)?.name
                : "Select branch"
            }}
            <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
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
                >
                  <CheckIcon
                    :class="
                      cn(
                        'mr-2 h-4 w-4',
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
      <!-- department -->
      <Popover v-model:open="departmentOpen" v-if="mainDepartments">
        <PopoverTrigger as-child class="max-w-[300px]">
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="departmentOpen"
            class="justify-between"
          >
            {{
              department_id
                ? mainDepartments.find(
                    (department) => department.id === department_id,
                  )?.name
                : "Select department"
            }}
            <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
          </Button>
        </PopoverTrigger>
        <PopoverContent class="w-fit p-0">
          <Command>
            <CommandInput placeholder="Search department..." />
            <CommandList>
              <CommandEmpty>No deparment found.</CommandEmpty>
              <CommandGroup>
                <CommandItem
                  v-for="department in mainDepartments"
                  :key="department.id"
                  :value="department.id"
                  @select="selectDepartment(department.id)"
                >
                  <CheckIcon
                    :class="
                      cn(
                        'mr-2 h-4 w-4',
                        department_id === department.id
                          ? 'opacity-100'
                          : 'opacity-0',
                      )
                    "
                  />
                  {{ department.name }}
                </CommandItem>
              </CommandGroup>
            </CommandList>
          </Command>
        </PopoverContent>
      </Popover>
      <!-- sub-department -->
      <Popover
        v-model:open="subDepartmentOpen"
        v-if="department_id && subDepartments"
      >
        <PopoverTrigger as-child class="max-w-[300px]">
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="subDepartmentOpen"
            class="justify-between"
          >
            {{
              sub_department_id
                ? subDepartments.find(
                    (subDepartment) => subDepartment.id === sub_department_id,
                  )?.name
                : "Select sub department"
            }}
            <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
          </Button>
        </PopoverTrigger>
        <PopoverContent class="w-fit p-0">
          <Command>
            <CommandInput placeholder="Search sub department..." />
            <CommandList>
              <CommandEmpty>No sub department found.</CommandEmpty>
              <CommandGroup>
                <CommandItem
                  v-for="subDepartment in subDepartments"
                  :key="subDepartment.id"
                  :value="subDepartment.id"
                  @select="selectSubDepartment(subDepartment.id)"
                >
                  <CheckIcon
                    :class="
                      cn(
                        'mr-2 h-4 w-4',
                        sub_department_id === subDepartment.id
                          ? 'opacity-100'
                          : 'opacity-0',
                      )
                    "
                  />
                  {{ subDepartment.name }}
                </CommandItem>
              </CommandGroup>
            </CommandList>
          </Command>
        </PopoverContent>
      </Popover>
    </div>

    <div class="flex flex-1 flex-col gap-[10px]">
      <div class="flex justify-between gap-[10px]">
        <div class="flex flex-col md:flex-row max-w-[1000px] gap-[20px]">
          <div class="flex gap-[12px] items-center">
            <Select v-model="filter" class="px-[10px] py-[10px]">
              <SelectTrigger class="hover:cursor-pointer bg-[#f3f3f5]">
                <SelectValue placeholder="Select filter" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="name"> Name </SelectItem>
              </SelectContent>
            </Select>

            <div class="flex flex-1 space-x-[5px]">
              <Input
                type="text"
                name="search"
                id="search"
                required
                v-model="searchKeyword"
              />
            </div>
          </div>
          <div
            class="flex items-center w-4/10 space-x-[10px] md:flex md:space-x-10px w-fit"
          >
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
        <div class="flex h-full items-end">
          <RouterLink :to="{ name: 'AddPosition' }">
            <Button
              :disabled="isLoading"
              class="flex px-[10px] py-[10px] gap-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer justify-center items-center"
            >
              <Icon icon="lucide:plus" style="width: 20px; height: 20px" />
              <span class="hidden md:flex">Add Position</span>
            </Button>
          </RouterLink>
        </div>
      </div>

      <div class="flex flex-col flex-1 gap-[20px]">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead> Position ID </TableHead>
              <TableHead> Department </TableHead>
              <TableHead> Main Department </TableHead>
              <TableHead class="">Name</TableHead>
              <TableHead class="text-center">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow
              v-if="positionQuery.data.value"
              v-for="position in positionQuery.data.value.data
                .positions_paginated.positions"
            >
              <TableCell class="font-medium"> {{ position.id }} </TableCell>
              <TableCell>{{ position.department.name }}</TableCell>
              <TableCell v-if="position.department.main_department">{{
                position.department.main_department.name
              }}</TableCell>
              <TableCell v-else class="italic opacity-60">Null</TableCell>
              <TableCell>{{ position.name }}</TableCell>
              <TableCell class="text-center space-x-[10px]">
                <Button
                  :disabled="isLoading"
                  variant="ghost"
                  @click="navigate('EditPosition', position.id)"
                  class="bg-transparent hover:cursor-pointer"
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
                    <Button :disabled="isLoading" variant="ghost">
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
                          This action will move this Position data to the trash.
                        </p>
                        <br />
                        <p>You can restore it later.</p>
                      </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                      <AlertDialogCancel>Cancel</AlertDialogCancel>
                      <AlertDialogAction @click="handleDelete(position.id)"
                        >Continue</AlertDialogAction
                      >
                    </AlertDialogFooter>
                  </AlertDialogContent>
                </AlertDialog>

                <Button
                  :disabled="isLoading"
                  variant="ghost"
                  @click="navigate('PositionDetail', position.id)"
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
              positionQuery.data.value.data.positions_paginated
                .positions_pagination.current_page == 1 || isLoading
            "
            @click="position.prevPage"
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Previous</Button
          >
          <Button
            @click="position.nextPage"
            :disabled="
              positionQuery.data.value.data.positions_paginated
                .positions_pagination.current_page ==
                positionQuery.data.value.data.positions_paginated
                  .positions_pagination.last_page || isLoading
            "
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Next</Button
          >
        </div>
      </div>
    </div>
  </div>
</template>
