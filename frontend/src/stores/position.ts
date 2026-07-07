import axiosClient from "@/axios";
import { AxiosError } from "axios";
import { defineStore } from "pinia";

export interface AddPositionRequest {
  company: string;
  branch_id: string;
  department_id: string;
  sub_department_id?: string;
  name: string;
}

export interface EditPositionRequest {
  company: string;
  branch: string;
  main_department: string;
  sub_department: string;
  name: string;
}

export interface ValidationErrors {
  [key: string]: string[];
}

export interface Position {
  id: string;
  name: string;
}

export const usePositionStore = defineStore("position", {
  state: () => ({
    loading: false as boolean,
    error: null as string | null,
    page: 1 as number,
    validationErrors: {} as ValidationErrors,
    successCreate: false as boolean,
    successUpdate: false as boolean,
    successDelete: false as boolean,
    positions: null as Position[] | null,
  }),
  // persist: true,

  actions: {
    nextPage() {
      this.page = this.page + 1;
    },
    prevPage() {
      this.page = this.page - 1;
    },

    async addPosition(form: AddPositionRequest, department_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successCreate = false;

        const res = await axiosClient.post(
          `api/positions/departments/${department_id}/positions`,
          form,
        );
        if (res.data.success) {
          this.successCreate = true;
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

    async getPositionsByDepartmentId(department_id: string) {
      try {
        this.loading = true;
        this.error = null;
        const res = await axiosClient.get(
          `/api/departments/${department_id}/positions`,
        );

        this.positions = res.data.data;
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

    async editPosition(form: EditPositionRequest, position_id: string) {
      try {
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        this.successUpdate = false;
        const res = await axiosClient.put(
          `/api/positions/${position_id}`,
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
