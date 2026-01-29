<script setup>
defineProps({
    user : Object,
    title: String
});
</script>

<template>
    <div class="container">
        <h1>{{ title }}</h1>
        
        <div class="card">
            <p><strong>Username:</strong>{{ user.name }}</p>
            <p><strong>Email:</strong> {{ user.email }}</p>
            <p><strong>Role:</strong> <span class="badge">{{ user.role }}</span></p>
        </div>
    </div>
</template>

<style scoped>
.container { max-width: 600px; margin: 40px auto; font-family: sans-serif; }
.card {
    border: 1px solid #ddd;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.badge {
    background: #007bff;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.9em;
}
</style>
