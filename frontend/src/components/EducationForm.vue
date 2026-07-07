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
import { Plus, Trash2 } from "lucide-vue-next";
import { storeToRefs } from "pinia";
import { useEducationStore, type Education } from "@/stores/education";
import { useEmployeeStore } from "@/stores/employee";
import { useRoute } from "vue-router";
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import Spinner from "./ui/spinner/Spinner.vue";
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
import { AxiosError } from "axios";
import { toast } from "vue-sonner";

const degreeList: string[] = [
  "senior_high_school",
  "vocational_high_school",
  "bachelor’s_degree",
  "master’s_degree",
  "doctoral_degree",
];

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
    if (addEducationForm.value && addEducationForm.value[index]) {
      addEducationForm.value[index].docFile = file;
      addEducationForm.value[index].docUrl = URL.createObjectURL(file);
    }
  }
};

const education = useEducationStore();

const { addEducationForm } = storeToRefs(education);

const handleAddForm = () => {
  if (addEducationForm.value == null) {
    addEducationForm.value = [
      {
        newData: true,
        school: "",
        degree: "",
        field_of_study: "",
        start_month: "",
        start_year: undefined,
        end_month: "",
        end_year: undefined,
        grade: 0,
        education_certificate_public_id: "",
        docFile: null,
        docUrl: "",
      },
    ];
  } else {
    addEducationForm.value.push({
      newData: true,
      school: "",
      degree: "",
      field_of_study: "",
      start_month: "",
      start_year: undefined,
      end_month: "",
      end_year: undefined,
      grade: 0,
      education_certificate_public_id: "",
      docFile: null,
      docUrl: "",
    });
  }
};

const handleDeleteForm = (index: number) => {
  if (addEducationForm.value) {
    addEducationForm.value.splice(index, 1);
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

const getEducationData = async ({ queryKey }: QueryFunctionContext) => {
  const [, _selectedStep] = queryKey as ["educationData", string];
  if (userId && typeof userId === "string") {
    const res = await education.getUserEducation(userId);
    return res;
  }
};

const getEducationDataQuery = useQuery({
  queryKey: ["educationData", selectedStep],
  queryFn: getEducationData,
  placeholderData: keepPreviousData,
  refetchOnWindowFocus: false,
});

const queryClient = useQueryClient();

const pendingIndex = ref<null | number>(null);

const updateEducation = useMutation({
  mutationFn: async ({
    payload,
    index,
  }: {
    payload: Education;
    index: number;
  }) => {
    try {
      pendingIndex.value = index;
      employee.validationErrors = {};
      const educationId = payload.id;
      const formData = new FormData();
      Object.entries(payload).forEach(([key, value]) => {
        formData.append(key, value);
      });
      const res = await axiosClient.put(
        `/api/educations/${educationId}`,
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
          const prefix = `educations.${index}.`;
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
      queryKey: ["educationData"],
    });

    toast.success("Education data has been updated");
  },

  onError: (_error) => {
    toast.error("Failed to update education data");
  },
});

const addEducation = useMutation({
  mutationFn: async ({
    payload,
    index,
  }: {
    payload: Education;
    index: number;
  }) => {
    try {
      employee.validationErrors = {};
      pendingIndex.value = index;
      const formData = new FormData();
      Object.entries(payload).forEach(([key, value]) => {
        formData.append(key, value);
      });
      if (typeof userId === "string") {
        const res = await axiosClient.post(
          `/api/educations/users/${userId}`,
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
          const prefix = `educations.${index}.`;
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
      queryKey: ["educationData"],
    });
    toast.success("Education data has been recorded");
  },

  onError: (_error) => {
    toast.error("Failed to store education data");
  },
});

const deleteEducation = useMutation({
  mutationFn: async (educationId: string) => {
    return await axiosClient.delete(`/api/educations/${educationId}`);
  },

  onSuccess: () => {
    queryClient.invalidateQueries({
      queryKey: ["educationData"],
    });
    toast.success("User education data has been deleted");
  },

  onError: (_error) => {
    toast.error("failed to delete user education data");
  },
});

const isLoading = computed(() => {
  return (
    getEducationDataQuery.isFetching.value ||
    updateEducation.isPending.value ||
    addEducation.isPending.value ||
    deleteEducation.isPending.value
  );
});
</script>

<template>
  <div class="flex w-full max-w-[1000px] flex-col gap-[10px] p-[20px]">
    <p class="font-bold">Education</p>
    <div class="p-[10px] flex w-full bg-[#0077CC]/70 rounded-[8px] text-white">
      <p>Add education in order from the latest. Maximum of 5 items.</p>
    </div>
    <div
      v-for="(edu, index) in addEducationForm"
      class="flex flex-col gap-[20px]"
    >
      <div class="flex justify-between p-[10px]">
        <p class="font-bold">{{ `#${index + 1}` }}</p>
        <button
          v-if="index != 0 && !forSummary && !forEdit"
          @click="handleDeleteForm(index)"
          class="w-[20px] h-[20px] text-[#F60C0C] hover:cursor-pointer"
          :disabled="isLoading"
        >
          <Trash2 />
        </button>
        <AlertDialog v-if="index != 0 && !forSummary && forEdit && edu.id">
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
                <p>This action will remove this education data.</p>
              </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
              <AlertDialogCancel>Cancel</AlertDialogCancel>
              <AlertDialogAction @click="deleteEducation.mutate(edu.id)"
                >Continue</AlertDialogAction
              >
            </AlertDialogFooter>
          </AlertDialogContent>
        </AlertDialog>
      </div>
      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="school">School</Label>
        <Input
          :disabled="forSummary"
          id="school"
          required
          class="p-[10px]"
          v-model="edu.school"
          type="text"
          placeholder="School"
        />
        <div
          class="text-sm text-red-600"
          v-if="validationErrors[`educations.${index}.school`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`educations.${index}.school`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
      </div>

      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="degree">Degree</Label>
        <Select v-model="edu.degree">
          <SelectTrigger class="w-full">
            <SelectValue placeholder="Select degree" />
          </SelectTrigger>
          <SelectContent>
            <SelectGroup>
              <SelectLabel>Degree</SelectLabel>
              <SelectItem v-for="degree in degreeList" :value="degree">
                {{
                  degree
                    .replace(/_/g, " ")
                    .split(" ")
                    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
                    .join(" ")
                }}
              </SelectItem>
            </SelectGroup>
          </SelectContent>
        </Select>
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`educations.${index}.degree`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`educations.${index}.degree`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
      </div>

      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="field_of_study">Field of Study</Label>
        <Input
          :disabled="forSummary"
          id="field_of_study"
          required
          class="p-[10px]"
          v-model="edu.field_of_study"
          type="text"
          placeholder="Field of Study"
        />
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`educations.${index}.field_of_study`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[
              `educations.${index}.field_of_study`
            ]"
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
            <Select v-model="edu.start_month">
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
              v-if="validationErrors[`educations.${index}.start_month`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `educations.${index}.start_month`
                ]"
                :key="idx"
              >
                {{ msg }}
              </div>
            </div>
          </div>
          <div class="flex min-w-0 flex-col">
            <Select v-model="edu.start_year">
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
              v-if="validationErrors[`educations.${index}.start_year`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `educations.${index}.start_year`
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
            <Select v-model="edu.end_month">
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
              v-if="validationErrors[`educations.${index}.end_month`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `educations.${index}.end_month`
                ]"
                :key="idx"
              >
                {{ msg }}
              </div>
            </div>
          </div>

          <div class="flex min-w-0 flex-col">
            <Select v-model="edu.end_year">
              <SelectTrigger class="w-full" :disabled="forSummary">
                <SelectValue placeholder="Select year" />
              </SelectTrigger>
              <SelectContent>
                <SelectGroup>
                  <SelectLabel>Year</SelectLabel>

                  <SelectItem
                    v-if="
                      months.indexOf(edu.end_month) <
                      months.indexOf(edu.start_month)
                    "
                    v-for="year in yearNow - (edu.start_year ?? 1999)"
                    :key="yearNow - year + 1"
                    :value="yearNow - year + 1"
                  >
                    {{ yearNow - year + 1 }}
                  </SelectItem>
                  <SelectItem
                    v-if="
                      months.indexOf(edu.end_month) >=
                      months.indexOf(edu.start_month)
                    "
                    v-for="year in yearNow - ((edu.start_year ?? 1999) - 1)"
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
              v-if="validationErrors[`educations.${index}.end_year`]"
            >
              <div
                v-for="(msg, idx) in validationErrors[
                  `educations.${index}.end_year`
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
        <Label for="grade">Grade</Label>
        <Input
          :disabled="forSummary"
          id="grade"
          required
          class="p-[10px]"
          v-model="edu.grade"
          type="number"
          placeholder="Grade"
        />
        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`educations.${index}.grade`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[`educations.${index}.grade`]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
      </div>

      <div class="flex flex-col p-[10px] gap-[10px]">
        <Label for="education_certificate">Education Certificate</Label>
        <Input
          v-if="!forSummary"
          id="education_certificate"
          type="file"
          accept=".pdf"
          @change="handleFileChange($event, index)"
        />

        <div
          class="text-sm text-red-600 mt-2"
          v-if="validationErrors[`educations.${index}.docFile`]"
        >
          <div
            v-for="(msg, idx) in validationErrors[
              `educations.${index}.docFile`
            ]"
            :key="idx"
          >
            {{ msg }}
          </div>
        </div>
        <a
          v-if="edu.docUrl"
          :href="edu.docUrl"
          class="text-[#0000EE] underline hover:no-underline hover:opacity-75"
        >
          Education Ceritifate
        </a>
      </div>
      <div class="mx-auto">
        <Button
          v-if="forEdit && !edu.newData"
          type="submit"
          class="flex justify-between px-[20px] py-[15px] gap-[10px] bg-[#4C41E2] text-white items-center hover:cursor-pointer hover:bg-[#4C41E2] hover:opacity-85 w-fit mx-auto"
          @click="updateEducation.mutate({ payload: edu, index: index })"
          :disabled="isLoading"
        >
          <Spinner v-if="updateEducation.isPending.value" />
          <p>Save Changes</p>
        </Button>
        <Button
          v-if="forEdit && edu.newData"
          type="submit"
          class="flex justify-between px-[20px] py-[15px] gap-[10px] bg-[#2CAA2C] text-white items-center hover:cursor-pointer hover:bg-[#2CAA2C] hover:opacity-85"
          @click="addEducation.mutate({ payload: edu, index: index })"
          :disabled="addEducation.isPending.value"
        >
          <Spinner v-if="isLoading" />
          <p>Add Education</p>
        </Button>
      </div>
    </div>

    <div>
      <Button
        class="flex justify-between p-[10px] bg-[#f3f3f5] text-black items-center hover:cursor-pointer hover:text-white"
        @click="handleAddForm"
        :disabled="
          isLoading || (addEducationForm && addEducationForm.length === 5)
        "
      >
        <Plus class="w-[20px] h-[20px]" />
        <p class="font-bold">Add</p>
      </Button>
    </div>
  </div>
</template>
