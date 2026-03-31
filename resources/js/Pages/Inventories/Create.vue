<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('inventories.index')"
                    class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
                <h2 class="text-xl font-semibold text-gray-800">Add Inventory</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow">
                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product</label>
                            <select v-model="form.product_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">— Select product —</option>
                                <option v-for="p in products" :key="p.id" :value="p.id">
                                    {{ p.name }} ({{ p.sku }})
                                </option>
                            </select>
                            <p v-if="form.errors.product_id" class="mt-1 text-xs text-red-500">
                                {{ form.errors.product_id }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input v-model="form.quantity" type="number" min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                            <p v-if="form.errors.quantity" class="mt-1 text-xs text-red-500">{{ form.errors.quantity }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Reorder Level</label>
                            <input v-model="form.reorder_level" type="number" min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                            <p v-if="form.errors.reorder_level" class="mt-1 text-xs text-red-500">{{ form.errors.reorder_level }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <input v-model="form.location" type="text" placeholder="e.g. Warehouse A, Shelf 3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>

                        <div class="flex justify-end gap-3 pt-2">
                            <Link :href="route('inventories.index')"
                                class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                Cancel
                            </Link>
                            <button type="submit" :disabled="form.processing"
                                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50">
                                Save Inventory
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineProps({ products: Array })

const form = useForm({
    product_id: '',
    quantity: 0,
    reorder_level: 10,
    location: '',
})

function submit() {
    form.post(route('inventories.store'))
}
</script>