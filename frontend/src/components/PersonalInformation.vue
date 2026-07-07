<script setup lang="ts">
import { UploadFilled } from "@element-plus/icons-vue";
import { computed } from "vue";
import type { UploadFile } from "element-plus";
import { useEmployeeStore } from "@/stores/employee";
import { cn } from "@/lib/utils";
import { CalendarDate, getLocalTimeZone, today } from "@internationalized/date";
import Label from "./ui/label/Label.vue";
import Input from "./ui/input/Input.vue";
import Popover from "./ui/popover/Popover.vue";
import PopoverTrigger from "./ui/popover/PopoverTrigger.vue";
import Button from "./ui/button/Button.vue";
import { CalendarIcon } from "lucide-vue-next";
import PopoverContent from "./ui/popover/PopoverContent.vue";
import Calendar from "./ui/calendar/Calendar.vue";
import Select from "./ui/select/Select.vue";
import SelectTrigger from "./ui/select/SelectTrigger.vue";
import SelectValue from "./ui/select/SelectValue.vue";
import SelectContent from "./ui/select/SelectContent.vue";
import SelectGroup from "./ui/select/SelectGroup.vue";
import SelectLabel from "./ui/select/SelectLabel.vue";
import SelectItem from "./ui/select/SelectItem.vue";
import { usePersonalInformationStore } from "@/stores/personalInformation";
import { useUserStore } from "@/stores/user";
import { storeToRefs } from "pinia";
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

const personalInformation = usePersonalInformationStore();

const { addPersonalInformationForm } = storeToRefs(personalInformation);

const user = useUserStore();

const { AddUserForm } = user;

addPersonalInformationForm.value.name = AddUserForm.name;
addPersonalInformationForm.value.email = AddUserForm.email;

function handleUpload(uploadFile: UploadFile) {
  if (uploadFile.raw) {
    addPersonalInformationForm.value.imageFile = uploadFile.raw;
    addPersonalInformationForm.value.imageUrl = URL.createObjectURL(
      uploadFile.raw,
    );
  }
}

const employee = useEmployeeStore();

const props = defineProps({
  forSummary: Boolean,
  forEdit: Boolean,
});

const { validationErrors } = storeToRefs(employee);

const route = useRoute();
const userId = route.query.userId;
const { selectedStep } = storeToRefs(employee);

const getPersonalData = async ({ queryKey }: QueryFunctionContext) => {
  const [, _selectedStep] = queryKey as ["personalData", string];
  if (userId && typeof userId === "string") {
    const res = await personalInformation.getUserPersonalInformation(userId);
    return res;
  }
};

const getPersonalDataQuery = useQuery({
  queryKey: ["personalData", selectedStep],
  queryFn: getPersonalData,
  placeholderData: keepPreviousData,
});

const queryClient = useQueryClient();

const updatePersonal = useMutation({
  mutationFn: async () => {
    try {
      const formData = new FormData();
      Object.entries(addPersonalInformationForm.value).forEach(
        ([key, value]) => {
          if (value !== null && value !== undefined) {
            if (value instanceof File) {
              formData.append(key, value);
            } else {
              formData.append(key, String(value));
            }
          }
        },
      );
      const res = await axiosClient.put(
        `/api/personal-informations/user/${userId}`,
        formData,
        {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        },
      );

      return res;
    } catch (error: unknown) {
      if (error instanceof AxiosError && error.response?.data) {
        if (error.response.status === 422) {
          const errors = error.response.data.errors;
          const prefix = "personal.";
          employee.validationErrors = Object.keys(errors).reduce(
            (err, key) => {
              err[`${prefix}${key}`] = errors[key];
              return err;
            },
            {} as Record<string, any>,
          );
        } else {
          employee.error = error.response.data.message;
        }
      } else if (error instanceof Error) {
        employee.error = error.message;
      }
      throw error;
    }
  },

  onSuccess: () => {
    queryClient.invalidateQueries({
      queryKey: ["personalData"],
    });
    toast.success("Success update user personal information");
  },

  onError: (_error) => {
    toast.error("Failed to update user personal information");
  },
});

const handleSubmit = () => {
  updatePersonal.mutate();
};

const isLoading = computed(() => {
  return (
    getPersonalDataQuery.isFetching.value || updatePersonal.isPending.value
  );
});

const todayDate = today(getLocalTimeZone());

const year = todayDate.year;
</script>

<template>
  <form @submit.prevent="handleSubmit">
    <div class="flex w-full max-w-[1000px] flex-col gap-5 text-[13px]">
      <div class="flex flex-col gap-5">
        <p class="font-bold text-[16px]">Profile Picture</p>

        <el-upload
          class="upload-demo"
          drag
          :auto-upload="false"
          :on-change="handleUpload"
          accept=".jpg,.png,"
          :limit="1"
        >
          <el-icon class="el-icon--upload"><upload-filled /></el-icon>
          <div class="el-upload__text">
            Drop file here or <em>click to upload</em>
          </div>
          <template #tip>
            <div class="el-upload__tip">
              jpg/png files with a size less than 1MB
            </div>
          </template>
        </el-upload>
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors['personal.imageFile']"
        >
          <div
            v-for="(msg, index) in validationErrors['personal.imageFile']"
            :key="index"
          >
            {{ msg }}
          </div>
        </div>
      </div>
      <div class="w-[150px] h-[150px] mx-auto">
        <img
          :src="addPersonalInformationForm.imageUrl"
          class="rounded-[8px] w-full h-full object-cover"
          alt="User Avatar"
        />
      </div>
      <div class="flex flex-col gap-[20px]">
        <p class="font-bold text-[16px]">Personal Information</p>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-[20px]">
          <div class="flex flex-col gap-[10px]">
            <Label for="name">Full Name</Label>
            <Input
              id="name"
              disabled
              required
              type="text"
              placeholder="Name"
              v-model="addPersonalInformationForm.name"
              class="border border-0 bg-[#f3f3f5]"
            />
            <div
              class="text-sm text-red-600 mt-2"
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

          <div class="flex flex-col gap-[10px] w-full">
            <Label for="date_of_birth">Date of Birth</Label>
            <Popover>
              <PopoverTrigger as-child :disabled="forSummary">
                <Button
                  variant="outline"
                  :class="
                    cn(
                      'w-full justify-start p-[10px] text-left font-normal',
                      !addPersonalInformationForm.date_of_birth &&
                        'text-muted-foreground',
                    )
                  "
                  :disabled="isLoading"
                >
                  <CalendarIcon class="mr-2 h-4 w-4" />
                  {{
                    addPersonalInformationForm.date_of_birth
                      ? addPersonalInformationForm.date_of_birth.toString()
                      : "Pick a date"
                  }}
                </Button>
              </PopoverTrigger>
              <PopoverContent class="w-auto p-0">
                <Calendar
                  v-model="addPersonalInformationForm.date_of_birth"
                  :initial-focus="true"
                  :default-placeholder="new CalendarDate(year - 18, 1, 1)"
                  layout="month-and-year"
                  :min-value="new CalendarDate(1980, 1, 1)"
                  :max-value="new CalendarDate(year - 18, 1, 1)"
                />
              </PopoverContent>
            </Popover>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.date_of_birth']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'personal.date_of_birth'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px]">
            <Label for="id_card_number">ID Card Number</Label>
            <Input
              :disabled="forSummary"
              id="id_card_number"
              required
              type="text"
              placeholder="ID Card Number"
              v-model="addPersonalInformationForm.id_card_number"
            />
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.id_card_number']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'personal.id_card_number'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px]">
            <Label for="maritalStatus">Marital Status</Label>
            <Select v-model="addPersonalInformationForm.marital_status">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select marital status" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Marital Status</SelectLabel>
                  <SelectItem value="married"> Married </SelectItem>
                  <SelectItem value="single"> Single </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.marital_status']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'personal.marital_status'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-[10px]">
            <Label for="address">Address</Label>
            <Input
              :disabled="forSummary"
              id="address"
              required
              type="text"
              placeholder="Address"
              v-model="addPersonalInformationForm.address"
            />
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.address']"
            >
              <div
                v-for="(msg, index) in validationErrors['personal.address']"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-col gap-[20px]">
        <p class="font-bold text-[16px]">Contact Information</p>
        <div class="grid grid-cols-1 gap-5">
          <div class="flex flex-col gap-[10px]">
            <Label for="phone_number">Phone Number</Label>
            <Input
              :disabled="forSummary"
              id="phone_number"
              required
              type="text"
              placeholder="Phone Number"
              v-model="addPersonalInformationForm.phone_number"
            />
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.phone_number']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'personal.phone_number'
                ]"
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
              required
              disabled
              type="text"
              placeholder="Email"
              v-model="addPersonalInformationForm.email"
            />
            <div
              class="text-sm text-red-600 mt-2"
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

          <div class="flex flex-col gap-[10px]">
            <Label for="emergency_contact">Emergency Contact</Label>
            <Input
              :disabled="forSummary"
              id="emergency_contact"
              required
              type="text"
              placeholder="Emergency Contact"
              v-model="addPersonalInformationForm.emergency_contact"
            />
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors['personal.emergency_contact']"
            >
              <div
                v-for="(msg, index) in validationErrors[
                  'personal.emergency_contact'
                ]"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>
      </div>
      <Button
        class="flex justify-between px-[20px] py-[15px] gap-[10px] bg-[#4C41E2] text-white items-center hover:cursor-pointer hover:bg-[#4C41E2] hover:opacity-85 w-fit mx-auto"
        type="submit"
        :disabled="isLoading"
      >
        <Spinner v-if="updatePersonal.isPending.value" />
        <p>Save Changes</p>
      </Button>
    </div>
  </form>
</template>

<style scoped></style>
