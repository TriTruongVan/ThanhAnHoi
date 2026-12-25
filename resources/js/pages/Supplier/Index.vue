
<script setup lang="ts">
import Button from "primevue/button";
import AutoComplete from "primevue/autocomplete";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Paginator from "primevue/paginator";
import { useToast } from "primevue/usetoast";
import { getSupplier, searchSupplier } from "../../../services/supplierService"
import { onMounted, ref, watch } from "vue";
import { useRouter } from 'vue-router';

const loading = ref(false)
const toast = useToast()
const page = ref(1)
const rows = ref(20)
const total = ref(0)
const router = useRouter()
const listSupplier = ref([])
const suggestions = ref([])
const selectedSupplier = ref(null)
const currentQuery = ref("")

onMounted( async () => {
    await loadData()
})

const loadData = async (pageNumber = page.value, pageSize = rows.value) =>{
    loading.value = true
    try {
        const resp = await getSupplier(pageNumber, pageSize)
        const pagination = resp.data.data
        listSupplier.value = pagination.data
        total.value = pagination.total
    } catch (error) {
        toast.add({
            severity: "error",
            summary: "Lỗi",
            detail: "Cập nhật danh sách thất bại",
            life: 3000,
        })
    } finally {
        loading.value = false
    }
}

const onSearch = async (event: any) => {
    const query = event.query
    currentQuery.value = query

    if (query.length >= 2) {
        const searchResp = await searchSupplier(query)
        suggestions.value = searchResp.data.data.items.slice(0, 10)
    }
}

const isPhoneNumber = (query: string) => {
    const digitCount = (query.match(/\d/g) || []).length
    return digitCount >= query.length * 0.7
}

const getOptionLabel = (option: any) => {
    return isPhoneNumber(currentQuery.value) ? option.phone : option.name
}

const onSupplierSelect = (event: any) => {
    const selected = event.value

    listSupplier.value = [selected]
}

watch(selectedSupplier ,async (newValue:any) => {
    if(!newValue || typeof newValue === 'string') {
        page.value = 1
        await loadData(1, rows.value)
    }
})

const onPageChange = async (event:any) => {
    page.value = event.page + 1
    rows.value = event.rows

    await loadData(page.value, rows.value)
}

const editSupplier = (event : any) => {
    const supplierId = event.data.id
    router.push({
        name:"SupplierUpdate", params: {id: supplierId}
    })
}
</script>

<template>
    <div
        class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-slate-900 p-6"
    >
        <div class="max-w-7xl mx-auto">

            <!-- Header Section -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 mb-6"
            >
                <div class="flex justify-between items-center">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg"
                            >
                                <i class="pi pi-truck text-white text-xl"></i>
                            </div>

                            <div>
                                <h1
                                    class="font-bold text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent"
                                >
                                    Quản lý Nhà cung cấp
                                </h1>

                                <p
                                    class="text-sm text-gray-500 dark:text-gray-400 mt-1"
                                >
                                    Quản lý và theo dõi thông tin nhà cung cấp
                                </p>
                            </div>
                        </div>
                    </div>

                    <Button
                        @click="router.push('supplier/create')"
                        label="Tạo nhà cung cấp"
                        icon="pi pi-plus"
                        class="p-button-rounded !bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 dark:text-white"
                    />
                </div>

                <!-- Search Bar -->
                <div class="mt-6">
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10"
                        >
                            <i class="pi pi-search text-gray-400"></i>
                        </div>

                        <AutoComplete
                            :suggestions="suggestions"
                            @complete="onSearch"
                            v-model="selectedSupplier"
                            @item-select="onSupplierSelect"
                            :option-label="getOptionLabel"
                            class="w-full"
                            input-class="w-full !pl-12 !pr-4 !py-3 !rounded-xl"
                            placeholder="Tìm kiếm theo tên, số điện thoại hoặc địa chỉ..."
                        >
                            <template #option="{ option }">
                                <div class="flex flex-col gap-1 py-1">
                                    <span class="font-semibold">
                                        {{ option.name }}
                                    </span>

                                    <span class="text-sm text-gray-500">
                                        {{ option.phone }}
                                    </span>

                                    <span class="text-sm text-gray-500">
                                        {{ option.address }}
                                    </span>
                                </div>
                            </template>
                        </AutoComplete>
                    </div>
                </div>
            </div>

            <!-- Data Table Card -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
            >
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center"
                            >
                                <i
                                    class="pi pi-list text-indigo-600 dark:text-indigo-400"
                                ></i>
                            </div>

                            <div>
                                <h2
                                    class="text-lg font-semibold text-gray-900 dark:text-white"
                                >
                                    Danh sách Nhà cung cấp
                                </h2>

                                <p
                                    class="text-sm text-gray-500 dark:text-gray-400"
                                >
                                    {{ total }} nhà cung cấp trong hệ thống
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="overflow-x-auto px-4 py-2">
                    <DataTable
                        :value="listSupplier"
                        :loading="false"
                        data-key="id"
                        class="custom-datatable"
                        row-hover
                        selection-mode="single"
                        @row-click="editSupplier"
                    >
                        <template #empty>
                            <div
                                class="py-10 text-center text-gray-500 dark:text-gray-400"
                            >
                                <i class="pi pi-inbox text-3xl mb-2"></i>
                                <p>Không có nhà cung cấp</p>
                            </div>
                        </template>

                        <Column
                            field="id"
                            header="ID"
                            :sortable="true"
                            style="min-width: 140px"
                        >
                            <template #body="{ data }">
                                <div class="flex items-center gap-2 py-2">
                                    <div
                                        class="px-4 py-2.5 rounded-lg bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/30 dark:to-cyan-900/30 border-2 border-blue-200 dark:border-blue-700 shadow-sm"
                                    >
                                        <span
                                            class="text-sm font-mono font-bold text-blue-700 dark:text-blue-300"
                                        >
                                            #{{ data.id }}
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </Column>

                        <Column
                            field="name"
                            header="Tên nguyên liệu"
                            :sortable="true"
                            style="min-width: 300px"
                        >
                            <template #body="{ data }">
                                <div class="flex items-center gap-4 py-2">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-md flex-shrink-0"
                                    >
                                        <i
                                            class="pi pi-tag text-white text-base"
                                        ></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div
                                            class="font-semibold text-gray-900 dark:text-white text-base"
                                        >
                                            {{ data.name }}
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </Column>

                        <Column
                            field="phone"
                            header="Điện thoại"
                            :sortable="true"
                            style="min-width: 200px;"
                            >
                            <template #body="{ data }">
                                <div class="py-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="pi pi-phone text-green-600 dark:text-green-400 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 font-mono">
                                    {{ data.phone }}
                                    </span>
                                </div>
                                </div>
                            </template>
                        </Column>

                        <Column
                            field="address"
                            header="Địa chỉ"
                            :sortable="true"
                            style="min-width: 280px;"
                            >
                            <template #body="{ data }">
                                <div class="py-2 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="pi pi-map-marker text-orange-600 dark:text-orange-400 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2 leading-relaxed">
                                    {{ data.address || '-' }}
                                </span>
                                </div>
                            </template>
                        </Column>

                        <Column field="ingredients" header="Nguyên liệu">
                            <template #body="{ data }">
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="ingredient in data.ingredients"
                                        :key="ingredient.id"
                                        class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700"
                                    >
                                        {{ ingredient.name }}
                                    </span>
                                </div>
                            </template>
                        </Column>

                    </DataTable>
                </div>

                <!-- Pagination Section -->
                <div
                    class="p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50"
                >
                    <div
                        class="flex flex-col sm:flex-row justify-between items-center gap-4"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center"
                            >
                                <i
                                    class="pi pi-info-circle text-indigo-600 dark:text-indigo-400 text-sm"
                                ></i>
                            </div>
                            <span
                                class="text-sm font-medium text-gray-700 dark:text-gray-300"
                            >
                                Hiển thị
                                <span
                                    class="text-indigo-600 dark:text-indigo-400 font-bold"
                                >
                                    1
                                </span>
                                đến
                                <span
                                    class="text-indigo-600 dark:text-indigo-400 font-bold"
                                >
                                    {{ total }}
                                </span>
                                trong tổng số
                                <span
                                    class="text-indigo-600 dark:text-indigo-400 font-bold"
                                >
                                    {{ total }}
                                </span>
                                nhà cung cấp
                            </span>
                        </div>

                        <Paginator
                            :rows="rows"
                            :total-records="total"
                            :rows-per-page-options="[10, 20, 30, 50, 100]"
                            class="custom-paginator"
                            @page="onPageChange"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
