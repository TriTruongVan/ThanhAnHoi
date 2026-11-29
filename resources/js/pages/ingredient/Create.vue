
<script setup>
import InputText from 'primevue/inputtext'
import Button from 'primevue/button'
import { useRouter } from 'vue-router';
import { ref } from 'vue';
import { useToast } from 'primevue/usetoast';
import { create } from '../../../services/ingredientService';

const router = useRouter()
const name = ref('')
const unit = ref('')
const loading = ref(false)
const toast = useToast()

const handleCreate = async () =>{
    loading.value = true
    try {
        await create(name.value, unit.value)
        toast.add({
            severity: 'success',
            summary: 'Thành công',
            detail: 'Tạo Nguyên liệu thành công',
            life: 3000
        })
    router.push('/ingredient')
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Lỗi',
            detail: error.response?.data?.message || 'Có lỗi xảy ra',
            life: 3000
        })
    }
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
                <div class="flex items-center gap-4">

                    <button
                        @click="router.push('/ingredient')"
                        type="button"
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 flex items-center justify-center shadow-lg"
                    >
                        <i class="pi pi-arrow-left text-gray-700 dark:text-gray-200 text-lg"></i>
                    </button>

                    <div class="flex items-center gap-3 flex-1">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg"
                        >
                            <i class="pi pi-box text-white text-xl"></i>
                        </div>

                        <div>
                            <h1
                                class="font-bold text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent"
                            >
                                Tạo nguyên liệu mới
                            </h1>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Thêm thông tin nguyên liệu mới vào hệ thống
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Form Card -->
                <div class="lg:col-span-2">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                    >

                        <!-- Card Header -->
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center"
                                >
                                    <i class="pi pi-file-edit text-indigo-600 dark:text-indigo-400"></i>
                                </div>

                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Thông tin nguyên liệu
                                    </h2>

                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Điền thông tin nguyên liệu bên dưới
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <div class="p-8">
                            <div class="space-y-8">

                                <!-- Tên nguyên liệu -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        <div
                                            class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center"
                                        >
                                            <i class="pi pi-tag text-emerald-600 dark:text-emerald-400 text-xs"></i>
                                        </div>

                                        <span>Tên nguyên liệu</span>
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <InputText
                                        v-model="name"
                                        placeholder="Nhập tên nguyên liệu"
                                        class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 dark:focus:!border-indigo-400 !shadow-sm"
                                    />
                                </div>

                                <!-- Đơn vị tính -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        <div
                                            class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center"
                                        >
                                            <i class="pi pi-sliders-h text-green-600 dark:text-green-400 text-xs"></i>
                                        </div>

                                        <span>Đơn vị tính</span>
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <InputText
                                        v-model="unit"
                                        placeholder="Ví dụ: kg, gam, bó, gói..."
                                        class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 dark:focus:!border-indigo-400 !shadow-sm"
                                    />
                                </div>

                                <!-- Action Buttons -->
                                <div
                                    class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700"
                                >
                                    <Button
                                        label="Hủy bỏ"
                                        icon="pi pi-times"
                                        severity="secondary"
                                        outlined
                                        @click="router.push('/ingredient')"
                                        class="!px-6 !py-3 !rounded-xl"
                                    />

                                    <Button
                                        @click="handleCreate"
                                        label="Tạo nguyên liệu"
                                        icon="pi pi-check"
                                        class="!px-6 !py-3 !rounded-xl !bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 !border-0"
                                    />
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">

                    <!-- Help Card -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                    >
                        <div
                            class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-b border-blue-200 dark:border-blue-800"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-blue-500 dark:bg-blue-600 flex items-center justify-center shadow-md"
                                >
                                    <i class="pi pi-info-circle text-white"></i>
                                </div>

                                <h3 class="font-semibold text-blue-900 dark:text-blue-300">
                                    Hướng dẫn
                                </h3>
                            </div>
                        </div>

                        <div class="p-6">
                            <ul class="space-y-4">

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i class="pi pi-check text-indigo-600 dark:text-indigo-400 text-xs"></i>
                                    </div>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Nhập đầy đủ tên nguyên liệu có dấu
                                        <span class="text-red-500 font-semibold">*</span>
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i class="pi pi-check text-green-600 dark:text-green-400 text-xs"></i>
                                    </div>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Nhập đơn vị tính rõ ràng như kg, gam, bó, gói.
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i class="pi pi-check text-purple-600 dark:text-purple-400 text-xs"></i>
                                    </div>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Sử dụng đơn vị tính thống nhất khi khai báo định lượng món ăn.
                                    </span>
                                </li>

                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>
