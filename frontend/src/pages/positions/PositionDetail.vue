<script setup lang="ts">
import axiosClient from "@/axios";
import AlertDialog from "@/components/ui/alert-dialog/AlertDialog.vue";
import AlertDialogAction from "@/components/ui/alert-dialog/AlertDialogAction.vue";
import AlertDialogCancel from "@/components/ui/alert-dialog/AlertDialogCancel.vue";
import AlertDialogContent from "@/components/ui/alert-dialog/AlertDialogContent.vue";
import AlertDialogDescription from "@/components/ui/alert-dialog/AlertDialogDescription.vue";
import AlertDialogFooter from "@/components/ui/alert-dialog/AlertDialogFooter.vue";
import AlertDialogHeader from "@/components/ui/alert-dialog/AlertDialogHeader.vue";
import AlertDialogTitle from "@/components/ui/alert-dialog/AlertDialogTitle.vue";
import AlertDialogTrigger from "@/components/ui/alert-dialog/AlertDialogTrigger.vue";
import Button from "@/components/ui/button/Button.vue";
import { useAuthstore } from "@/stores/auth";
import { useBreadcrumbStore } from "@/stores/breadcrumb";
import { usePositionStore } from "@/stores/position";
import { useUserCompanyAccessStore } from "@/stores/userCompanyAccess";
import { Icon } from "@iconify/vue";
import {
  useMutation,
  useQuery,
  useQueryClient,
  type QueryFunctionContext,
} from "@tanstack/vue-query";
import { storeToRefs } from "pinia";
import { ref, watchEffect } from "vue";
import { useRoute, useRouter } from "vue-router";
import { toast } from "vue-sonner";

const route = useRoute();
const positionId = route.params.positionId;
const auth = useAuthstore();
const { selectedSidebarMenu } = storeToRefs(auth);
selectedSidebarMenu.value = "Positions";

const breadcrumbLabel = ref<string>("");
const form = ref({
  company: "",
  branch: "",
  main_department: "",
  sub_department: "",
  name: "",
});

const getPosition = async ({ queryKey }: QueryFunctionContext) => {
  const [, positionId] = queryKey as ["positions", string];
  const res = await axiosClient.get(`/api/positions/${positionId}`);
  const data = res.data.data;
  form.value.company = data.company_name;
  form.value.branch = data.branch_name;
  form.value.main_department = data.department.main_department
    ? data.department.main_department.name
    : data.department.name;
  form.value.sub_department = data.department.main_department
    ? data.department.name
    : null;
  form.value.name = res.data.data.name;
  breadcrumbLabel.value = res.data.data.name;
  return res.data;
};

defineProps<{
  positionId: string;
}>();

const getPositionQuery = useQuery({
  queryKey: ["positions", positionId],
  queryFn: getPosition,
});

const breadcrumb = useBreadcrumbStore();
const userCompanyAccess = useUserCompanyAccessStore();

watchEffect(() => {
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
      label: breadcrumbLabel.value,
    },
  ]);
});

const router = useRouter();

const deletePosition = async (position_id: string) => {
  await axiosClient.delete(`/api/positions/${position_id}`);
};

const queryClient = useQueryClient();

const position = usePositionStore();

const deletePositionMutation = useMutation({
  mutationFn: deletePosition,
  onSuccess: () => {
    queryClient.invalidateQueries({ queryKey: ["positions"] });
    position.successDelete = true;
    router.replace({
      name: "PositionsList",
    });
  },
  onError: (_err) => {
    toast.error("Failed to delete position data");
  },
});

const handleDelete = (position_id: string) => {
  deletePositionMutation.mutate(position_id);
};
</script>

<template>
  <div class="max-w-[1000px] flex flex-col p-5 gap-[15px] text-[13px]">
    <div class="flex justify-between gap-2.5">
      <p class="font-bold text-[16px]">Position Detail</p>
      <div class="flex gap-[10px] justify-center items-center">
        <RouterLink
          :to="{
            name: 'EditPosition',
            query: {
              positionId,
              position: form.name,
            },
          }"
        >
          <Button
            class="bg-transparent px-0"
            :disabled="
              deletePositionMutation.isPending.value ||
              getPositionQuery.isFetching.value
            "
          >
            <Icon
              icon="lucide:square-pen"
              style="width: 20px; height: 20px; color: #4c41e2"
            />
          </Button>
        </RouterLink>
        <AlertDialog>
          <AlertDialogTrigger
            as-child
            class="bg-transparent p-0 hover:bg-transparent hover:cursor-pointer"
          >
            <Button
              :disabled="
                deletePositionMutation.isPending.value ||
                getPositionQuery.isFetching.value
              "
            >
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
                <p>This action will move this department data to the trash.</p>
                <br />
                <p>You can restore it later.</p>
              </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
              <AlertDialogCancel>Cancel</AlertDialogCancel>
              <AlertDialogAction
                v-if="typeof positionId === 'string'"
                @click="handleDelete(positionId)"
                >Continue</AlertDialogAction
              >
            </AlertDialogFooter>
          </AlertDialogContent>
        </AlertDialog>
      </div>
    </div>
    <div class="flex flex-col gap-[20px]">
      <div class="flex flex-col gap-[6px]">
        <p class="font-medium">Company</p>
        <div class="rounded-[8px] p-[10px] bg-muted">
          <p>{{ form.company }}</p>
        </div>
      </div>
      <div class="flex flex-col gap-[6px]">
        <p class="font-medium">Branch</p>
        <div class="rounded-[8px] p-[10px] bg-muted">
          <p>{{ form.branch || "Null" }}</p>
        </div>
      </div>
      <div class="flex flex-col gap-1.5">
        <p class="font-medium">Department</p>
        <div class="rounded-[8px] p-2.5 bg-muted">
          <p>{{ form.main_department }}</p>
        </div>
      </div>
      <div class="flex flex-col gap-1.5">
        <p class="font-medium">Sub Department</p>
        <div class="rounded-xl p-2.5 bg-muted">
          <p>{{ form.sub_department || "Null" }}</p>
        </div>
      </div>
      <div class="flex flex-col gap-1.5">
        <p class="font-medium">Department Name</p>
        <div class="rounded-xl p-2.5 bg-muted">
          <p>{{ form.name }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
