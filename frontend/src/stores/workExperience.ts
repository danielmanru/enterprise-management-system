import { defineStore } from "pinia";
import { useAuthstore } from "./auth";
import axiosClient from "@/axios";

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

export interface WorkExperience {
  newData?: boolean;
  id?: string;
  position: string;
  company: string;
  start_month: Month;
  start_year: number | undefined;
  end_month: Month;
  end_year: number | undefined;
  letter_of_employment_public_id?: string;
  docFile?: File | null;
  docUrl: string;
}

export const useWorkExperienceStore = defineStore("workExperience", {
  state: () => ({
    loading: false,
    error: "" as string | null,
    addWorkExperienceForm: null as WorkExperience[] | null,
    updateWorkExperienceForm: null as WorkExperience[] | null,
  }),

  actions: {
    async getUserWorkExperience(userId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;
      try {
        const res = await axiosClient.get(
          `/api/work-experiences/users/${userId}`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success)
          throw new Error("Failed get work experiences data");

        const data = await res.data.data;
        data.forEach((work: WorkExperience, index: number) => {
          if (index === 0) {
            this.addWorkExperienceForm = [
              {
                newData: false,
                id: work.id,
                position: work.position,
                company: work.company,
                start_month: work.start_month,
                start_year: work.start_year,
                end_month: work.end_month,
                end_year: work.end_year,
                letter_of_employment_public_id:
                  work.letter_of_employment_public_id,
                docFile: null,
                docUrl: work.docUrl,
              },
            ];
          } else if (index > 0) {
            this.addWorkExperienceForm?.push({
              newData: false,
              id: work.id,
              position: work.position,
              company: work.company,
              start_month: work.start_month,
              start_year: work.start_year,
              end_month: work.end_month,
              end_year: work.end_year,
              letter_of_employment_public_id:
                work.letter_of_employment_public_id,
              docFile: null,
              docUrl: work.docUrl,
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
