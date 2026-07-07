<script setup lang="ts">
import { useUserStore } from "@/stores/user";
import { EyeIcon, EyeOffIcon } from "lucide-vue-next";
import { watch } from "vue";
import Input from "./ui/input/Input.vue";
import Label from "./ui/label/Label.vue";
import { CheckIcon, ChevronsUpDownIcon } from "lucide-vue-next";
import { computed } from "vue";

import {
  Command,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
} from "@/components/ui/command";

import { storeToRefs } from "pinia";
import { useBranchStore } from "@/stores/branch";
import { usePositionStore } from "@/stores/position";
import { useDepartmentStore } from "@/stores/department";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { CalendarDate, getLocalTimeZone, today } from "@internationalized/date";
import { CalendarIcon } from "lucide-vue-next";
import { ref } from "vue";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { cn } from "@/lib/utils";
import buildEmploymentFormData, {
  useEmployeeStore,
  type AddEmployeeRequest,
  type EmploymentDetails,
} from "@/stores/employee";
import { useRoute } from "vue-router";
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import axiosClient from "@/axios";
import { Spinner } from "./ui/spinner";
import { AxiosError } from "axios";
import { toast } from "vue-sonner";
import router from "@/router.ts";

const employee = useEmployeeStore();
const user = useUserStore();
const { AddUserForm } = storeToRefs(user);
const { addEmploymentForm } = storeToRefs(employee);

const showPassword = ref(false);

const { validationErrors } = storeToRefs(employee);

const isLoading = computed(() => {
  return (
    branch.loading ||
    department.loading ||
    position.loading ||
    updateEmployeeMutation.isPending.value ||
    employee.loading ||
    getUserDataQuery.isFetching.value ||
    getEmployeeDataQuery.isFetching.value
  );
});

const isSubmitting = ref(false);

const submit = async () => {
  try {
    isSubmitting.value = true;
    const res = await employee.storeEmployee();

    router.replace({
      name: "EditEmployee",
      query: {
        userId: res.data.id,
      },
    });
  } catch (error) {
    toast.error("Failed to store employee data");
  } finally {
    isSubmitting.value = false;
  }
};

const props = defineProps({
  forEdit: Boolean,
});

const route = useRoute();
const userId = route.query.userId;
const { selectedStep } = storeToRefs(employee);

const getUserData = async ({ queryKey }: QueryFunctionContext) => {
  const [, _] = queryKey as ["userForm", string];
  if (userId && typeof userId === "string") {
    const res = await user.getUserById(userId);
    return res;
  }
};

const getUserDataQuery = useQuery({
  queryKey: ["userForm", selectedStep],
  queryFn: getUserData,
  placeholderData: keepPreviousData,
});

const queryClient = useQueryClient();

const updateEmployeeMutation = useMutation({
  mutationFn: async () => {
    try {
      isSubmitting.value = true;
      const payload: AddEmployeeRequest = {
        user: user.AddUserForm,
        employment: employee.addEmploymentForm as EmploymentDetails,
      };
      // console.log(getUserDataQuery.data.value.data);
      const formData = buildEmploymentFormData(payload);
      if (typeof userId === "string") {
        const res = await axiosClient.put(
          `/api/employees/${getEmployeeDataQuery.data.value.data.id}`,
          formData,
        );
        return res;
      }
    } catch (error: unknown) {
      if (error instanceof AxiosError && error.response?.data) {
        if (error.response.status === 422) {
          employee.validationErrors = error.response.data.errors;
        } else {
          employee.error = error.response.data.message;
        }
      } else if (error instanceof Error) {
        employee.error = error.message;
      }
      throw error;
    } finally {
      isSubmitting.value = false;
    }
  },
  onSuccess: () => {
    queryClient.invalidateQueries({
      queryKey: ["userForm"],
    });
    toast.success("Success update employee data");
  },

  onError: (_error) => {
    toast.error("Failed update employee data");
  },
});

const defaultPlaceholder = today(getLocalTimeZone());
// const { updateEmploymentForm } = storeToRefs(employee);

const userCompanyAccess = useUserCompanyAccessStore();
const branch = useBranchStore();
const department = useDepartmentStore();
const position = usePositionStore();

const { branches } = storeToRefs(branch);
const { departments } = storeToRefs(department);
const { positions } = storeToRefs(position);

const branchOpen = ref<boolean>(false);
const departmentOpen = ref<boolean>(false);
const subDepartmentOpen = ref<boolean>(false);
const positionOpen = ref<boolean>(false);

const selectBranch = (id: string) => {
  const isSame = addEmploymentForm.value.branch_id === id;
  addEmploymentForm.value.branch_id = isSame ? "" : id;
  addEmploymentForm.value.department_id = "";
  addEmploymentForm.value.main_department_id = "";
  addEmploymentForm.value.sub_department_id = "";
  addEmploymentForm.value.position_id = "";
  branchOpen.value = false;
};

const selectDepartment = (id: string) => {
  const isSame = addEmploymentForm.value.main_department_id === id;
  addEmploymentForm.value.main_department_id = isSame ? "" : id;
  addEmploymentForm.value.department_id = isSame ? "" : id;
  addEmploymentForm.value.sub_department_id = "";
  addEmploymentForm.value.position_id = "";
  departmentOpen.value = false;
};

const selectSubDepartment = (id: string) => {
  const isSame = addEmploymentForm.value.sub_department_id === id;
  addEmploymentForm.value.sub_department_id = isSame ? "" : id;
  addEmploymentForm.value.department_id = isSame
    ? addEmploymentForm.value.main_department_id
    : id;
  addEmploymentForm.value.position_id = "";
  subDepartmentOpen.value = false;
};

const selectPosition = (id: string) => {
  const isSame = addEmploymentForm.value.position_id === id;
  addEmploymentForm.value.position_id = isSame ? "" : id;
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
  if (addEmploymentForm.value.main_department_id) {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id ===
          addEmploymentForm.value.main_department_id,
    );
  } else {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id ===
          addEmploymentForm.value.main_department_id,
    );
  }
});

watch(
  () => addEmploymentForm.value.branch_id,
  async (newBranchId, _oldBranchId) => {
    let branchId;
    branchId = newBranchId;
    if (userCompanyAccess.selected) {
      addEmploymentForm.value.company_id =
        userCompanyAccess.selected.company.id;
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

watch(
  () => addEmploymentForm.value.department_id,
  async (deptId, _oldDeptId) => {
    if (deptId) {
      await position.getPositionsByDepartmentId(deptId);
    }
  },
);

const getEmployeeData = async ({ queryKey }: QueryFunctionContext) => {
  const [, _selectedStep] = queryKey as ["employmentData", string];
  if (userId && typeof userId === "string") {
    const res = await employee.getEmployeeByUserId(userId);
    return res;
  }
};

const getEmployeeDataQuery = useQuery({
  queryKey: ["employmentData", selectedStep],
  queryFn: getEmployeeData,
  placeholderData: keepPreviousData,
});

const todayDate = today(getLocalTimeZone());

const year = todayDate.year;
const month = todayDate.month;
const day = todayDate.day;

const handleSubmit = () => {
  if (props.forEdit) {
    updateEmployeeMutation.mutate();
  } else {
    submit();
  }
};
</script>

<template>
  <form class="w-full" @submit.prevent="handleSubmit">
    <div class="flex w-full flex-col gap-7">
      <div class="flex flex-col gap-[20px]">
        <p class="font-bold text-[16px]">User</p>

        <div class="flex flex-col gap-[10px]">
          <Label for="name">Full Name</Label>
          <Input
            id="name"
            required
            type="text"
            placeholder="Name"
            v-model="AddUserForm.name"
            class="max-w-[500px]"
          />
          <div
            class="text-sm text-red-600"
            v-if="validationErrors['user.name']"
          >
            <div
              v-for="(msg, index) in validationErrors['user.name']"
              :key="index"
            >
              {{ msg }}
            </div>
          </div>
        </div>

        <div class="flex flex-col gap-[10px]">
          <Label for="email">Email</Label>
          <Input
            id="email"
            type="email"
            required
            placeholder="Email"
            v-model="AddUserForm.email"
            class="max-w-[500px]"
          />
          <div
            class="text-sm text-red-600"
            v-if="validationErrors['user.email']"
          >
            <div
              v-for="(msg, index) in validationErrors['user.email']"
              :key="index"
            >
              {{ msg }}
            </div>
          </div>
        </div>

        <div class="flex flex-col gap-[10px]" v-if="!forEdit">
          <Label for="password">Password</Label>
          <div class="relative max-w-[500px] items-center">
            <Input
              v-model="AddUserForm.password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Password"
              required
              class="max-w-[500px]"
            />
            <span
              class="absolute inset-y-0 right-0 flex items-center justify-center px-2"
            >
              <Button
                type="button"
                size="sm"
                class="bg-transparent p-0 hover:bg-transparent hover:cursor-pointer"
                @click="showPassword = !showPassword"
                :disabled="isLoading"
              >
                <EyeIcon
                  v-if="!showPassword"
                  class="size-5 text-muted-foreground"
                />
                <EyeOffIcon v-else class="size-5 text-muted-foreground" />
              </Button>
            </span>
          </div>
          <div
            class="text-sm text-red-600"
            v-if="validationErrors['user.password']"
          >
            <div
              v-for="(msg, index) in validationErrors['user.password']"
              :key="index"
            >
              {{ msg }}
            </div>
          </div>
        </div>
      </div>

      <div class="flex flex-col gap-[20px]">
        <p class="font-bold text-[16px]">Employment Details</p>
        <div class="grid grid-cols-1 lg:grid-cols-2 w-full gap-[20px]">
          <div class="flex flex-col gap-[10px]">
            <Label for="company">Company</Label>
            <Input
              v-if="userCompanyAccess.selected"
              id="company"
              type="text"
              disabled
              required
              placeholder="Company"
              v-model="userCompanyAccess.selected.company.name"
              class="p-[10px] w-full border border-0 bg-[#f3f3f5]"
            />
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.company']"
            >
              <div
                v-for="(msg, index) in validationErrors['employment.company']"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <!-- branch -->
          <div class="flex flex-col gap-[10px] w-full" v-if="branches">
            <Label for="branch">Branch</Label>
            <Popover v-model:open="branchOpen">
              <PopoverTrigger as-child>
                <Button
                  variant="outline"
                  role="combobox"
                  :aria-expanded="branchOpen"
                  class="justify-between p-[10px] w-full"
                  :disabled="isLoading"
                >
                  <p class="text-left truncate w-[calc(100%-20px)]">
                    {{
                      addEmploymentForm.branch_id
                        ? branches.find(
                            (branch) =>
                              branch.id === addEmploymentForm.branch_id,
                          )?.name
                        : "Select branch..."
                    }}
                  </p>

                  <ChevronsUpDownIcon
                    class="ml-2 h-4 w-4 shrink-0 opacity-50"
                  />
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
                              addEmploymentForm.branch_id === branch.id
                                ? 'opacity-100'
                                : 'opacity-0',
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
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.branch_id']"
            >
              <div
                v-for="(msg, index) in validationErrors['employment.branch_id']"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <!-- department -->
          <div class="flex flex-col gap-[10px] w-full" v-if="mainDepartments">
            <Label for="department">Department</Label>
            <Popover v-model:open="departmentOpen">
              <PopoverTrigger as-child>
                <Button
                  variant="outline"
                  role="combobox"
                  :aria-expanded="departmentOpen"
                  class="w-full justify-between p-[10px]"
                  :disabled="isLoading"
                >
                  {{
                    addEmploymentForm.main_department_id
                      ? mainDepartments.find(
                          (department) =>
                            department.id ===
                            addEmploymentForm.main_department_id,
                        )?.name
                      : "Select department"
                  }}
                  <ChevronsUpDownIcon
                    class="ml-2 h-4 w-4 shrink-0 opacity-50"
                  />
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
                              addEmploymentForm.main_department_id ===
                                department.id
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
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.main_department_id']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'employment.main_department_id'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <!-- sub-department -->
          <div
            class="flex flex-col gap-[10px] w-full"
            v-if="addEmploymentForm.main_department_id && subDepartments"
          >
            <Label for="subDepartment">Sub Department</Label>
            <Popover v-model:open="subDepartmentOpen">
              <PopoverTrigger as-child>
                <Button
                  variant="outline"
                  role="combobox"
                  :aria-expanded="subDepartmentOpen"
                  class="w-full justify-between p-[10px]"
                  :disabled="isLoading"
                >
                  {{
                    addEmploymentForm.sub_department_id
                      ? subDepartments.find(
                          (subDepartment) =>
                            subDepartment.id ===
                            addEmploymentForm.sub_department_id,
                        )?.name
                      : "Select sub department..."
                  }}
                  <ChevronsUpDownIcon
                    class="ml-2 h-4 w-4 shrink-0 opacity-50"
                  />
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
                              addEmploymentForm.sub_department_id ===
                                subDepartment.id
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

          <!-- Position -->
          <div
            class="flex flex-col gap-[10px] w-full"
            v-if="addEmploymentForm.department_id && positions"
          >
            <Label for="position">Position</Label>
            <Popover v-model:open="positionOpen">
              <PopoverTrigger as-child class="p-[10px] w-full">
                <Button
                  variant="outline"
                  role="combobox"
                  :aria-expanded="positionOpen"
                  class="w-full justify-between p-[10px]"
                  :disabled="isLoading"
                >
                  {{
                    addEmploymentForm.position_id
                      ? positions.find(
                          (position) =>
                            position.id === addEmploymentForm.position_id,
                        )?.name
                      : "Select position..."
                  }}
                  <ChevronsUpDownIcon
                    class="ml-2 h-4 w-4 shrink-0 opacity-50"
                  />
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
                              addEmploymentForm.position_id === position.id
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
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.position_id']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'employment.position_id'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px]">
            <Label for="employeeId">Employee ID</Label>
            <Input
              id="employeeId"
              type="text"
              required
              placeholder="Employee ID"
              v-model="addEmploymentForm.id"
              class="w-full"
            />
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['employment.id']"
            >
              <div
                v-for="(msg, index) in validationErrors['employment.id']"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px]">
            <Label for="employeeStatus">Employee Status</Label>
            <Select v-model="addEmploymentForm.employee_status">
              <SelectTrigger class="w-full">
                <SelectValue placeholder="Select employee status" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Employee Status</SelectLabel>
                  <SelectItem value="contract"> Contract </SelectItem>
                  <SelectItem value="permanent"> Permanent </SelectItem>
                  <SelectItem value="intern"> Intern </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.employee_status']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'employment.employee_status'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px] w-full">
            <Label for="startDate">Start Date</Label>
            <Popover>
              <PopoverTrigger as-child>
                <Button
                  variant="outline"
                  :class="
                    cn(
                      'w-full justify-start text-left font-normal',
                      !addEmploymentForm.start_date && 'text-muted-foreground',
                    )
                  "
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{
                    addEmploymentForm.start_date
                      ? addEmploymentForm.start_date
                      : "Pick a date"
                  }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0">
                <Calendar
                  v-model="addEmploymentForm.start_date"
                  :initial-focus="true"
                  :default-placeholder="defaultPlaceholder"
                  layout="month-and-year"
                  :min-value="new CalendarDate(1980, 1, 1)"
                  :max-value="new CalendarDate(year, month, day)"
                />
              </PopoverContent>
            </Popover>
            <div
              class="text-sm text-red-600"
              v-if="validationErrors['employment.start_date']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'employment.start_date'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>
        <div class="flex w-full justify-center mt-5">
          <Button
            class="p-3 w-full max-w-[150px] bg-[#2CAA2C] hover:bg-[#2CAA2C] hover:opacity-85 hover:cursor-pointer disabled:opacity-60 text-white"
            type="submit"
            :disabled="isLoading"
          >
            <Spinner v-if="isSubmitting" />
            <span>Submit</span>
          </Button>
        </div>
      </div>
    </div>
  </form>
</template>

<style scoped></style>
