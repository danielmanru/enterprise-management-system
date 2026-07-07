import { defineStore } from "pinia";

export interface Breadcrumb {
  label: string;
  to?: string;
}

export const useBreadcrumbStore = defineStore("breadcrumb", {
  state: () => ({
    items: null as Breadcrumb[] | null,
  }),
  actions: {
    set(items: Breadcrumb[]) {
      this.items = items;
    },
    clear() {
      this.items = [];
    },
  },
});
