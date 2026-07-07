import { defineStore } from "pinia";
import axiosClient from "@/axios";
import type { PersonalInformation } from "./personalInformation";

export interface UserProfile {
  id: string;
  name: string;
  email: string;
  personal_information: PersonalInformation;
}

export interface UserForm {
  id?: string;
  name: string;
  email: string;
  password: string;
}

export const useUserStore = defineStore("user", {
  state: () => ({
    profile: null as UserProfile | null,
    loading: false,
    error: "" as string | null,
    updateUserForm: null as UserProfile | null,
    AddUserForm: {
      name: "",
      email: "",
      password: "",
    } as UserForm,
  }),
  // persist: true,
  // persist: {
  //   storage: localStorage,
  //   pick: ["profile"],
  // },

  actions: {
    async getProfile() {
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get("/api/users/user");
        if (!res.data.success) throw new Error("Failed get user data");

        const data: UserProfile = await res.data.data;
        this.profile = data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async getUserById(userId: string) {
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(`/api/users/${userId}`);
        if (!res.data.success) throw new Error("Failed get user data");

        const data: UserProfile = res.data.data;

        this.AddUserForm = {
          id: data.id,
          name: data.name,
          email: data.email,
          password: "",
        };

        return res.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
  },
});
