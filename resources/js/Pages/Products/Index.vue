<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Products</h2>
                <Link
                    :href="route('products.create')"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    + Add Product
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div v-if="$page.props.flash?.success"
                    class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ $page.props.flash.success }}
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Name</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">SKU</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Supplier</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Category</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Price</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Stock</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="product in products.data" :key="product.id"
                                class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ product.name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ product.sku }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ product.supplier?.name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ product.category ?? '—' }}</td>
                                <td class="px-6 py-4 text-gray-700">₱{{ product.price }}</td>
                                <td class="px-6 py-4">
                                    <span v-if="product.inventory"
                                        :class="product.inventory.quantity <= product.inventory.reorder_level
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-green-100 text-green-700'"
                                        class="rounded-full px-2 py-0.5 text-xs font-medium">
                                        {{ product.inventory.quantity }}
                                    </span>
                                    <span v-else class="text-gray-400">N/A</span>
                                </td>
                                <td class="px-6 py-4 space-x-3">
                                    <Link :href="route('products.edit', product.id)"
                                        class="text-indigo-600 hover:underline">Edit</Link>
                                    <button @click="destroy(product.id)"
                                        class="text-red-500 hover:underline">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="!products.data.length">
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    No products found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4 flex gap-2">
                    <Link v-for="link in products.links" :key="link.label"
                        :href="link.url ?? '#'"
                        v-html="link.label"
                        class="rounded px-3 py-1 text-sm border"
                        :class="link.active
                            ? 'bg-indigo-600 text-white border-indigo-600'
                            : 'text-gray-600 hover:bg-gray-100'" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({ products: Object })

function destroy(id) {
    if (confirm('Delete this product?')) {
        router.delete(route('products.destroy', id))
    }
}
</script>