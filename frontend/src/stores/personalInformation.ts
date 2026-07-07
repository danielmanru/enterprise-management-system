import { defineStore } from "pinia";
import axiosClient from "@/axios";
import { parseDate, type DateValue } from "@internationalized/date";
import { useAuthstore } from "./auth";

export type MaritalStatus = "Married" | "Single" | "";

export interface PersonalInformation {
  id?: string;
  name: string;
  date_of_birth: DateValue | undefined;
  id_card_number: string;
  marital_status: MaritalStatus;
  address: string;
  phone_number: string;
  email: string;
  emergency_contact: string;
  imageFile?: File | null;
  imageUrl: string;
  profile_picture_public_id?: string;
}

export const usePersonalInformationStore = defineStore("personalInformation", {
  state: () => ({
    loading: false,
    error: "" as string | null,
    addPersonalInformationForm: {
      name: "",
      date_of_birth: undefined,
      id_card_number: "",
      marital_status: "" as MaritalStatus,
      address: "",
      phone_number: "",
      email: "",
      emergency_contact: "",
      imageFile: null as File | null,
      imageUrl: "" as string,
    } as PersonalInformation,
    updatePersonalInformationForm: null as PersonalInformation | null,
  }),

  actions: {
    async getUserPersonalInformation(userId: string) {
      const auth = useAuthstore();
      this.loading = true;
      this.error = null;

      try {
        const res = await axiosClient.get(
          `/api/personal-informations/users/${userId}`,
        );
        if (res.status === 401) {
          auth.isLogged = false;
        }
        if (!res.data.success)
          throw new Error("Failed get personal information data");

        const data = await res.data.data;
        this.addPersonalInformationForm = {
          id: data.id,
          name: data.name,
          date_of_birth:
            typeof data.date_of_birth === "string"
              ? parseDate(data.date_of_birth)
              : data.date_of_birth,
          id_card_number: data.id_card_number,
          marital_status: data.marital_status,
          address: data.address,
          phone_number: data.phone_number,
          email: data.email,
          emergency_contact: data.emergency_contact,
          imageFile: null as File | null,
          imageUrl: data.imageUrl,
          profile_picture_public_id: data.profile_picture_public_id,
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
