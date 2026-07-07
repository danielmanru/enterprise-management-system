<script setup lang="ts">
import Button from "@/components/ui/button/Button.vue";
import Checkbox from "@/components/ui/checkbox/Checkbox.vue";
import Command from "@/components/ui/command/Command.vue";
import CommandEmpty from "@/components/ui/command/CommandEmpty.vue";
import CommandGroup from "@/components/ui/command/CommandGroup.vue";
import CommandInput from "@/components/ui/command/CommandInput.vue";
import CommandItem from "@/components/ui/command/CommandItem.vue";
import CommandList from "@/components/ui/command/CommandList.vue";
import Input from "@/components/ui/input/Input.vue";
import Label from "@/components/ui/label/Label.vue";
import Popover from "@/components/ui/popover/Popover.vue";
import PopoverContent from "@/components/ui/popover/PopoverContent.vue";
import PopoverTrigger from "@/components/ui/popover/PopoverTrigger.vue";
import { Spinner } from "@/components/ui/spinner";
import { cn } from "@/lib/utils";
import { useAuthstore } from "@/stores/auth";
import { useBranchStore } from "@/stores/branch";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useDepartmentStore } from "@/stores/department";
import { usePositionStore } from "@/stores/position";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { CheckIcon, ChevronsUpDownIcon } from "lucide-vue-next";
import { storeToRefs } from "pinia";
import { watch } from "vue";
import { computed, ref, watchEffect } from "vue";
import { useRouter } from "vue-router";

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Positions";

breadcrumb.set([
  {
    label: userCompanyAccess.selected?.company.name ?? "",
    to: "/company",
  },
  {
    label: "Positions List",
    to: "/positions",
  },
  {
    label: "Add Position",
    // to:"/add",
  },
]);

const form = ref({
  company: "",
  branch_id: "",
  department_id: "",
  sub_department_id: "",
  name: "",
});

const branch = useBranchStore();
const department = useDepartmentStore();
const position = usePositionStore();

const branchOpen = ref<boolean>(false);
const departmentOpen = ref<boolean>(false);
const subDepartmentOpen = ref<boolean>(false);

const { branches } = storeToRefs(branch);
const { departments } = storeToRefs(department);

const selectBranch = (id: string) => {
  const isSame = form.value.branch_id === id;

  form.value.branch_id = isSame ? "" : id;
  form.value.department_id = "";
  form.value.sub_department_id = "";
  branchOpen.value = false;
};

const selectDepartment = (id: string) => {
  const isSame = form.value.department_id === id;

  form.value.department_id = isSame ? "" : id;
  form.value.sub_department_id = "";
  departmentOpen.value = false;
};

const selectSubDepartment = (id: string) => {
  const isSame = form.value.sub_department_id === id;

  form.value.sub_department_id = isSame ? "" : id;
  subDepartmentOpen.value = false;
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
  if (form.value.department_id) {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id === form.value.department_id,
    );
  } else {
    return (departments.value ?? []).filter(
      (department) =>
        department.main_department !== null &&
        department.main_department.id === form.value.department_id,
    );
  }
});

watch(
  () => form.value.branch_id,
  async (branchId) => {
    if (branchId) {
      await department.getDepartmentByBranchId(branchId);
    } else if (userCompanyAccess.selected) {
      await department.getDepartmentByCompanyId(
        userCompanyAccess.selected.company.id,
      );
    }
  },
);

watchEffect(async () => {
  if (!userCompanyAccess.selected) return;

  form.value.company = userCompanyAccess.selected.company.name;
  await department.getDepartmentByCompanyId(
    userCompanyAccess.selected.company.id,
  );
  await branch.getBranchByCompanyId(userCompanyAccess.selected.company.id);
});

const forSubDeparment = ref(false);

const error = ref({
  department: "",
  name: "",
});

const submit = async () => {
  if (form.value.sub_department_id) {
    await position.addPosition(form.value, form.value.sub_department_id);
    router.replace({
      name: "PositionsList",
    });
  } else if (form.value.department_id) {
    await position.addPosition(form.value, form.value.department_id);
    router.replace({
      name: "PositionsList",
    });
  } else if (!form.value.department_id) {
    error.value.department = "This field is required";
  } else if (!form.value.name) {
    error.value.name = "This field is required";
  }
};

const { validationErrors } = storeToRefs(position);
const router = useRouter();
</script>

<template>
  <div class="flex flex-col p-[20px] gap-[30px] max-w-[850px]">
    <p class="font-bold text-[16px]">Add Position</p>
    <form class="flex flex-col gap-[20px]" @submit.prevent="submit">
      <div class="flex flex-col gap-[5px]">
        <Label for="company">Company</Label>
        <Input
          id="company"
          type="text"
          placeholder="Name"
          disabled
          v-model="form.company"
          class="disabled:font-grey-500 border-0 disabled:bg-[#f3f3f5]"
        />
      </div>
      <!-- branch -->
      <div class="flex flex-col gap-[5px]" v-if="branches">
        <Label for="branch">Branch</Label>
        <Popover v-model:open="branchOpen">
          <PopoverTrigger as-child>
            <Button
              variant="outline"
              role="combobox"
              :aria-expanded="branchOpen"
              class="justify-between"
            >
              {{
                form.branch_id
                  ? branches.find((branch) => branch.id === form.branch_id)
                      ?.name
                  : "Select branch..."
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
                          form.branch_id === branch.id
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

      <!-- department -->
      <div class="flex flex-col gap-[5px]" v-if="mainDepartments">
        <Label for="department">Department</Label>
        <Popover v-model:open="departmentOpen">
          <PopoverTrigger as-child>
            <Button
              variant="outline"
              role="combobox"
              :aria-expanded="departmentOpen"
              class="justify-between"
            >
              {{
                form.department_id
                  ? mainDepartments.find(
                      (department) => department.id === form.department_id,
                    )?.name
                  : "Select department..."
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
                          form.department_id === department.id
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
      <div class="text-sm text-red-600" v-if="error.department">
        <p>{{ error.department }}</p>
      </div>
      <!-- sub-department -->
      <div
        class="flex flex-col gap-[5px]"
        v-if="form.department_id && subDepartments"
      >
        <div class="flex gap-[30px] justify-start items-center">
          <Label for="subDepartment">Sub Department</Label>
          <Checkbox
            class="border border-2 border-black"
            id="subDepartment"
            v-model="forSubDeparment"
          />
        </div>
        <Popover v-if="forSubDeparment" v-model:open="subDepartmentOpen">
          <PopoverTrigger as-child>
            <Button
              variant="outline"
              role="combobox"
              :aria-expanded="subDepartmentOpen"
              class="justify-between"
            >
              {{
                form.sub_department_id
                  ? subDepartments.find(
                      (subDepartment) =>
                        subDepartment.id === form.sub_department_id,
                    )?.name
                  : "Select sub department..."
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
                          form.sub_department_id === subDepartment.id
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
      <div class="flex flex-col gap-[5px]">
        <Label for="name">Position Name</Label>
        <Input id="name" type="text" placeholder="Name" v-model="form.name" />
      </div>
      <div class="text-sm text-red-600 mt-2" v-if="validationErrors.name">
        <div v-for="(msg, index) in validationErrors.name" :key="index">
          {{ msg }}
        </div>
      </div>
      <Button
        type="submit"
        :disabled="position.loading"
        class="px-[20px] py-[15px] m-auto bg-[#2caa2c] text-white hover:cursor-pointer hover:opacity-90 hover:bg-[#2caa2c]"
        ><Spinner v-if="position.loading" />Add</Button
      >
    </form>
  </div>
</template>

<style scoped></style>
