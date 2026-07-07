import axiosClient from "@/axios";
import { defineStore } from "pinia";
import { useUserStore } from "./user";
import { useUserCompanyAccessStore } from "./userCompanyAccess";
import { AxiosError } from "axios";

interface LoginRequest {
  email: string;
  password: string;
}

export const useAuthstore = defineStore("auth", {
  state: () => ({
    isLogged: false as boolean,
    selectedSidebarMenu: "Company" as string,
    loading: false as boolean,
    error: "" as string | null,
    notification: "" as string,
    sessionExpired: false as boolean,
  }),

  // persist: {
  //   storage: localStorage,
  //   pick: ["selectedSidebarMenu"],
  // },

  actions: {
    async login(request: LoginRequest) {
      const user = useUserStore();
      const userCompanyAccess = useUserCompanyAccessStore();
      try {
        this.loading = true;
        this.error = null;
        await axiosClient.get("/sanctum/csrf-cookie");
        const res = await axiosClient.post("/api/login", request);
        if (!res.data.success) throw new Error("Failed to authenticate user");

        if (res.data.success) {
          await user.getProfile();
          this.isLogged = true;
          await userCompanyAccess.getCompanyAccess(user.profile?.id);
        }
      } catch (error: unknown) {
        if (error instanceof AxiosError && error.response?.data) {
          this.error = error.response.data.message;
        } else if (error instanceof Error) {
          this.error = error.message;
        }
      } finally {
        this.loading = false;
      }
    },

    async checkAuhtentication() {
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get("/api/check-authentication");
        if (res.data.success) {
          this.isLogged = true;
        } else {
          this.isLogged = false;
        }
      } catch (error: unknown) {
        if (error instanceof AxiosError && error.response?.data) {
          this.error = error.response.data.message;
        } else if (error instanceof Error) {
          this.error = error.message;
        }
      } finally {
        this.loading = false;
      }
    },

    async logout() {
      const userCompanyAccess = useUserCompanyAccessStore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.delete("/api/logout");
        if (!res.data.success) throw new Error("Failed to logout");
        this.isLogged = false;
        userCompanyAccess.companyAccesses = null;
        userCompanyAccess.selected = null;
      } catch (error: unknown) {
        if (error instanceof AxiosError && error.response?.data) {
          this.error = error.response.data.message;
        } else if (error instanceof Error) {
          this.error = error.message;
        }
      } finally {
        this.loading = false;
      }
    },
  },
});
