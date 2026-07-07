<script setup lang="ts">
import { onBeforeMount, ref } from "vue";
import GuestLayout from "@/components/layouts/GuestLayout.vue";
import { Label } from "@/components/ui/label";
import { useRouter } from "vue-router";
import { Alert, AlertDescription, AlertTitle } from "@/components/ui/alert";
import { AlertCircle, Rocket } from "lucide-vue-next";
import Button from "@/components/ui/button/Button.vue";
import Spinner from "@/components/ui/spinner/Spinner.vue";
import { Separator } from "@/components/ui/separator";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";

import { useAuthstore } from "@/stores/auth";
import {
  useUserCompanyAccessStore,
  type selectedCompany,
} from "@/stores/userCompanyAccess";

const userCompanyAccess = useUserCompanyAccessStore();
const router = useRouter();

const form = ref({
  email: "",
  password: "",
});

const companySelected = ref({
  name: "",
  role: "",
});

const auth = useAuthstore();

onBeforeMount(() => {
  if (auth.isLogged && userCompanyAccess.selected) {
    router.replace({
      name: "Home",
    });
  }
});

const submit = async () => {
  await auth.login(form.value);
};

function handleCompanySelect() {
  const company = userCompanyAccess.companyAccesses?.can_access_company.find(
    (company) => {
      return company.company.name === companySelected.value.name;
    }
  );

  if (company) {
    const companySelectedData: selectedCompany = {
      company: company.company,
      roles: company.roles,
      selectedRole: companySelected.value.role,
    };
    userCompanyAccess.selected = companySelectedData;
    router.replace({
      name: "Home",
    });
  }
}
</script>

<template>
  <GuestLayout class="w-fit m-auto gap-[50px]">
    <div
      class="flex gap-[20px] px-[20px] py-[20px] justify-center w-fit h-full"
    >
      <div class="flex flex-col space-y-[30px] w-[360px]">
        <h2
          class="text-center text-2xl/9 font-bold tracking-tight text-gray-900"
        >
          Sign in to your account
        </h2>
        <div class="sm:mx-auto sm:w-full sm:max-w-sm space-y-2">
          <Alert v-if="!auth.error && auth.notification">
            <Rocket class="h-4 w-4" />
            <AlertTitle>Notification!</AlertTitle>
            <AlertDescription> {{ auth.notification }} </AlertDescription>
          </Alert>
          <Alert v-if="auth.error" variant="destructive">
            <AlertCircle class="w-4 h-4" />
            <AlertTitle>Error</AlertTitle>
            <AlertDescription>
              {{ auth.error }}
            </AlertDescription>
          </Alert>
          <form class="space-y-6" @submit.prevent="submit">
            <div>
              <Label
                for="email"
                class="block text-sm/6 font-medium text-gray-900"
                >Email address</Label
              >
              <div class="mt-2">
                <input
                  type="email"
                  name="email"
                  id="email"
                  autocomplete="email"
                  required
                  v-model="form.email"
                  class="block w-full rounded-md bg-white px-[8px] py-[8px] text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                />
              </div>
            </div>

            <div>
              <div class="flex items-center justify-between">
                <label
                  for="password"
                  class="block text-sm/6 font-medium text-gray-900"
                  >Password</label
                >
                <div class="text-sm">
                  <RouterLink
                    :to="{ name: 'ForgotPassword' }"
                    class="font-semibold text-indigo-600 hover:text-indigo-500"
                  >
                    Forgot password?
                  </RouterLink>
                </div>
              </div>
              <div class="mt-2">
                <input
                  type="password"
                  name="password"
                  id="password"
                  autocomplete="current-password"
                  required
                  v-model="form.password"
                  class="block w-full rounded-md bg-white px-[8px] py-[8px] text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                />
              </div>
            </div>

            <div>
              <Button
                type="submit"
                :disabled="auth.loading || auth.isLogged"
                class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 hover:cursor-pointer"
              >
                <Spinner v-if="auth.loading" />
                Sign in
              </Button>
            </div>
          </form>

          <p class="mt-10 text-center text-sm/6 text-gray-500">
            Don't have an account?
            {{ " " }}
            <RouterLink
              :to="{ name: 'Register' }"
              class="font-semibold text-indigo-600 hover:text-indigo-500"
              >Sign up Here</RouterLink
            >
          </p>
        </div>
      </div>
      <Separator
        orientation="vertical"
        v-if="auth.isLogged"
        class="mx-4 border-[1px]"
      />
      <div v-if="auth.isLogged" class="flex-col flex-1 space-y-[30px]">
        <h2
          class="text-center text-2xl/9 font-bold tracking-tight text-gray-900"
        >
          Select Company
        </h2>

        <div>
          <Label for="company" class="block text-sm/6 font-medium text-gray-900"
            >Company</Label
          >
          <Select id="company" v-model="companySelected.name">
            <SelectTrigger>
              <SelectValue placeholder="Choose company" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem
                v-for="company in userCompanyAccess.companyAccesses
                  ?.can_access_company"
                :key="company.company.id"
                :value="company.company.name"
              >
                {{ company.company.name }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>
        <div v-if="companySelected.name">
          <Label for="role" class="block text-sm/6 font-medium text-gray-900"
            >Role</Label
          >
          <Select v-model="companySelected.role" id="role">
            <SelectTrigger>
              <SelectValue placeholder="Choose role" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem
                v-for="role in userCompanyAccess.companyAccesses?.can_access_company.find(
                  (company) => company.company.name === companySelected.name
                )?.roles"
                :key="role.id"
                :value="role.name"
              >
                {{ role.name }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div>
          <Button
            @click="handleCompanySelect"
            :disabled="
              companySelected.name === '' || companySelected.role === ''
            "
            class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 hover:cursor-pointer"
          >
            Submit
          </Button>
        </div>
      </div>
    </div>
  </GuestLayout>
</template>

<style scoped></style>
