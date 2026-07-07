import axiosClient from "@/axios";
import { AxiosError } from "axios";
import { defineStore } from "pinia";
import { useAuthstore } from "./auth";

export interface AddDepartmentRequest {
  company: string;
  branch: string;
  main_department_id: string;
  name: string;
  code: string;
}

export interface EditDepartmentRequest {
  company: string;
  branch: string;
  main_department: string;
  name: string;
  code: string;
  is_active: boolean;
}

export interface ValidationErrors {
  [key: string]: string[];
}

export interface Department {
  id: string;
  name: string;
  code?: string;
  is_active?: boolean;
  main_department: Department | null;
}

interface Position {
  id: string;
  name: string;
  employees_count: number;
}

export const useDepartmentStore = defineStore("departments", {
  state: () => ({
    loading: false as boolean,
    error: null as string | null,
    page: 1 as number,
    search: "" as string,
    validationErrors: {} as ValidationErrors,
    successCreate: false as boolean,
    successUpdate: false as boolean,
    successDelete: false as boolean,
    employeesCount: null as Position[] | null,
    departments: null as Department[] | null,
    sub_departments: null as Department[] | null,
  }),
  // persist: true,

  actions: {
    nextPage() {
      this.page = this.page + 1;
    },
    prevPage() {
      this.page = this.page - 1;
    },

    async addCompanyDepartment(form: AddDepartmentRequest, company_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successCreate = false;

        const res = await axiosClient.post(
          `api/departments/company/${company_id}`,
          form,
        );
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

    async countDepartmentEmployees(departmentId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/departments/${departmentId}/employees/count`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success)
          throw new Error("Failed get employees count data");

        this.employeesCount = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async addBranchDepartment(form: AddDepartmentRequest, branch_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successCreate = false;

        const res = await axiosClient.post(
          `api/departments/branch/${branch_id}`,
          form,
        );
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

    async getDepartmentByCompanyId(companyId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/companies/${companyId}/departments?paginate=false`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get departments data");

        this.departments = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async getDepartmentByBranchId(branchId: string) {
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
        if (!res.data.success) throw new Error("Failed get departments data");

        this.departments = res.data.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    async editDepartment(form: EditDepartmentRequest, department_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successUpdate = false;
        const res = await axiosClient.put(
          `/api/departments/${department_id}`,
          form,
        );
        if (res.data.success) {
          this.successUpdate = true;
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
  },
});
