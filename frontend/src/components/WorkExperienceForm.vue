<script setup lang="ts">
import { computed, ref } from "vue";
import Input from "./ui/input/Input.vue";
import Label from "./ui/label/Label.vue";
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import Button from "./ui/button/Button.vue";
import { Plus } from "lucide-vue-next";
import { storeToRefs } from "pinia";
import {
  useWorkExperienceStore,
  type WorkExperience,
} from "@/stores/workExperience";
import { useEmployeeStore } from "@/stores/employee";
import { useRoute } from "vue-router";
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import axiosClient from "@/axios";
import AlertDialog from "./ui/alert-dialog/AlertDialog.vue";
import AlertDialogTrigger from "./ui/alert-dialog/AlertDialogTrigger.vue";
import { Icon } from "@iconify/vue";
import AlertDialogContent from "./ui/alert-dialog/AlertDialogContent.vue";
import AlertDialogHeader from "./ui/alert-dialog/AlertDialogHeader.vue";
import AlertDialogTitle from "./ui/alert-dialog/AlertDialogTitle.vue";
import AlertDialogDescription from "./ui/alert-dialog/AlertDialogDescription.vue";
import AlertDialogFooter from "./ui/alert-dialog/AlertDialogFooter.vue";
import AlertDialogCancel from "./ui/alert-dialog/AlertDialogCancel.vue";
import Spinner from "./ui/spinner/Spinner.vue";
import AlertDialogAction from "./ui/alert-dialog/AlertDialogAction.vue";
import { AxiosError } from "axios";
import { toast } from "vue-sonner";

const workExperience = useWorkExperienceStore();

const { addWorkExperienceForm } = storeToRefs(workExperience);

const yearNow = new Date().getFullYear();

const handleFileChange = (event: Event, index: number) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];

  if (file) {
    if (file.type !== "application/pdf") {
      alert("Only PDF Allowed!");
      target.value = "";
      return;
    }

    if (addWorkExperienceForm.value && addWorkExperienceForm.value[index]) {
      addWorkExperienceForm.value[index].docFile = file;
      addWorkExperienceForm.value[index].docUrl = URL.createObjectURL(file);
    }
  }
};
const months: string[] = [
  "january",
  "february",
  "march",
  "april",
  "may",
  "june",
  "july",
  "august",
  "september",
  "october",
  "november",
  "december",
];

const handleAddForm = () => {
  if (addWorkExperienceForm.value == null) {
    addWorkExperienceForm.value = [
      {
        newData: true,
        position: "",
        company: "",
        start_month: "",
        start_year: undefined,
        end_month: "",
        end_year: undefined,
        letter_of_employment_public_id: "",
        docFile: null,
        docUrl: "",
      },
    ];
  } else {
    addWorkExperienceForm.value.push({
      newData: true,
      position: "",
      company: "",
      start_month: "",
      start_year: undefined,
      end_month: "",
      end_year: undefined,
      letter_of_employment_public_id: "",
      docFile: null,
      docUrl: "",
    });
  }
};

const props = defineProps({
  forSummary: Boolean,
  forEdit: Boolean,
});

const employee = useEmployeeStore();

const { validationErrors } = storeToRefs(employee);

const route = useRoute();
const userId = route.query.userId;
const { selectedStep } = storeToRefs(employee);

const getWorkExperienceData = async ({ queryKey }: QueryFunctionContext) => {
  const [, _selectedStep] = queryKey as ["workExperienceData", string];
  if (userId && typeof userId === "string") {
    const res = await workExperience.getUserWorkExperience(userId);
    return res;
  }
};

const getWorkExperienceDataQuery = useQuery({
  queryKey: ["workExperienceData", selectedStep],
  queryFn: getWorkExperienceData,
  placeholderData: keepPreviousData,
  refetchOnWindowFocus: false,
});

const queryClient = useQueryClient();

const updateWorkExperinece = useMutation({
  mutationFn: async ({
    payload,
    index,
  }: {
    payload: WorkExperience;
    index: number;
  }) => {
    try {
      employee.validationErrors = {};
      pendingIndex.value = index;
      const workExperienceId = payload.id;
      const formData = new FormData();
      Object.entries(payload).forEach(([key, value]) => {
        if (value !== null && value !== undefined) {
          formData.append(key, value);
        }
      });
      const res = await axiosClient.put(
        `/api/work-experiences/${workExperienceId}`,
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
          const prefix = `works.${index}.`;
          employee.validationErrors = Object.keys(errors).reduce(
            (err, key) => {
              err[`${prefix}${key}`] = errors[key];
              return err;
            },
            {} as Record<string, any>,
          );
          console.log(employee.validationErrors);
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
      queryKey: ["workExperienceData"],
    });

    toast.success("Work experience has been updated");
  },

  onError: (_error) => {
    toast.error("Failed to update work experience");
  },
});

const addWorkExperience = useMutation({
  mutationFn: async ({
    payload,
    index,
  }: {
    payload: WorkExperience;
    index: number;
  }) => {
    try {
      employee.validationErrors = {};
      pendingIndex.value = index;
      const formData = new FormData();
      Object.entries(payload).forEach(([key, value]) => {
        if (value !== null && value !== undefined) {
          formData.append(key, value);
        }
      });
      if (typeof userId === "string") {
        const res = await axiosClient.post(
          `/api/work-experiences/users/${userId}`,
          formData,
          {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          },
        );

        return res;
      }
    } catch (error: unknown) {
      if (error instanceof AxiosError && error.response?.data) {
        if (error.response.status === 422) {
          const errors = error.response.data.errors;
          const prefix = `works.${index}.`;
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
      queryKey: ["workExperienceData"],
    });

    toast.success("Work experience has been recorded");
  },

  onError: (_error) => {
    toast.error("Failed to store work experience");
  },
});

const deleteWorkExperience = useMutation({
  mutationFn: async (workExperienceId: string) => {
    return await axiosClient.delete(
      `/api/work-experiences/${workExperienceId}`,
    );
  },

  onSuccess: () => {
    queryClient.invalidateQueries({
      queryKey: ["workExperienceData"],
    });
    employee.validationErrors = {};
    toast.success("Work experience has been deleted");
  },

  onError: (_error) => {
    toast.error("Failed to delete work experience");
  },
});

const pendingIndex = ref<null | number>(null);

const isLoading = computed(() => {
  return (
    getWorkExperienceDataQuery.isPending.value ||
    updateWorkExperinece.isPending.value ||
    addWorkExperience.isPending.value ||
    deleteWorkExperience.isPending.value
  );
});
</script>

<template>
  <div class="flex w-full max-w-[1000px] flex-col gap-[10px] p-[20px]">
    <p class="font-bold">Work Experience</p>
    <div
      class="p-[10px] flex w-full bg-[#0077CC]/70 rounded-[8px] text-white"
      v-if="!forSummary"
    >
      <p>Add work experience in order from the latest. Maximum of 5 items.</p>
    </div>
    <div
      class="flex flex-col gap-[20px]"
      v-for="(work, index) in addWorkExperienceForm"
    >
      <div class="flex justify-between p-[10px]">
        <p class="font-bold">{{ `#${index + 1}` }}</p>
        <AlertDialog v-if="index != 0 && !forSummary && forEdit && work.id">
          <AlertDialogTrigger
            as-child
            class="bg-transparent hover:bg-transparent hover:cursor-pointer"
            :disabled="isLoading"
          >
            <Button>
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
                <p>This action will remove this work experience data.</p>
              </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
              <AlertDialogCancel>Cancel</AlertDialogCancel>
              <AlertDialogAction @click="deleteWorkExperience.mutate(work.id)"
                >Continue</AlertDialogAction
              >
            </AlertDialogFooter>
          </AlertDialogContent>
        </AlertDialog>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="position">Position</Label>
        <Input
          :disabled="forSummary"
          id="position"
          required
          class="p-[10px]"
          v-model="work.position"
          type="text"
          placeholder="Position"
        />
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`works.${index}.position`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`works.${index}.position`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="company">Company</Label>
        <Input
          :disabled="forSummary"
          id="company"
          required
          class="p-[10px]"
          v-model="work.company"
          type="text"
          placeholder="Company"
        />
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`works.${index}.company`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`works.${index}.company`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="start_date">Start Date</Label>
        <div class="grid grid-cols-1 gap-[20px] sm:grid-cols-2">
          <div class="flex min-w-0 flex-col">
            <Select v-model="work.start_month">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select month" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Month</SelectLabel>
                  <SelectItem v-for="month in months" :value="month">
                    {{ month.replace(/\b\w/g, (c) => c.toUpperCase()) }}
                  </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
          </div>
          <div class="flex min-w-0 flex-col">
            <Select v-model="work.start_year">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select year" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Year</SelectLabel>
                  <SelectItem
                    v-for="year in yearNow - 1999"
                    :key="yearNow - year + 1"
                    :value="yearNow - year + 1"
                  >
                    {{ yearNow - year + 1 }}
                  </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors[`works.${index}.start_year`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `works.${index}.start_year`
                ]"
                :key="idx"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="start_date">End Date</Label>
        <div class="grid grid-cols-1 gap-[20px] sm:grid-cols-2">
          <div class="flex min-w-0 flex-col">
            <Select v-model="work.end_month">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select month" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Month</SelectLabel>
                  <SelectItem v-for="month in months" :value="month">
                    {{ month.replace(/\b\w/g, (c) => c.toUpperCase()) }}
                  </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors[`works.${index}.end_month`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `works.${index}.end_month`
                ]"
                :key="idx"
              >
                {{ msg }}
              </div>
            </div>
          </div>
          <div class="flex min-w-0 flex-col">
            <Select v-model="work.end_year">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select year" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Year</SelectLabel>
                  <SelectItem
                    v-if="
                      months.indexOf(work.end_month) <
                      months.indexOf(work.start_month)
                    "
                    v-for="year in yearNow - (work.start_year ?? 1999)"
                    :key="yearNow - year + 1"
                    :value="yearNow - year + 1"
                  >
                    {{ yearNow - year + 1 }}
                  </SelectItem>
                  <SelectItem
                    v-if="
                      months.indexOf(work.end_month) >=
                      months.indexOf(work.start_month)
                    "
                    v-for="year in yearNow - ((work.start_year ?? 1999) - 1)"
                    :key="yearNow - year + 1"
                    :value="yearNow - year + 1"
                  >
                    {{ yearNow - year + 1 }}
                  </SelectItem>
                </SelectGroup>
              </SelectContent>
            </Select>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="validationErrors[`works.${index}.end_year`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `works.${index}.end_year`
                ]"
                :key="idx"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label :for="`letter_of_employment_${index}`"
          >Letter of Employment</Label
        >
        <Input
          v-if="!forSummary"
          :id="`letter_of_employment_${index}`"
          type="file"
          accept=".pdf"
          @change="handleFileChange($event, index)"
        />
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`works.${index}.docFile`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`works.${index}.docFile`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
        <a
          v-if="work.docUrl"
          :href="work.docUrl"
          class="text-[#0000EE] underline hover:no-underline hover:opacity-75"
        >
          Letter of Employment
        </a>
      </div>
      <div class="mx-auto">
        <Button
          v-if="forEdit && !work.newData"
          type="submit"
          class="flex justify-between px-[20px] py-[15px] gap-[10px] bg-[#4C41E2] text-white items-center hover:cursor-pointer hover:bg-[#4C41E2] hover:opacity-85 w-fit mx-auto"
          @click="updateWorkExperinece.mutate({ payload: work, index: index })"
          :disabled="isLoading"
        >
          <Spinner
            v-if="
              updateWorkExperinece.isPending.value && pendingIndex === index
            "
          />
          <p>Save Changes</p>
        </Button>
        <Button
          v-if="forEdit && work.newData"
          type="submit"
          class="flex justify-between px-[20px] py-[15px] gap-[10px] bg-[#2CAA2C] text-white items-center hover:cursor-pointer hover:bg-[#2CAA2C] hover:opacity-85"
          @click="addWorkExperience.mutate({ payload: work, index: index })"
          :disabled="isLoading"
        >
          <Spinner
            v-if="addWorkExperience.isPending.value && pendingIndex === index"
          />
          <p>Add Work Experience</p>
        </Button>
      </div>
    </div>

    <div>
      <Button
        class="flex justify-between p-[10px] bg-[#f3f3f5] text-black items-center hover:cursor-pointer hover:text-white"
        @click="handleAddForm"
        :disabled="
          isLoading ||
          (addWorkExperienceForm && addWorkExperienceForm.length === 5)
        "
      >
        <Plus class="w-[20px] h-[20px]" />
        <p class="font-bold">Add</p>
      </Button>
    </div>
  </div>
</template>
