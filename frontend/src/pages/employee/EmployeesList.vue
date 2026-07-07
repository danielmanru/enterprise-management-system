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
import { useEmployeeStore } from "@/stores/employee";
import { Input } from "@/components/ui/input";
import { toast } from "vue-sonner";

const department = useDepartmentStore();
const userCompanyAccess = useUserCompanyAccessStore();

const branch = useBranchStore();
const employee = useEmployeeStore();
const { page } = storeToRefs(employee);

const branch_id = ref<string>("");
const department_id = ref<string>("");
const sub_department_id = ref<string>("");
const department_id_selected = ref<string>("");
const position_id = ref<string>("");

const breadcrumb = useBreadcrumbStore();

const filter = ref<string>("name");
const sort = ref<string>("asc");
const searchKeyword = ref<string>("");

const router = useRouter();

const search = ref<string>("");
const position = usePositionStore();

const { branches } = storeToRefs(branch);
const { departments } = storeToRefs(department);
const { positions } = storeToRefs(position);

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Employees";

const searchEmployees = async ({ queryKey }: QueryFunctionContext) => {
  const [
    ,
    page,
    branch_id,
    department_id,
    sub_department_id,
    position_id,
    searchField,
    search,
    sort,
  ] = queryKey as [
    "employees",
    number,
    string,
    string,
    string,
    string,
    string,
    string,
    string,
  ];

  if (userCompanyAccess.selected) {
    const res = await axiosClient.get(
      `/api/companies/${userCompanyAccess.selected.company.id}/employees`,
      {
        params: {
          page,
          branch_id,
          department_id,
          sub_department_id,
          position_id,
          searchField,
          search,
          sort,
        },
      },
    );

    return res.data;
  }
};

const employeeQuery = useQuery({
  queryKey: [
    "employees",
    page,
    branch_id,
    department_id,
    sub_department_id,
    position_id,
    filter,
    search,
    sort,
  ],
  queryFn: searchEmployees,
  placeholderData: keepPreviousData,
});

watch(
  branch_id,
  async (branchId) => {
    if (userCompanyAccess.selected) {
      branch.getBranchByCompanyId(userCompanyAccess.selected?.company.id);
      if (!branchId) {
        await department.getDepartmentByCompanyId(
          userCompanyAccess.selected?.company.id,
        );
      } else if (branchId) {
        await department.getDepartmentByBranchId(branchId);
      }
    }
  },
  { immediate: true },
);

watch(department_id_selected, async (deptId) => {
  if (deptId) {
    await position.getPositionsByDepartmentId(deptId);
  }
});

const queryClient = useQueryClient();

// const deleteEmployee = async (employee_id: string) => {
//   await axiosClient.delete(`/api/employees/${employee_id}`);
// };

// const deleteEmployeeMutation = useMutation({
//   mutationFn: deleteEmployee,
//   onSuccess: () => {
//     queryClient.invalidateQueries({ queryKey: ["employees"] });
//     alert("Success delete employee data");
//   },
//   onError: (err) => {
//     alert("Failed to delete employee data");
//   },
// });

// const handleDelete = (employee_id: string) => {
//   deleteEmployeeMutation.mutate(employee_id);
// };

const debouncedSearch = useDebounceFn(() => {
  search.value = searchKeyword.value;
}, 1000);

watch(searchKeyword, () => {
  debouncedSearch();
});

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Employees List",
  },
]);

const branchOpen = ref<boolean>(false);
const departmentOpen = ref<boolean>(false);
const subDepartmentOpen = ref<boolean>(false);
const positionOpen = ref<boolean>(false);

const selectBranch = (id: string) => {
  const isSame = branch_id.value === id;

  branch_id.value = isSame ? "" : id;
  department_id.value = "";
  sub_department_id.value = "";
  position_id.value = "";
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
  department_id_selected.value = isSame ? "" : id;
  sub_department_id.value = "";
  position_id.value = "";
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
  department_id_selected.value = isSame ? department_id.value : id;
  position_id.value = "";
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  subDepartmentOpen.value = false;
};

const selectPosition = (id: string) => {
  const isSame = position_id.value === id;
  position_id.value = isSame ? "" : id;
  page.value = 1;
  filter.value = "";
  search.value = "";
  searchKeyword.value = "";
  sort.value = "asc";
  positionOpen.value = false;
};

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

const navigate = (name: string, userId: string) => {
  if (name === "EmployeeDetail") {
    router.push({
      name: name,
      params: {
        userId,
      },
    });
  } else {
    router.push({
      name: name,
      query: {
        userId,
      },
    });
  }
};

const deleteUser = useMutation({
  mutationFn: async (userId: string) => {
    return await axiosClient.delete(`/api/users/${userId}`);
  },
  onSuccess: () => {
    queryClient.invalidateQueries({
      queryKey: ["employees"],
    });
    toast.success("Success delete employees data");
  },
  onError: (_error) => {
    toast.error("Failed to delete employees data");
  },
});

const handleDelete = (userId: string) => {
  toast.promise(deleteUser.mutateAsync(userId), {
    loading: "Deleting employee data...",
    success: "Employee data has been deleted",
    error: "Failed to delete employee data",
  });
};

const isLoading = computed(() => {
  return employeeQuery.isFetching.value || deleteUser.isPending.value;
});

onMounted(() => {
  if (employee.successDelete) {
    toast.success("Success delete employee data");
    employee.successDelete = false;
  }
  if (employee.successCreate) {
    toast.success("Success create employee data");
    employee.successCreate = false;
  }
  if (employee.successUpdate) {
    toast.success("Success update employee data");
    employee.successUpdate = false;
  }
});
</script>

<template>
  <div
    v-if="employeeQuery.data.value"
    class="flex flex-1 h-fit flex-col p-5 gap-[30px] text-[13px]"
  >
    <p class="text-[16px] font-bold">Employee List</p>
    <div class="flex gap-5 flex-wrap">
      <!-- branch -->
      <Popover v-model:open="branchOpen" v-if="branches">
        <PopoverTrigger as-child>
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="branchOpen"
            class="w-fit justify-between"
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
        <PopoverTrigger as-child>
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="departmentOpen"
            class="w-fit justify-between"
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
        <PopoverTrigger as-child>
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="subDepartmentOpen"
            class="w-fit justify-between"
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
      <!-- Position -->
      <Popover v-model:open="positionOpen" v-if="positions">
        <PopoverTrigger as-child>
          <Button
            :disabled="isLoading"
            variant="outline"
            role="combobox"
            :aria-expanded="positionOpen"
            class="w-fit justify-between"
          >
            {{
              position_id
                ? positions.find((position) => position.id === position_id)
                    ?.name
                : "Select position"
            }}
            <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
          </Button>
        </PopoverTrigger>
        <PopoverContent class="w-fit p-0">
          <Command>
            <CommandInput placeholder="Search position..." />
            <CommandList>
              <CommandEmpty>No position found.</CommandEmpty>
              <CommandGroup>
                <CommandItem
                  v-for="position in positions"
                  :key="position.id"
                  :value="position.id"
                  @select="selectPosition(position.id)"
                >
                  <CheckIcon
                    :class="
                      cn(
                        'mr-2 h-4 w-4',
                        position_id === position.id
                          ? 'opacity-100'
                          : 'opacity-0',
                      )
                    "
                  />
                  {{ position.name }}
                </CommandItem>
              </CommandGroup>
            </CommandList>
          </Command>
        </PopoverContent>
      </Popover>
    </div>

    <div class="flex flex-1 flex-col gap-[10px]">
      <div class="flex justify-between gap-4">
        <div class="flex flex-col md:flex-row max-w-[800px] gap-[20px]">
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
          <div class="flex items-center space-x-[10px] w-fit">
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
        <div>
          <RouterLink :to="{ name: 'AddEmployee' }">
            <Button
              :disabled="isLoading"
              class="flex px-[10px] py-[10px] gap-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer justify-center items-center"
            >
              <Icon icon="lucide:plus" style="width: 20px; height: 20px" />
              <span class="hidden md:flex">Add Employee</span>
            </Button>
          </RouterLink>
        </div>
      </div>

      <div class="flex flex-col flex-1 gap-[20px]">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead> Employee ID </TableHead>
              <TableHead> Branch </TableHead>
              <TableHead class="">Department</TableHead>
              <TableHead class="">Sub Department</TableHead>
              <TableHead class="">Position</TableHead>
              <TableHead class="">Name</TableHead>
              <TableHead class="">Email</TableHead>
              <TableHead class="text-center">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow
              v-if="employeeQuery.data.value"
              v-for="employee in employeeQuery.data.value.data"
            >
              <TableCell class="font-medium">
                {{ employee.employee.id }}
              </TableCell>
              <TableCell v-if="employee.branch">{{
                employee.branch.name
              }}</TableCell>
              <TableCell v-else class="italic opacity-60">Null</TableCell>
              <TableCell>{{
                employee.main_department
                  ? employee.main_department.name
                  : employee.department.name
              }}</TableCell>
              <TableCell v-if="employee.main_department">{{
                employee.department.name
              }}</TableCell>
              <TableCell v-else class="italic opacity-60">Null</TableCell>
              <TableCell>{{ employee.position.name }}</TableCell>
              <TableCell>{{ employee.employee.name }}</TableCell>
              <TableCell>{{ employee.employee.email }}</TableCell>
              <TableCell class="text-center space-x-[10px]">
                <Button
                  variant="ghost"
                  :disabled="isLoading"
                  @click="navigate('EditEmployee', employee.employee.user_id)"
                  class="hover:cursor-pointer"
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
                          This action will move this Employee data to the trash.
                        </p>
                        <br />
                        <p>You can restore it later.</p>
                      </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                      <AlertDialogCancel>Cancel</AlertDialogCancel>
                      <AlertDialogAction
                        @click="handleDelete(employee.employee.user_id)"
                        >Continue</AlertDialogAction
                      >
                    </AlertDialogFooter>
                  </AlertDialogContent>
                </AlertDialog>

                <Button
                  variant="ghost"
                  :disabled="isLoading"
                  @click="navigate('EmployeeDetail', employee.employee.user_id)"
                  class="hover:cursor-pointer"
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
              employeeQuery.data.value.pagination.current_page == 1 || isLoading
            "
            @click="employee.prevPage"
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Previous</Button
          >
          <Button
            @click="employee.nextPage"
            :disabled="
              employeeQuery.data.value.pagination.current_page ==
                employeeQuery.data.value.pagination.last_page || isLoading
            "
            class="px-[10px] py-[10px] bg-[#f3f3f5] text-black-500 hover:text-white hover:cursor-pointer w-[90px]"
            >Next</Button
          >
        </div>
      </div>
    </div>
  </div>
</template>
