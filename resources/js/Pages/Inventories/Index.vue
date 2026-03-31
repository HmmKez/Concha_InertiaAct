<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Inventories</h2>
                <Link :href="route('inventories.create')"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    + Add Inventory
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
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Product</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Supplier</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Quantity</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Reorder Level</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Location</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="inv in inventories.data" :key="inv.id"
                                class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ inv.product?.name }}
                                    <span class="ml-1 text-xs text-gray-400">{{ inv.product?.sku }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ inv.product?.supplier?.name }}</td>
                                <td class="px-6 py-4 text-gray-700 font-semibold">{{ inv.quantity }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ inv.reorder_level }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ inv.location ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span :class="inv.quantity <= inv.reorder_level
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-green-100 text-green-700'"
                                        class="rounded-full px-2 py-0.5 text-xs font-medium">
                                        {{ inv.quantity <= inv.reorder_level ? 'Low Stock' : 'OK' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-x-3">
                                    <Link :href="route('inventories.edit', inv.id)"
                                        class="text-indigo-600 hover:underline">Edit</Link>
                                    <button @click="destroy(inv.id)"
                                        class="text-red-500 hover:underline">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="!inventories.data.length">
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    No inventory records found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex gap-2">
                    <Link v-for="link in inventories.links" :key="link.label"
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

defineProps({ inventories: Object })

function destroy(id) {
    if (confirm('Delete this inventory record?')) {
        router.delete(route('inventories.destroy', id))
    }
}
</script>