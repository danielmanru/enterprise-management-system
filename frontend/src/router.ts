import { createRouter, createWebHistory } from "vue-router";
import Login from "@/pages/auth/Login.vue";
import Register from "@/pages/auth/Register.vue";
import NotFound from "@/pages/not-found/NotFound.vue";
import ForgotPassword from "@/pages/auth/ForgotPassword.vue";
import BranchList from "./pages/branch/BranchList.vue";
import AddBranch from "./pages/branch/AddBranch.vue";
import EditBranch from "./pages/branch/EditBranch.vue";
import BranchDetail from "./pages/branch/BranchDetail.vue";
import DepartmentList from "./pages/department/DepartmentList.vue";
import CompanyDetail from "./pages/company/CompanyDetail.vue";
import AddDepartment from "./pages/department/AddDepartment.vue";
import EditDepartment from "./pages/department/EditDepartment.vue";
import DepartmentDetail from "./pages/department/DepartmentDetail.vue";
import PositionsList from "./pages/positions/PositionsList.vue";
import AddPosition from "./pages/positions/AddPosition.vue";
import EditPosition from "./pages/positions/EditPosition.vue";
import PositionDetail from "./pages/positions/PositionDetail.vue";
import EmployeesList from "./pages/employee/EmployeesList.vue";
import AddEmployee from "./pages/employee/AddEmployee.vue";
import EditEmployee from "./pages/employee/EditEmployee.vue";
import EmployeeDetail from "./pages/employee/EmployeeDetail.vue";

import DefaultLayout from "./components/layouts/DefaultLayout.vue";

const routes = [
  {
    path: "/",
    name: "Home",
    component: DefaultLayout,
    redirect: "/company",
    children: [
      {
        path: "company",
        name: "CompanyDetail",
        component: CompanyDetail,
        meta: { requiresAuth: true },
      },
      {
        path: "branches",
        name: "Branches",
        children: [
          {
            path: "",
            name: "BranchesList",
            component: BranchList,
          },
          {
            path: "add",
            name: "AddBranch",
            component: AddBranch,
          },
          {
            path: "edit",
            name: "EditBranch",
            component: EditBranch,
          },
          {
            path: "branch/:branchId",
            name: "BranchDetail",
            component: BranchDetail,
            props: true,
          },
        ],
      },
      {
        path: "departments",
        name: "Departments",
        children: [
          {
            path: "",
            name: "DepartmentList",
            component: DepartmentList,
          },
          {
            path: "add",
            name: "AddDepartment",
            component: AddDepartment,
          },
          {
            path: "edit",
            name: "EditDepartment",
            component: EditDepartment,
          },
          {
            path: "department/:departmentId",
            name: "DepartmentDetail",
            component: DepartmentDetail,
            props: true,
          },
        ],
      },
      {
        path: "positions",
        name: "Positions",
        children: [
          {
            path: "",
            name: "PositionsList",
            component: PositionsList,
            props: true,
          },
          {
            path: "add",
            name: "AddPosition",
            component: AddPosition,
          },
          {
            path: "edit",
            name: "EditPosition",
            component: EditPosition,
          },
          {
            path: "position/:positionId",
            name: "PositionDetail",
            component: PositionDetail,
            props: true,
          },
        ],
      },
      {
        path: "employees",
        name: "Employees",
        children: [
          {
            path: "",
            name: "EmployeesList",
            component: EmployeesList,
          },
          {
            path: "add",
            name: "AddEmployee",
            component: AddEmployee,
          },
          {
            path: "edit",
            name: "EditEmployee",
            component: EditEmployee,
          },
          {
            path: "employee/:userId",
            name: "EmployeeDetail",
            component: EmployeeDetail,
            props: true,
          },
        ],
      },
    ],
  },
  {
    path: "/:pathMatch(.*)*",
    name: "Not Found",
    component: NotFound,
  },
  {
    path: "/login",
    name: "Login",
    component: Login,
  },
  {
    path: "/register",
    name: "Register",
    component: Register,
  },
  {
    path: "/forgot-password",
    name: "ForgotPassword",
    component: ForgotPassword,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// router.beforeEach(async (to, from, next) => {
//   const authStore = useAuthstore();

//   if (to.meta.requiresAuth) {
//     await authStore.checkAuhtentication();
//     if (!authStore.isLogged) {
//       next({ name: "Login" });
//     } else {
//       next();
//     }
//   } else {
//     next();
//   }
// });

export default router;
