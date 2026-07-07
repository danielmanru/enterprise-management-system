import { defineStore } from "pinia";
import axiosClient from "@/axios";
import { useAuthstore } from "./auth";

export type Month =
  | "January"
  | "February"
  | "March"
  | "April"
  | "May"
  | "June"
  | "July"
  | "August"
  | "September"
  | "October"
  | "November"
  | "December"
  | "";

export type Degree =
  | "Senior High School"
  | "Vocational High School"
  | "Bachelor’s Degree"
  | "Master’s Degree"
  | "Doctoral Degree"
  | "";

export interface Education {
  newData: boolean;
  id?: string;
  school: string;
  degree: Degree;
  field_of_study: string;
  start_month: Month;
  start_year: number | undefined;
  end_month: Month;
  end_year: number | undefined;
  grade: number;
  education_certificate_public_id?: string;
  docFile?: File | null;
  docUrl: string;
}

export const useEducationStore = defineStore("education", {
  state: () => ({
    loading: false,
    error: "" as string | null,
    addEducationForm: null as null | Education[],
    updateEducationForm: null as Education[] | null,
  }),

  actions: {
    async getUserEducation(userId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(`/api/educations/users/${userId}`);
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success) throw new Error("Failed get educations data");

        const data = await res.data.data;
        data.forEach((edu: Education, index: number) => {
          if (index === 0) {
            this.addEducationForm = [
              {
                newData: false,
                id: edu.id,
                school: edu.school,
                degree: edu.degree,
                field_of_study: edu.field_of_study,
                start_month: edu.start_month,
                start_year: edu.start_year,
                end_month: edu.end_month,
                end_year: edu.end_year,
                grade: edu.grade,
                docUrl: edu.docUrl,
              },
            ];
          } else if (index > 0) {
            this.addEducationForm?.push({
              newData: false,
              id: edu.id,
              school: edu.school,
              degree: edu.degree,
              field_of_study: edu.field_of_study,
              start_month: edu.start_month,
              start_year: edu.start_year,
              end_month: edu.end_month,
              end_year: edu.end_year,
              grade: edu.grade,
              docUrl: edu.docUrl,
            });
          }
        });
        return res.data;
      } catch (error: any) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
  },
});
