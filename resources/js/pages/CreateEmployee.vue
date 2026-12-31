
<template>
    <v-container>
        <v-card class="pa-5" max-width="600">

            <v-card-title class="text-h5 mb-4">
                Create Employee
            </v-card-title>

            <v-form @submit.prevent="submitForm">

                <v-text-field
                    v-model="employee.name"
                    label="Employee Name"
                    variant="outlined"
                    prepend-inner-icon="mdi-account"
                />

                <v-text-field
                    v-model="employee.email"
                    label="Email Address"
                    type="email"
                    variant="outlined"
                    prepend-inner-icon="mdi-email"
                />

                <v-text-field
                    v-model="employee.phone"
                    label="Phone Number"
                    type="tel"
                    variant="outlined"
                    prepend-inner-icon="mdi-phone"
                />

                <v-text-field
                    v-model="employee.salary"
                    label="Salary"
                    type="number"
                    variant="outlined"
                    prepend-inner-icon="mdi-currency-inr"
                />

                <div class="d-flex ga-3">
                    <v-btn color="primary" type="submit">
                        Submit
                    </v-btn>

                    <v-btn
                        color="grey"
                        variant="outlined"
                        to="/employees"
                    >
                        Cancel
                    </v-btn>
                </div>

            </v-form>
        </v-card>
    </v-container>
</template>

<script setup>
import { reactive } from 'vue'
import { employeeApi } from '../services/employeeApi';
const employee = reactive({
    name: '',
    email: '',
    phone: '',
    salary: ''
})

const submitForm = async () => {

    console.log(employee);

    const response = await employeeApi.create(employee);

    console.log(response.data);

};
</script>
