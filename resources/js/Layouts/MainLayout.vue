<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

</script>

<template>
    <div class="app-layout">
        <!-- Navigation Bar -->
        <nav>
            <div class="logo">My CRM</div>
            <div class="links">
                <Link href="/"  :class="{active : $page.url === '/'}">Home</Link>
                <Link href="/customers"  :class="{active : $page.url === '/customers'}">Customers</Link>
            </div>
        </nav>

        <div v-if="$page.props.flash.success" class="flash-success">
            {{ $page.props.flash.success }}
        </div>

        <div v-if="$page.props.flash.error" class="flash-error">
            {{ $page.props.flash.error }}
        </div>

        <!-- Changing Content -->
        <main>
            <slot /> 
        </main>
    </div>
</template>

<style scoped>
nav {
    display: flex;
    justify-content: space-between;
    padding: 1rem;
    background: #eee;
}
.links a { margin-left: 15px; text-decoration: none; color: black; }
.flash-success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    margin: 10px;
    border-radius: 4px;
}
.flash-error {
    background: #f74242;
    color: #ffffff;
    padding: 10px;
    margin: 10px;
    border-radius: 4px;
}

.active {
    font-weight: bold;
    border-bottom: #11df41 2px solid;
}
</style>