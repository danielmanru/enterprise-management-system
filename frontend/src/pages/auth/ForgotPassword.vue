<script setup lang="ts">
import axiosClient from "@/axios";
import GuestLayout from "@/components/layouts/GuestLayout.vue";
import Alert from "@/components/ui/alert/Alert.vue";
import AlertDescription from "@/components/ui/alert/AlertDescription.vue";
import AlertTitle from "@/components/ui/alert/AlertTitle.vue";
import Button from "@/components/ui/button/Button.vue";
import Label from "@/components/ui/label/Label.vue";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import router from "@/router";
// import router from "@/router";
import { AxiosError } from "axios";
import { AlertCircle } from "lucide-vue-next";
import { ref } from "vue";

const form = ref({
  email: "",
  password: "",
  password_confirmation: "",
});

const alertMessage = ref("");

interface ValidationErrors {
  [key: string]: string[];
}

interface FormInfo {
  errors: ValidationErrors;
  processing: boolean;
}

const formInfo = ref<FormInfo>({
  errors: {},
  processing: false,
});

const isChecked = ref(false);

const checkEmail = async () => {
  try {
    const response = await axiosClient.get(
      `/api/checkEmail/${form.value.email}`
    );
    isChecked.value = response.data.success;
  } catch (error: unknown) {
    if (error instanceof AxiosError && error.response?.data) {
      alertMessage.value = error.response.data.message;
      console.log(error);
    } else if (error instanceof Error) {
      console.error("Unexpected error: ", error.message);
    } else {
      console.error(error);
    }
  }
};

const submit = async () => {
  try {
    formInfo.value.processing = true;
    const response = await axiosClient.post("/api/resetPassword", form.value);
    if (response.data.success) {
      router.push({
        name: "Login",
        state: { message: "Password reseted successfully, please login again" },
      });
    }
  } catch (error: unknown) {
    if (
      error instanceof AxiosError &&
      error.response &&
      error.response.status === 422
    ) {
      formInfo.value.errors = error.response.data.errors;
      console.log(formInfo.value.errors);
    } else if (error instanceof Error) {
      console.error("Unexpected error: ", error.message);
    } else {
      console.error(error);
    }
  } finally {
    formInfo.value.processing = false;
  }
};
</script>

<template>
  <GuestLayout>
    <h2
      class="mt-8 text-center text-2xl/9 font-bold tracking-tight text-gray-900"
    >
      Reset Your Password
    </h2>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <Alert v-if="alertMessage" variant="destructive">
        <AlertCircle class="w-4 h-4" />
        <AlertTitle>Error</AlertTitle>
        <AlertDescription>
          {{ alertMessage }}
        </AlertDescription>
      </Alert>
      <form @submit.prevent="submit" class="space-y-1">
        <div class="p-2">
          <Label for="email" class="block text-sm/6 font-medium text-gray-900"
            >Enter your email address</Label
          >
          <div class="mt-2">
            <input
              type="email"
              name="email"
              id="email"
              autocomplete="email"
              required
              v-model="form.email"
              :disabled="isChecked"
              class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
            />
          </div>
          <p
            @click="!isChecked && checkEmail()"
            role="button"
            class="text-right mt-2 text-sm cursor-pointer"
            :class="
              isChecked
                ? 'text-gray-400 cursor-not-allowed pointer-events-none'
                : 'text-blue-600 hover:underline'
            "
          >
            Check your email
          </p>
        </div>

        <div v-if="isChecked" class="p-2">
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <Label
                for="password"
                class="block text-sm/6 font-medium text-gray-900"
                >New Password</Label
              >
            </div>
            <div class="mt-2">
              <input
                type="password"
                name="password"
                id="password"
                autocomplete="current-password"
                required
                v-model="form.password"
                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
              />
            </div>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="formInfo.errors.password"
            >
              <div
                v-for="(msg, index) in formInfo.errors.password"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>
          <div space-y-2>
            <div class="flex items-center justify-between">
              <Label
                for="password_confirmation"
                class="block text-sm/6 font-medium text-gray-900"
                >Password Confirmation</Label
              >
            </div>
            <div class="mt-2">
              <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                autocomplete="current-password"
                required
                v-model="form.password_confirmation"
                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
              />
            </div>
            <div
              class="text-sm text-red-600 mt-2"
              v-if="formInfo.errors.password_confirmation"
            >
              <div
                v-for="(msg, index) in formInfo.errors.password_confirmation"
                :key="index"
              >
                {{ msg }}
              </div>
            </div>
          </div>
        </div>

        <div v-if="isChecked" class="p-3">
          <Button
            type="submit"
            :disabled="formInfo.processing"
            class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
          >
            <Spinner v-if="formInfo.processing" />
            Reset Your Password
          </Button>
        </div>
      </form>
      <p class="mt-10 text-center text-sm/6 text-gray-500">
        Already have an account?
        {{ " " }}
        <RouterLink
          :to="{ name: 'Login' }"
          class="font-semibold text-indigo-600 hover:text-indigo-500"
          >Login Here</RouterLink
        >
      </p>
    </div>
  </GuestLayout>
</template>

<style scoped></style>
