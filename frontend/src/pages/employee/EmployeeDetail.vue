<script setup lang="ts">
import Button from "@/components/ui/button/Button.vue";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { ref, watch, watchEffect } from "vue";
import AlertDialog from "@/components/ui/alert-dialog/AlertDialog.vue";
import AlertDialogAction from "@/components/ui/alert-dialog/AlertDialogAction.vue";
import AlertDialogCancel from "@/components/ui/alert-dialog/AlertDialogCancel.vue";
import AlertDialogContent from "@/components/ui/alert-dialog/AlertDialogContent.vue";
import AlertDialogDescription from "@/components/ui/alert-dialog/AlertDialogDescription.vue";
import AlertDialogFooter from "@/components/ui/alert-dialog/AlertDialogFooter.vue";
import AlertDialogHeader from "@/components/ui/alert-dialog/AlertDialogHeader.vue";
import AlertDialogTitle from "@/components/ui/alert-dialog/AlertDialogTitle.vue";
import AlertDialogTrigger from "@/components/ui/alert-dialog/AlertDialogTrigger.vue";
import { FileText } from "lucide-vue-next";
import { useMutation } from "@tanstack/vue-query";
import axiosClient from "@/axios";
import { useAuthstore } from "@/stores/auth";
import { storeToRefs } from "pinia";
import { Icon } from "@iconify/vue";
import { useEmployeeStore } from "@/stores/employee";
import { toast } from "vue-sonner";
import router from "@/router";

const breadcrumbLabel = ref<string>("");

const props = defineProps({
  userId: String,
});

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);

selectedSidebarMenu.value = "Employees";

watchEffect(() => {
  breadcrumb.set([
    {
      label: userCompanyAccess.selected?.company.name ?? "",
      to: "/company",
    },
    {
      label: "Employee List",
      to: "/employees",
    },
    {
      label: breadcrumbLabel.value,
    },
  ]);
});

const employeeData = ref();

const user_id = ref(props.userId);

watch(
  user_id,
  async (id) => {
    const res = await axiosClient.get(`/api/employees/details/${id}`);
    employeeData.value = res.data.data;
    breadcrumbLabel.value = res.data.data.user.name;
  },
  { immediate: true },
);

const employee = useEmployeeStore();

const deleteUser = useMutation({
  mutationFn: async (userId: string) => {
    return await axiosClient.delete(`/api/users/${userId}`);
  },
  onMutate: () => {
    return {
      toastId: toast.loading("Deleting employee data...", {
        duration: Infinity,
      }),
    };
  },
  onSuccess: async (_data, _variables, context) => {
    toast.dismiss(context?.toastId);
    employee.successDelete = true;
    await router.replace({
      name: "EmployeesList",
    });
  },

  onError: (_error, _variables, context) => {
    toast.dismiss(context?.toastId);
    toast.error("Failed to delete employee.");
  },
});
</script>

<template>
  <div
    class="flex flex-col p-[20px] gap-[20px] text-[13px]"
    v-if="employeeData"
  >
    <div class="flex flex-col gap-[20px]">
      <div class="flex justify-between items-center">
        <p class="text-[16px] font-bold">Employee Detail</p>
        <div class="flex justify-center gap-[10px]">
          <RouterLink
            :to="{
              name: 'EditEmployee',
              query: {
                userId,
                userName: employeeData.user.name,
              },
            }"
          >
            <Button
              variant="ghost"
              :disabled="deleteUser.isPending.value"
              class="hover:cursor-pointer"
            >
              <Icon
                icon="lucide:square-pen"
                style="width: 20px; height: 20px; color: #4c41e2"
              />
            </Button>
          </RouterLink>
          <AlertDialog>
            <AlertDialogTrigger as-child class="hover:cursor-pointer">
              <Button variant="ghost" :disabled="deleteUser.isPending.value">
                <Icon
                  icon="lucide:trash-2"
                  style="width: 20px; height: 20px; color: #f60c0c"
                />
              </Button>
            </AlertDialogTrigger>
            <AlertDialogContent>
              <AlertDialogHeader>
                <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
                <AlertDialogDescription>
                  <p>This action will move this employee data to the trash.</p>
                  <br />
                  <p>You can restore it later.</p>
                </AlertDialogDescription>
              </AlertDialogHeader>
              <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <AlertDialogAction
                  v-if="typeof userId === 'string'"
                  @click="deleteUser.mutate(userId)"
                  >Continue</AlertDialogAction
                >
              </AlertDialogFooter>
            </AlertDialogContent>
          </AlertDialog>
        </div>
      </div>

      <div class="flex justify-between">
        <div
          class="flex w-full flex-col justify-center items-center gap-[20px]"
        >
          <img
            :src="employeeData.personal?.imageUrl"
            alt="Employee Avatar"
            class="rounded-[8px] w-[150px] h-[150px] object-cover"
          />

          <div class="flex flex-col justify-center items-center h-full">
            <p>{{ employeeData.user.name }}</p>
            <p>{{ employeeData.employment.position }}</p>
            <p>
              {{
                employeeData.employment.employee_status.replace(
                  /\b\w/g,
                  (c: string) => c.toUpperCase(),
                )
              }}
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-col gap-[20px]">
      <p class="text-[16px] font-bold">Employment Information</p>
      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-[30px]"
      >
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Company</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.company }}</p>
          </div>
        </div>
        <div
          class="flex flex-col gap-[10px]"
          v-if="employeeData.employment.branch"
        >
          <p class="font-medium text-[14px]">Branch</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.branch }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Department</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.main_department }}</p>
          </div>
        </div>
        <div
          class="flex flex-col gap-[10px]"
          v-if="employeeData.employment.sub_department"
        >
          <p class="font-medium text-[14px]">Sub-Department</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.sub_department }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Position</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.position }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Employee ID</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.id }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Employee Status</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>
              {{
                employeeData.employment.employee_status.replace(
                  /\b\w/g,
                  (c: string) => c.toUpperCase(),
                )
              }}
            </p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Start Date</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.employment.start_date }}</p>
          </div>
        </div>
      </div>
    </div>
    <div v-if="employeeData.personal" class="flex flex-col gap-[20px]">
      <p class="font-bold text-[16px]">Personal Information</p>
      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-[30px]"
      >
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Date of Birth</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.personal.date_of_birth }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">ID Card Number</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.personal.id_card_number }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Marital Status</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>
              {{
                employeeData.personal.marital_status.replace(
                  /\b\w/g,
                  (c: string) => c.toUpperCase(),
                )
              }}
            </p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Address</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.personal.address }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Phone</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.personal.phone_number }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Emergency Contact</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p>{{ employeeData.personal.emergency_contact }}</p>
          </div>
        </div>
        <div class="flex flex-col gap-[10px]">
          <p class="font-medium text-[14px]">Email</p>
          <div
            class="max-w-[400px] bg-[#F3F3F5] p-[10px] rounded-[8px] flex items-center"
          >
            <p class="text-wrap">{{ employeeData.personal.email }}</p>
          </div>
        </div>
      </div>
    </div>
    <div
      v-if="employeeData.educations.length !== 0"
      class="flex flex-col gap-[20px] max-w-[1000px]"
    >
      <p class="font-bold text-[16px]">Education</p>
      <div
        class="flex flex-col gap-[10px]"
        v-for="edu in employeeData.educations"
      >
        <p class="font-bold text-[14px]">{{ edu.school }}</p>
        <div class="flex flex-col">
          <div class="flex justify-between">
            <p>Field of Study</p>
            <p>{{ edu.field_of_study }}</p>
          </div>
          <div class="flex justify-between">
            <p>GPA</p>
            <p>{{ edu.grade }}</p>
          </div>
          <div class="flex justify-between">
            <p>Period</p>
            <p>
              {{
                `${edu.start_month.replace(/\b\w/g, (c: string) =>
                  c.toUpperCase(),
                )} ${edu.start_year} - ${edu.end_month.replace(
                  /\b\w/g,
                  (c: string) => c.toUpperCase(),
                )} ${edu.end_year}`
              }}
            </p>
          </div>

          <a
            v-if="edu.docUrl"
            :href="edu.docUrl"
            class="text-[#0000EE] hover:opacity-75 mt-4"
          >
            <Button
              :disabled="deleteUser.isPending.value"
              class="p-[5px] bg-[#f3f3f5] flex gap-[5px] text-black hover:cursor-pointer hover:text-white"
            >
              <FileText class="h-[20px] w-[20px]" />
              <p>Education Ceritifate</p>
            </Button>
          </a>
        </div>
      </div>
    </div>
    <div
      v-if="employeeData.works.length !== 0"
      class="flex flex-col gap-[20px] max-w-[1000px]"
    >
      <p class="font-bold text-[16px]">Work Experience</p>
      <div class="flex flex-col gap-[10px]" v-for="work in employeeData.works">
        <p class="font-bold text-[14px]">{{ work.position }}</p>
        <div class="flex flex-col">
          <div class="flex justify-between">
            <p>Company</p>
            <p>{{ work.company }}</p>
          </div>
          <div class="flex justify-between">
            <p>Period</p>
            <p>
              {{
                `${work.start_month.replace(/\b\w/g, (c: string) =>
                  c.toUpperCase(),
                )} ${work.start_year} - ${work.end_month.replace(
                  /\b\w/g,
                  (c: string) => c.toUpperCase(),
                )} ${work.end_year}`
              }}
            </p>
          </div>

          <a
            v-if="work.docUrl"
            :href="work.docUrl"
            class="text-[#0000EE] hover:opacity-75 mt-4"
          >
            <Button
              :disabled="deleteUser.isPending.value"
              class="p-[5px] bg-[#f3f3f5] flex gap-[5px] text-black hover:cursor-pointer hover:text-white"
            >
              <FileText class="h-[20px] w-[20px]" />
              <p>Letter of Employment</p>
            </Button>
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
