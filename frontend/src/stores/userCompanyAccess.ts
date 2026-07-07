import { defineStore } from "pinia";
import axiosClient from "@/axios";

export interface Company {
  id: string;
  name: string;
  address: string;
  phone: string;
  is_active: boolean;
}

export interface Role {
  id: string;
  name: string;
}

export interface CompanyAccess {
  company: Company;
  roles: Role[];
}

export interface UserCompanyAccesses {
  id: string;
  name: string;
  email: string;
  can_access_company: CompanyAccess[];
}

export interface selectedCompany {
  company: Company;
  roles: Role[];
  selectedRole: string;
}

export const useUserCompanyAccessStore = defineStore("userCompanyAccess", {
  state: () => ({
    companyAccesses: null as UserCompanyAccesses | null,
    loading: false,
    error: "" as string | null,
    selected: null as selectedCompany | null,
  }),
  // persist: true,
  persist: {
    storage: localStorage,
    pick: ["selected"],
  },

  actions: {
    async getCompanyAccess(userId: string | undefined | null) {
      this.loading = true;
      this.error = null;
      try {
        if (!userId) {
          throw new Error("User ID is null");
        }

        const res = await axiosClient.get(
          `/api/user-access/${userId}/companies`
        );
        if (!res.data.success)
          throw new Error("Failed get user company access");

        const data: UserCompanyAccesses = res.data.data;
        this.companyAccesses = data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
  },
});
