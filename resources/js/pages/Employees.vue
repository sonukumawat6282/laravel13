
<template>
    <v-container>
        <v-card class="pa-4">

            <v-row align="center" class="mb-3">
                <v-col>
                    <h2>Employee List</h2>
                </v-col>

                <v-col cols="auto">
                    <router-link to="/employees/create">
                        <v-btn color="primary">
                            Add Employee
                        </v-btn>
                    </router-link>
                </v-col>
            </v-row>

            <!-- Error Message -->
            <v-alert
                v-if="error"
                type="error"
                class="mb-3"
            >
                {{ error }}
            </v-alert>

            <!-- Employee Table -->
          <v-data-table-server
    :headers="headers"
    :items="employees"
    :loading="loading"
    :items-length="totalItems"
    :items-per-page="10"
    :page="currentPage"
    :items-per-page-options="[10]"
    @update:options="handleTableOptions"
    class="elevation-1"
>
    <template v-slot:item.status="{ item }">
        <v-chip
            :color="item.status === 'Active' ? 'success' : 'error'"
            size="small"
        >
            {{ item.status }}
        </v-chip>
    </template>

    <template v-slot:item.action="{ item }">
        <v-btn
            color="primary"
            size="small"
            class="mr-2"
            @click="editEmployee(item)"
        >
            Edit
        </v-btn>

        <v-btn color="error" size="small" @click="deleteEmployee(item)">
            Delete
        </v-btn>
    </template>

</v-data-table-server>

        </v-card>
    </v-container>

    <!-- Edit Employee Dialog -->
    <v-dialog v-model="dialog" max-width="600">
        <v-card>
            <v-card-title class="pa-4">
                Edit Employee
            </v-card-title>

            <v-divider />

            <v-card-text>
                <v-text-field
                    v-model="editForm.name"
                    label="Employee Name"
                    variant="outlined"
                />

                <v-text-field
                    v-model="editForm.email"
                    label="Email"
                    variant="outlined"
                />

                <v-text-field
                    v-model="editForm.phone"
                    label="Phone"
                    variant="outlined"
                />

                <v-text-field
                    v-model="editForm.salary"
                    label="Salary"
                    type="number"
                    variant="outlined"
                />
            </v-card-text>

            <v-card-actions class="pa-4">
                <v-spacer />

                <v-btn @click="dialog = false">
                    Cancel
                </v-btn>

                <v-btn color="primary">
                    Update
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { employeeApi } from '../services/employeeApi';

const employees = ref([]);
const loading = ref(false);
const error = ref('');

// Pagination
const currentPage = ref(1);
const itemsPerPage = ref(10);
const totalItems = ref(0);

// Modal state
const dialog = ref(false);

// Edit form
const editForm = ref({
    id: null,
    name: '',
    email: '',
    phone: '',
    salary: ''
});

const headers = [
    { title: 'ID', key: 'id' },
    { title: 'Name', key: 'name' },
    { title: 'Email', key: 'email' },
    { title: 'Phone', key: 'details.phone' },
    { title: 'Salary', key: 'details.salary' },
    { title: 'Status', key: 'status' },
    { title: 'Action', key: 'action', sortable: false },
];

// Get Employees with Pagination
const getEmployees = async () => {
    try {
        loading.value = true;
        error.value = '';

        const response = await employeeApi.getAll(
            currentPage.value
        );

        employees.value = response.data.data ?? [];

        totalItems.value = response.data.total ?? 0;

    } catch (err) {
        console.error(err);
        error.value = 'Unable to fetch employees';
    } finally {
        loading.value = false;
    }
};

// Handle Pagination and Page Size Changes
const handleTableOptions = (options) => {

    const newPage = options.page;
    const newItemsPerPage = options.itemsPerPage;

    if (
        newPage !== currentPage.value ||
        newItemsPerPage !== itemsPerPage.value
    ) {
        currentPage.value = newPage;
        itemsPerPage.value = newItemsPerPage;

        getEmployees();
    }
};

const deleteEmployee = async (item) => {
    console.log('fdfdfd',item.id);
    const response = await employeeApi.delete(item.id);
      if(response.data && response.data.status === true ){
        getEmployees();
      }
}

// Edit Employee Dialog
const editEmployee = (item) => {
    editForm.value = {
        id: item.id,
        name: item.name,
        email: item.email,
        phone: item.details?.phone ?? '',
        salary: item.details?.salary ?? ''
    };

    dialog.value = true;
};

// Initial API Call
onMounted(() => {
    getEmployees();
});
</script>
