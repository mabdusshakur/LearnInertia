<script setup>
import { useForm } from '@inertiajs/vue3';
const props = defineProps({
    customer: Object
});

const form = useForm({
  name: props.customer.name,
  email: props.customer.email,
  phone: props.customer.phone
});

function submit() {
  form.put(`/customers/${props.customer.id}`);
}
</script>

<template>
  <h1>Edit Customer</h1>

  <form @submit.prevent="submit">
    
    <div class="form-group">
      <label>Name:</label>
      <input type="text" v-model="form.name" />
      <div v-if="form.errors.name" class="error">{{ form.errors.name }}</div>
    </div>

    <div class="form-group">
      <label>Email:</label>
      <input type="text" v-model="form.email" />
      <div v-if="form.errors.email" class="error">{{ form.errors.email }}</div>
    </div>

    <div class="form-group">
      <label>Phone:</label>
      <input type="text" v-model="form.phone" />
      <div v-if="form.errors.phone" class="error">{{ form.errors.phone }}</div>
    </div>

    <button type="submit">Edit Customer</button>
  </form>
</template>

<style scoped>
.form-group {
  margin-bottom: 15px;
}

.error {
  color: red;
  font-size: 0.8em;
}

input {
  display: block;
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  padding: 10px 20px;
  background: blue;
  color: white;
  border: none;
  cursor: pointer;
}

button:disabled {
  background: #999;
}
</style>
