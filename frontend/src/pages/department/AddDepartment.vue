<script setup lang="ts">
import Input from "@/components/ui/input/Input.vue";
import Label from "@/components/ui/label/Label.vue";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { onMounted, ref } from "vue";
import { CheckIcon, ChevronsUpDownIcon } from "lucide-vue-next";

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
import { useDepartmentStore, type Department } from "@/stores/department";
import { useBranchStore } from "@/stores/branch";
import { storeToRefs } from "pinia";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { useRouter } from "vue-router";
import { useAuthstore } from "@/stores/auth";
import { cn } from "@/lib/utils";
import Checkbox from "@/components/ui/checkbox/Checkbox.vue";
import { useQuery, type QueryFunctionContext } from "@tanstack/vue-query";
import axiosClient from "@/axios";
import { toast } from "vue-sonner";

const userCompanyAccess = useUserCompanyAccessStore();
const branch = useBranchStore();
const { branches } = storeToRefs(branch);

const branchComboboxOpen = ref(false);
const departmentComboboxOpen = ref(false);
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
    label: "Add Department",
    // to: "/departments/add",
  },
]);

const form = ref({
  company: "",
  branch: "",
  main_department_id: "",
  name: "",
  code: "",
});

onMounted(async () => {
  if (userCompanyAccess.selected) {
    await branch.getBranchByCompanyId(userCompanyAccess.selected?.company.id);
  }
});

form.value.company = userCompanyAccess.selected?.company.name ?? "";

const department = useDepartmentStore();

const forMainDepartment = ref<boolean>(false);

const handleAddCompanyDepartment = async () => {
  if (!forMainDepartment) {
    form.value.main_department_id == null;
  }
  if (userCompanyAccess.selected) {
    try {
      await department.addCompanyDepartment(
        form.value,
        userCompanyAccess.selected.company.id,
      );
      router.push({
        name: "DepartmentList",
      });
    } catch (error) {
      toast.error("Failed to add department");
    }
  }
};

const handleAddBranchDepartment = async (branch_id: string) => {
  if (!forMainDepartment) {
    form.value.main_department_id == null;
  }
  if (userCompanyAccess.selected) {
    try {
      await department.addBranchDepartment(form.value, branch_id);
      router.push({
        name: "DepartmentList",
      });
    } catch (error) {
      toast.error("Failed to add department");
    }
  }
};

const { validationErrors } = storeToRefs(department);
const router = useRouter();

const getDepartment = async ({ queryKey }: QueryFunctionContext) => {
  const [, company_id, branch_id] = queryKey as ["branches", string, string];
  if (!form.value.branch) {
    const res = await axiosClient.get(
      `/api/companies/${company_id}/departments?paginate=false`,
    );
    return res.data;
  }
  if (form.value.branch) {
    const res = await axiosClient.get(
      `/api/branches/${branch_id}/departments?paginate=false`,
    );
    return res.data;
  }
};

const getDepartmentQuery = useQuery({
  queryKey: [
    "department",
    userCompanyAccess.selected?.company.id,
    form.value.branch,
  ],
  queryFn: getDepartment,
});

const submit = async () => {
  if (form.value.branch) {
    await handleAddBranchDepartment(form.value.branch);
  } else if (!form.value.branch) {
    await handleAddCompanyDepartment();
  }
};
</script>

<template>
  <div
    class="max-w-[850px] flex flex-col px-[20px] py-[20px] gap-[30px] text-[13px]"
  >
    <div class="w-full">
      <p class="font-bold text-[16px]">Add Department</p>
    </div>
    <div class="flex flex-col gap-[20px]">
      <div class="flex flex-col gap-[6px]">
        <Label for="company">Company</Label>
        <Input
          disabled
          id="company"
          type="text"
          placeholder="Company"
          v-model="form.company"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <div v-if="branches" class="flex flex-col gap-[6px]">
        <Label for="branch">Branch</Label>
        <Popover v-model:open="branchComboboxOpen">
          <PopoverTrigger as-child>
            <Button
              variant="outline"
              role="combobox"
              :aria-expanded="branchComboboxOpen"
              class="p-[10px] justify-between"
            >
              {{
                form.branch
                  ? branches.find((branch) => branch.id === form.branch)?.name
                  : "Select branch..."
              }}
              <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
            </Button>
          </PopoverTrigger>
          <PopoverContent class="p-[10px]">
            <Command>
              <CommandInput placeholder="Search branch..." />
              <CommandList>
                <CommandEmpty>No branch found.</CommandEmpty>
                <CommandGroup>
                  <CommandItem
                    v-for="branch in branches"
                    :key="branch.id"
                    :value="branch.id"
                    @select="
                      () => {
                        form.branch =
                          form.branch === branch.id ? '' : branch.id;
                        branchComboboxOpen = false;
                      }
                    "
                  >
                    <CheckIcon
                      :class="
                        cn(
                          'mr-2 h-4 w-4',
                          form.branch === branch.id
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
      </div>
      <div class="flex gap-[30px] justify-start items-center">
        <Label for="subDepartment">Sub Department ?</Label>
        <Checkbox
          class="border border-2 border-black"
          id="subDepartment"
          v-model="forMainDepartment"
        />
      </div>
      <div v-if="forMainDepartment" class="flex flex-col gap-[6px]">
        <Label for="mainDepartment">Main Department</Label>
        <Popover v-model:open="departmentComboboxOpen">
          <PopoverTrigger as-child>
            <Button
              variant="outline"
              role="combobox"
              :aria-expanded="departmentComboboxOpen"
              class="p-[10px] justify-between"
            >
              {{
                form.main_department_id
                  ? getDepartmentQuery.data.value.data.find(
                      (department: Department) =>
                        department.id === form.main_department_id,
                    )?.name
                  : "Select department..."
              }}
              <ChevronsUpDownIcon class="ml-2 h-4 w-4 shrink-0 opacity-50" />
            </Button>
          </PopoverTrigger>
          <PopoverContent class="p-[10px]">
            <Command>
              <CommandInput placeholder="Search department..." />
              <CommandList>
                <CommandEmpty>No department found.</CommandEmpty>
                <CommandGroup>
                  <CommandItem
                    v-for="department in getDepartmentQuery.data.value.data.filter(
                      (item: Department) => item.main_department == null,
                    )"
                    :key="department.id"
                    :value="department.id"
                    @select="
                      () => {
                        form.main_department_id =
                          form.main_department_id === department.id
                            ? ''
                            : department.id;
                        departmentComboboxOpen = false;
                      }
                    "
                  >
                    <CheckIcon
                      :class="
                        cn(
                          'mr-2 h-4 w-4',
                          form.main_department_id === department.id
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
        <Label for="name">Department Code</Label>
        <Input id="code" type="text" placeholder="Code" v-model="form.code" />
        <div class="text-sm text-red-600 mt-2" v-if="validationErrors.code">
          <div v-for="(msg, index) in validationErrors.code" :key="index">
            {{ msg }}
          </div>
        </div>
      </div>
    </div>
    <Button
      @click="submit"
      :disabled="department.loading"
      class="px-[20px] py-[15px] m-auto bg-[#2caa2c] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#2caa2c]"
      ><Spinner v-if="department.loading" />Add</Button
    >
  </div>
</template>

<style scoped></style>
