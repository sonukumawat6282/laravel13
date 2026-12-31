import { createRouter, createWebHistory } from 'vue-router';
 
import Employees from '../pages/Employees.vue';
import CreateEmployee from '../pages/CreateEmployee.vue';
 
const routes = [
   
    {
        path: '/employees',
        component: Employees,
    },
    {
        path: '/employees/create',
        component: CreateEmployee,
    } 
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;