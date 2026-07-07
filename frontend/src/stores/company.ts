import { defineStore } from "pinia";
import axiosClient from "@/axios";

import { useAuthstore } from "./auth";

export interface Company {
  id: string;
  name: string;
  address: string;
  phone: string;
  is_active: boolean;
}

export const useCompanyStore = defineStore("company", {
  state: () => ({
    company: null as Company | null,
    loading: false,
    error: "" as string | null,
    branchesCount: null as number | null,
    departmentsCount: null as number | null,
    positionsCount: null as number | null,
    employeesCount: null as number | null,
  }),
  // persist: true,

  actions: {
    async getCompanyById(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(`/api/companies/${companyId}`);
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        const data: Company = await res.data.data;
        this.company = data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async countCompanyBranches(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/branches/count`
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        this.branchesCount = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async countCompanyDepartments(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/departments/count`
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        this.departmentsCount = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async countCompanyPositions(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/positions/count`
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        this.positionsCount = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async countCompanyEmployees(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/employees/count`
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        this.employeesCount = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    clearEmployee() {
      this.company = null;
    },
  },
});
