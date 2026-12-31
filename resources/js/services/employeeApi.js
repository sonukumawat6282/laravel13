import api from './http';

export const employeeApi = {

    // Get all employees
    getAll(page = 1) {
        return api.get(`/employees?page=${page}`);
    },
    // Get single employee
    getById(id) {
        return api.get(`/employees/${id}`);
    },

    // Create employee
    create(data) {
        return api.post('/employees', data);
    },

    // Update employee
    update(id, data) {
        return api.put(`/employees/${id}`, data);
    },

    // Delete employee
    delete(id) {
        return api.delete(`/employees/${id}`);
    }

};