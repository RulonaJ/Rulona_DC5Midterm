<script setup>
defineProps({
    listings: Array
})
</script>

<template>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">My Listings</h1>

    <a href="/listings/create" class="bg-blue-500 text-white px-4 py-2 rounded">
        Add Listing
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
        <div v-for="listing in listings" :key="listing.id"
             class="border p-4 rounded shadow">

            <h2 class="font-bold text-lg">{{ listing.title }}</h2>
            <p>Location: {{ listing.location }}</p>
            <p>Price: ₱{{ listing.price }}</p>
            <p>Rooms: {{ listing.rooms }}</p>
            <p class="text-sm text-gray-600 mt-2">
                {{ listing.description }}
            </p>
        </div>
    </div>
</div>
</template>
