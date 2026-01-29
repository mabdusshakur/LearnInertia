<script setup>
defineProps({
  customers: Array
});
</script>

<template>
    <div class="container">
      <h1>Customers List</h1>

      <table class="customer-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="customer in customers" :key="customer.id">
            <td>{{ customer.id }}</td>
            <td>{{ customer.name }}</td>
            <td>{{ customer.email }}</td>
            <td>{{ customer.phone }}</td>
          </tr>
        </tbody>
      </table>
    </div>
</template>

<style scoped>
.customer-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.customer-table th, .customer-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
.customer-table th { background-color: #f2f2f2; }
</style>
