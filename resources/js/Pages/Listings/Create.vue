<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    title: '',
    location: '',
    price: '',
    rooms: '',
    description: ''
})

const submit = () => {
    form.post('/listings')
}
</script>

<template>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Add New Listing</h1>

    <form @submit.prevent="submit" class="space-y-4">
        <input v-model="form.title" placeholder="Title" class="border p-2 w-full" />
        <input v-model="form.location" placeholder="Location" class="border p-2 w-full" />
        <input v-model="form.price" placeholder="Price" type="number" class="border p-2 w-full" />
        <input v-model="form.rooms" placeholder="Number of Rooms" type="number" class="border p-2 w-full" />
        <textarea v-model="form.description" placeholder="Description" class="border p-2 w-full"></textarea>

        <button class="bg-green-500 text-white px-4 py-2 rounded">
            Save Listing
        </button>
    </form>
</div>
</template>
