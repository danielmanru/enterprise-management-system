<script setup lang="ts">
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { onMounted, ref } from "vue";
import { useUserStore } from "@/stores/user";
import { useEmployeeStore } from "@/stores/employee";
import { useRouter } from "vue-router";
import { useAuthstore } from "@/stores/auth";

const time = ref("");
const today = ref("");

function updateTime() {
  const now = new Date();
  time.value = now.toLocaleTimeString("id-ID", {
    hour: "2-digit",
    minute: "2-digit",
    hour12: true,
  });
}

function updateDate() {
  const now = new Date();
  today.value = now.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "long",
    year: "numeric",
  });
}

function updateDateTime() {
  updateTime();
  updateDate();
}

const auth = useAuthstore();
const user = useUserStore();
const employee = useEmployeeStore();

onMounted(async () => {
  setInterval(updateDateTime, 1000);
  await employee.getUserEmployee();
});

const router = useRouter();

async function handleLogout() {
  await auth.logout();
  if (!auth.isLogged) {
    router.push({
      name: "Login",
    });
  }
}
</script>

<template>
  <header>
    <nav
      class="h-[--nav-height] bg-white sticky top-0 z-50 outline-2 outline-[#8e8e8e]/20"
    >
      <div
        class="max-w-[1920px] mx-auto px-[20px] py-[10px] flex justify-between items-center"
      >
        <div class="flex-shrink-0">
          <a href="/" class="text-[18px] font-bold text-black">
            EnterpriseOne
          </a>
        </div>
        <div class="flex justify-center items-center space-x-[20px]">
          <!-- <div
            class="hidden space-x-[10px] md:flex md:space-x-10px text-[13px]"
          >
            <div class="flex justify-center items-center">
              <p>View As :</p>
            </div>
            <div>
              <Select
                v-if="userCompanyAccess.selected"
                v-model="userCompanyAccess.selected.selectedRole"
              >
                <SelectTrigger
                  class="px-[5px] py-[5px] text-[13px] border border-[#8e8e8e]/70 focus:ring-2 focus:ring-[#8e8e8e]/70 focus:border-[#8e8e8e]/70 hover:cursor-pointer"
                >
                  <SelectValue placeholder="Select Role" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem
                    v-for="role in userCompanyAccess.selected.roles"
                    :key="role.name"
                    :value="role.name"
                    class="text-[13px]"
                  >
                    {{ role.name }}
                  </SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div> -->
          <div class="hidden md:flex">
            <p class="text-[13px]">{{ time }}, {{ today }}</p>
          </div>
          <!-- <div class="flex justify-center items-center">
            <DropdownMenu>
              <DropdownMenuTrigger class="hover:cursor-pointer"
                ><Bell
              /></DropdownMenuTrigger>
              <DropdownMenuContent>
                <DropdownMenuLabel>My Account</DropdownMenuLabel>
                <DropdownMenuSeparator />
                <DropdownMenuItem>Profile</DropdownMenuItem>
                <DropdownMenuItem>Billing</DropdownMenuItem>
                <DropdownMenuItem>Team</DropdownMenuItem>
                <DropdownMenuItem>Subscription</DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </div> -->
          <div class="flex justify-center items-center">
            <DropdownMenu>
              <DropdownMenuTrigger class="hover:cursor-pointer">
                <div class="flex justify-center items-center space-x-[10px]">
                  <div class="h-[40px] w-[40px]">
                    <img
                      :src="user.profile?.personal_information.imageUrl"
                      class="rounded-[8px] object-contain"
                    />
                  </div>
                  <div class="text-[13px] text-left">
                    <p>
                      {{ user.profile?.name }}<br />
                      {{ employee.employee?.position.name }}
                    </p>
                  </div>
                </div>
              </DropdownMenuTrigger>
              <DropdownMenuContent>
                <DropdownMenuLabel>My Account</DropdownMenuLabel>
                <DropdownMenuSeparator />
                <DropdownMenuItem
                  @click="handleLogout"
                  class="hover:cursor-pointer"
                  >Log out</DropdownMenuItem
                >
              </DropdownMenuContent>
            </DropdownMenu>
          </div>
        </div>
      </div>
    </nav>
  </header>
</template>

<style scoped></style>
