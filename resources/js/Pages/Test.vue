<script setup>
// This is the script section where logic goes

const callAlert = () => {
    alert('Button Clicked!');
};
</script>

<template>
    <div class="container">
        <h1>Hello Inertia!</h1>
        <p>This is my very first Vue page running inside Laravel.</p>
        
        <button @click="callAlert">Click Me</button>
    </div>
</template>

<style scoped>
/* Simple CSS for this page */
.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    color: #333;
    text-align: center;
    font-family: sans-serif;
}
</style>