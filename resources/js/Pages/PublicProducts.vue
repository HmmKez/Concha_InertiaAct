<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('dashboard')"
                    class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
                <h2 class="text-xl font-semibold text-gray-800">Public Product Catalog</h2>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div v-if="loading" class="text-gray-400">Loading products...</div>
                <div v-else-if="error" class="text-red-500">{{ error }}</div>

                <div v-else-if="products.length"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="product in products" :key="product.id"
                        class="rounded-lg border bg-white p-4 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">{{ product.name }}</h3>
                        <p class="text-sm text-gray-500">SKU: {{ product.sku }}</p>
                        <p class="text-sm text-gray-500">{{ product.category }}</p>
                        <p class="mt-2 font-bold text-indigo-600">₱{{ product.price }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ product.supplier?.name }}</p>
                    </div>
                </div>

                <div v-else class="text-gray-400">No products available.</div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'

const products = ref([])
const loading  = ref(true)
const error    = ref(null)

onMounted(async () => {
    try {
        const res = await axios.get('/api/public-products')
        products.value = res.data
    } catch (e) {
        error.value = 'Failed to load products.'
    } finally {
        loading.value = false
    }
})
</script>