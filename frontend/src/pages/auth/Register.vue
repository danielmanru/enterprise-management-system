<script setup lang="ts">
// import { useForm } from "@inertiajs/vue3";
import GuestLayout from "@/components/layouts/GuestLayout.vue";
import axiosClient from "@/axios";
import Button from "@/components/ui/button/Button.vue";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { AxiosError } from "axios";
import { ref } from "vue";

const defaultForm = {
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
};

const defaultFormInfo = {
  errors: {},
  processing: false,
};

interface ValidationErrors {
  [key: string]: string[];
}

interface FormInfo {
  errors: ValidationErrors;
  processing: boolean;
}

const user = ref();

const formInfo = ref<FormInfo>({ ...defaultFormInfo });
const form = ref({ ...defaultForm });

function resetForm() {
  form.value = defaultForm;
  formInfo.value = defaultFormInfo;
}

const submit = async () => {
  try {
    formInfo.value.processing = true;
    await axiosClient.get("/sanctum/csrf-cookie");
    await axiosClient.post("/api/register", form.value);
    const response = await axiosClient.get("/api/getUser");
    user.value = response.data;
    resetForm();
  } catch (error: unknown) {
    if (
      error instanceof AxiosError &&
      error.response &&
      error.response.status === 422
    ) {
      formInfo.value.errors = error.response.data.errors;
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
    <pre>{{ user }}</pre>
    <h2
      class="mt-8 text-center text-2xl/9 font-bold tracking-tight text-gray-900"
    >
      Create your account
    </h2>
    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <form class="space-y-6" @submit.prevent="submit">
        <div>
          <label
            for="fullName"
            class="block text-sm/6 font-medium text-gray-900"
            >Full Name</label
          >
          <div class="mt-2">
            <input
              type="text"
              name="fullName"
              id="fullName"
              required
              v-model="form.name"
              class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
            />
          </div>
          <div class="text-sm text-red-600 mt-2" v-if="formInfo.errors.name">
            <div v-for="(msg, index) in formInfo.errors.name" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div>
          <label for="email" class="block text-sm/6 font-medium text-gray-900"
            >Email address</label
          >
          <div class="mt-2">
            <input
              type="email"
              name="email"
              id="email"
              autocomplete="email"
              required
              v-model="form.email"
              class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
            />
          </div>
          <div class="text-sm text-red-600 mt-2" v-if="formInfo.errors.email">
            <div v-for="(msg, index) in formInfo.errors.email" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div>
          <label
            for="password"
            class="block text-sm/6 font-medium text-gray-900"
            >Password</label
          >
          <div class="mt-2">
            <input
              type="password"
              name="password"
              id="password"
              required
              v-model="form.password"
              class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
            />
          </div>
          <div
            class="text-sm text-red-600 mt-2"
            v-if="formInfo.errors.password"
          >
            <div v-for="(msg, index) in formInfo.errors.password" :key="index">
              {{ msg }}
            </div>
          </div>
        </div>
        <div>
          <label
            for="password_confirmation"
            class="block text-sm/6 font-medium text-gray-900"
            >Password Confirmation</label
          >
          <div class="mt-2">
            <input
              type="password"
              name="password_confirmation"
              id="password_confirmation"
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

        <div>
          <Button
            type="submit"
            :disabled="formInfo.processing"
            class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
          >
            <Spinner v-if="formInfo.processing" />
            Sign Up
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
