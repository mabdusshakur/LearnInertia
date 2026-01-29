<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  customers: Array
});
</script>

<template>
    <div class="container">
    <div class="header">
      <h1>Customers List</h1>
        <Link class="button" href="/customers/create">Create New Customer</Link>
      </div>
      <table class="customer-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="customer in customers" :key="customer.id">
            <td>{{ customer.id }}</td>
            <td>{{ customer.name }}</td>
            <td>{{ customer.email }}</td>
            <td>{{ customer.phone }}</td>
            <td>
              <Link :href="`/customers/${customer.id}/edit`">Edit</Link>
                |
                <Link :href="`/customers/${customer.id}`" preserve-scroll method="delete" as="button" class="text-red-600">Delete</Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
</template>

<style scoped>
.customer-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.customer-table th, .customer-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
.customer-table th { background-color: #f2f2f2; }
.button {
    padding: 10px 20px;
    background: blue;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
