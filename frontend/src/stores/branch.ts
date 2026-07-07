import axiosClient from "@/axios";
import { AxiosError } from "axios";
import { defineStore } from "pinia";
import { useAuthstore } from "./auth";

export interface AddBranchRequest {
  company: string;
  name: string;
  address: string;
  phone: string;
}

export interface EditBranchRequest {
  company: string;
  name: string;
  address: string;
  phone: string;
  is_active: boolean;
}

export interface ValidationErrors {
  [key: string]: string[];
}

interface Department {
  id: string;
  name: string;
  code?: string;
  is_active?: boolean;
  positions_count?: number;
  employees_count?: number;
  main_department: Department | null;
}

interface Branch {
  id: string;
  name: string;
}

export const useBranchStore = defineStore("branch", {
  state: () => ({
    loading: false as boolean,
    error: null as string | null,
    page: 1 as number,
    search: "" as string,
    validationErrors: {} as ValidationErrors,
    successCreate: false as boolean,
    successUpdate: false as boolean,
    successDelete: false as boolean,
    positionsCount: null as number | null,
    employeesCount: null as number | null,
    departments: null as Department[] | null,
    branches: null as Branch[] | null,
  }),
  // persist: true,

  actions: {
    nextPage() {
      this.page = this.page + 1;
    },
    prevPage() {
      this.page = this.page - 1;
    },

    async addBranch(form: AddBranchRequest, company_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successCreate = false;

        const res = await axiosClient.post(`/api/branches/${company_id}`, form);
        if (res.data.success) {
          this.successCreate = true;
        }
      } catch (error: unknown) {
        if (error instanceof AxiosError && error.response?.data) {
          if (error.response.status === 422) {
            this.validationErrors = error.response.data.errors;
          } else {
            this.error = error.response.data.message;
          }
        } else if (error instanceof Error) {
          this.error = error.message;
        }
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async editBranch(form: EditBranchRequest, branch_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successUpdate = false;
        const res = await axiosClient.put(`/api/branches/${branch_id}`, form);
        if (res.data.success) {
          this.successUpdate = true;
          return res.data;
        }
      } catch (error: unknown) {
        if (error instanceof AxiosError && error.response?.data) {
          if (error.response.status === 422) {
            this.validationErrors = error.response.data.errors;
          } else {
            this.error = error.response.data.message;
          }
        } else if (error instanceof Error) {
          this.error = error.message;
        }
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async countBranchPositions(branchId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/branches/${branchId}/positions/count`,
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

    async countBranchEmployees(branchId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/branches/${branchId}/employees/count`,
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

    async getBranchByCompanyId(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/branches?paginate=false`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get branch data");

        this.branches = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async getBranchDepartments(branchId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/branches/${branchId}/departments?paginate=false`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success)
          throw new Error("Failed get branch departments data");

        this.departments = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
  },
});
