<script setup>
import { usePage } from '@inertiajs/vue3'

const user = usePage().props.auth.user
</script>

<template>
<div class="p-6">
    <h1 class="text-2xl font-bold">Dashboard</h1>

    <div class="mt-4 bg-white p-4 rounded shadow">
        <p><strong>Name:</strong> {{ user.name }}</p>
        <p><strong>Email:</strong> {{ user.email }}</p>
    </div>

    <div class="mt-6">
        <a href="/listings" class="bg-indigo-500 text-white px-4 py-2 rounded">
            Manage Listings
        </a>
    </div>
</div>
</template>
