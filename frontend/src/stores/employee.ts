import { defineStore } from "pinia";
import axiosClient from "@/axios";
import { useAuthstore } from "./auth";
// import type { DateValue } from "reka-ui";
import { parseDate, type DateValue } from "@internationalized/date";
import { useUserStore } from "./user";
import { AxiosError } from "axios";

export interface Position {
  id: string;
  name: string;
}

export type EmployeeStatus = "contract" | "permanent" | "intern" | "";

export interface Department {
  id: string;
  name: string;
  code: string;
  is_active: boolean;
  main_department: Department | null;
}

export interface Employee {
  id: string;
  name: string;
  email: string;
  position: Position;
  company_id: string;
  branch_id: string;
  position_id: string;
  employee_status: EmployeeStatus;
  start_date: DateValue | undefined;
  department: Department;
}

export interface AddUser {
  name: string;
  email: string;
  password: string;
}

export interface UpdateUser {
  name: string;
  email: string;
}

export interface EmploymentDetails {
  company: string;
  company_id: string;
  branch_id: string;
  department_id: string;
  main_department_id: string;
  sub_department_id: string;
  position_id: string;
  id: string;
  employee_status: EmployeeStatus;
  start_date: DateValue | undefined;
}

export interface AddEmployeeRequest {
  user: AddUser;
  employment: EmploymentDetails;
}

// export interface UpdateEmployeeRequest {
//   user: UpdateUser;
//   employment: EmploymentDetails;
// }

export default function buildEmploymentFormData(payload: AddEmployeeRequest) {
  const formData = new FormData();

  // user
  Object.entries(payload.user).forEach(([key, value]) => {
    formData.append(`user[${key}]`, value);
  });

  // employment
  Object.entries(payload.employment).forEach(([key, value]) => {
    formData.append(`employment[${key}]`, value);
  });
  return formData;
}
// function buildFormData(payload: AddEmployeeRequest) {
//   const formData = new FormData();

//   // user
//   Object.entries(payload.user).forEach(([key, value]) => {
//     formData.append(`user[${key}]`, value);
//   });

//   // employment
//   Object.entries(payload.employment).forEach(([key, value]) => {
//     formData.append(`employment[${key}]`, value);
//   });

//   // personal
//   Object.entries(payload.personal).forEach(([key, value]) => {
//     formData.append(`personal[${key}]`, value);
//   });

//   // educations
//   payload.educations.forEach((education: Education, index: number) => {
//     Object.entries(education).forEach(([key, value]) => {
//       formData.append(`educations[${index}][${key}]`, value);
//     });
//   });

//   // works
//   payload.works.forEach((work: WorkExperience, index: number) => {
//     Object.entries(work).forEach(([key, value]) => {
//       formData.append(`works[${index}][${key}]`, value);
//     });
//   });

//   return formData;
// }

export interface ValidationErrors {
  [key: string]: string[];
}

export const useEmployeeStore = defineStore("employee", {
  state: () => ({
    successCreate: false as boolean,
    successUpdate: false as boolean,
    successDelete: false as boolean,
    employee: null as Employee | null,
    employee_user_id: null as Employee | null,
    loading: false,
    error: "" as string | null,
    validationErrors: {} as ValidationErrors,
    page: 1 as number,
    updateEmployeeStep: {
      account_and_employment_details: false as boolean,
      personal_information: false as boolean,
      education: false as boolean,
      work_experience: false as boolean,
    },
    selectedStep: "account_and_employment_details" as string,
    imageFile: null as File | null,
    addEmploymentForm: {
      company: "",
      company_id: "",
      branch_id: "",
      department_id: "",
      main_department_id: "",
      sub_department_id: "",
      position_id: "",
      id: "",
      employee_status: "" as EmployeeStatus,
      start_date: undefined,
    } as EmploymentDetails,
  }),
  // persist: {
  //   storage: localStorage,
  //   pick: ["employee"],
  // },

  actions: {
    nextPage() {
      this.page = this.page + 1;
    },
    prevPage() {
      this.page = this.page - 1;
    },
    async getUserEmployee() {
      const auth = useAuthstore();
      const user = useUserStore();
      this.loading = true;
      this.error = null;

      try {
        const res = await axiosClient.get(
          `/api/employees/employee/${user.profile?.id}`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        const data: Employee = await res.data.data;
        this.employee = data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    clearEmployee() {
      this.employee = null;
    },

    async storeEmployee() {
      try {
        this.successCreate = false;
        this.loading = true;
        this.error = null;
        this.validationErrors = {};
        const user = useUserStore();

        const payload: AddEmployeeRequest = {
          user: user.AddUserForm,
          employment: this.addEmploymentForm as EmploymentDetails,
        };

        const formData = buildEmploymentFormData(payload);

        const res = await axiosClient.post("/api/employees", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        });

        if (res.data.success) {
          this.successCreate = true;
          user.AddUserForm = {
            name: "",
            email: "",
            password: "",
          };
          this.addEmploymentForm = {
            company: "",
            company_id: "",
            branch_id: "",
            department_id: "",
            main_department_id: "",
            sub_department_id: "",
            position_id: "",
            id: "",
            employee_status: "" as EmployeeStatus,
            start_date: undefined,
          };
        }
        return res.data;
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
    // async storeEmployee() {
    //   try {
    //     this.successCreate = false;
    //     this.loading = true;
    //     this.error = null;
    //     this.validationErrors = {};
    //     const user = useUserStore();
    //     const personalInformation = usePersonalInformationStore();
    //     const education = useEducationStore();
    //     const work_experience = useWorkExperienceStore();

    //     const payload: AddEmployeeRequest = {
    //       user: user.AddUserForm,
    //       employment: this.addEmploymentForm as EmploymentDetails,
    //       personal:
    //         personalInformation.addPersonalInformationForm as PersonalInformation,
    //       educations: education.addEducationForm,
    //       works: work_experience.addWorkExperienceForm,
    //     };

    //     const formData = buildFormData(payload);

    //     const res = await axiosClient.post("/api/employees", formData, {
    //       headers: {
    //         "Content-Type": "multipart/form-data",
    //       },
    //     });

    //     if (res.data.success) {
    //       this.successCreate = true;
    //     }
    //     return res.data;
    //   } catch (error: unknown) {
    //     if (error instanceof AxiosError && error.response?.data) {
    //       if (error.response.status === 422) {
    //         this.validationErrors = error.response.data.errors;
    //       } else {
    //         this.error = error.response.data.message;
    //       }
    //     } else if (error instanceof Error) {
    //       this.error = error.message;
    //     }
    //     throw error;
    //   } finally {
    //     this.loading = false;
    //   }
    // },

    async getEmployeeByUserId(userId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;

      try {
        const res = await axiosClient.get(`/api/users/${userId}/employee`);
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get employee data");

        const data: Employee = await res.data.data;

        this.addEmploymentForm = {
          id: data.id,
          company: "",
          company_id: data.company_id,
          branch_id: data.branch_id,
          main_department_id: data.department.main_department
            ? data.department.main_department.id
            : data.department.id,
          sub_department_id: data.department.main_department
            ? data.department.id
            : "",
          department_id: data.department.id,
          position_id: data.position_id,
          employee_status: data.employee_status,
          start_date:
            typeof data.start_date === "string"
              ? parseDate(data.start_date)
              : data.start_date,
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
