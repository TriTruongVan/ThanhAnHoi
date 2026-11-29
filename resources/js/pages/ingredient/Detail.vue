
<script setup lang="ts">
import InputText from 'primevue/inputtext';
import { useToast } from 'primevue/usetoast';
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getIngredientById, update } from '../../../services/ingredientService';

const router = useRouter();
const toast = useToast();
const loading = ref(false);
const route = useRoute()

const ingredient = ref({
    name: '',
    unit: '',
});

onMounted( async () => {
    await loadIngredient()
})

const handleSubmit = async () => {
    loading.value = true
    try {
        await update(route.params.id, ingredient.value)
        toast.add({
            severity: 'success',
            summary: 'Thành công',
            detail: 'Cập nhật nguyên liệu thành công',
            life: 3000
        })
        router.push('/ingredient')
    } catch (error: any) {
        toast.add({
        severity: 'error',
        summary: 'Error',
        detail: 'Cập nhật thất bại',
        life: 3000
        })
    } finally {
        loading.value = false
    }
}

const loadIngredient = async () => {
    loading.value = true
    try {
        const response = await getIngredientById(route.params.id)
        ingredient.value = response.data.data || ingredient.value
        if (!ingredient.value) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Không tìm thấy nhân viên',
            life: 3000
        })
        router.push('/ingredient')
        }
    } catch (error:any) {
        console.log('Lỗi cập nhật:', error.response?.data);
        toast.add({
        severity: 'error',
        summary: 'Error',
        detail: 'Tải thông tin nhân viên thất bại',
        life: 3000
        })
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-slate-900 p-6">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 mb-6">
                <div class="flex items-center gap-4">
                    <button
                        @click="router.push('/ingredient')"
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 hover:from-gray-200 hover:to-gray-300 flex items-center justify-center shadow-lg transition-all duration-200 hover:scale-105"
                        aria-label="Quay lại"
                    >
                        <i class="pi pi-arrow-left text-gray-700 dark:text-gray-200 text-lg"></i>
                    </button>

                    <div class="flex items-center gap-3 flex-1">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg">
                            <i class="pi pi-box text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                Cập nhật nguyên liệu
                            </h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Chỉnh sửa thông tin nguyên liệu trong hệ thống
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Form Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden sticky top-6">

                        <!-- Card Header -->
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                    <i class="pi pi-file-edit text-indigo-600 dark:text-indigo-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Thông tin nguyên liệu
                                    </h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Chỉnh sửa các thông tin bên dưới
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <form @submit.prevent="handleSubmit" class="p-8">
                            <div class="space-y-8">

                                <!-- Tên nguyên liệu -->
                                <div class="space-y-2">
                                    <label for="name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                            <i class="pi pi-box text-emerald-600 dark:text-emerald-400 text-xs"></i>
                                        </div>
                                        <span>Tên nguyên liệu</span>
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <InputText
                                        v-model="ingredient.name"
                                        id="name"
                                        type="text"
                                        placeholder="Nhập tên nguyên liệu"
                                        class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 !shadow-sm"
                                    />
                                </div>

                                <!-- Đơn vị -->
                                <div class="space-y-2">
                                    <label for="unit" class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                                            <i class="pi pi-calculator text-orange-600 dark:text-orange-400 text-xs"></i>
                                        </div>
                                        <span>Đơn vị tính</span>
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <InputText
                                        v-model="ingredient.unit"
                                        id="unit"
                                        type="text"
                                        placeholder="Ví dụ: kg, gói, lít..."
                                        class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 !shadow-sm"
                                    />
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <button
                                        type="button"
                                        @click="router.push('/ingredient')"
                                        class="px-6 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm"
                                    >
                                        <i class="pi pi-times mr-2"></i>
                                        Hủy bỏ
                                    </button>

                                    <button
                                        type="submit"
                                        class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-xl hover:opacity-90 transition-all duration-200 shadow-lg"
                                    >
                                        <i class="pi pi-check mr-2"></i>
                                        Cập nhật nguyên liệu
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Sidebar -->
                <div class="lg:col-span-1 space-y-6">

                    <!-- Help Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-b border-blue-200 dark:border-blue-800">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center shadow-md">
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
                                    <i class="pi pi-check text-indigo-600 mt-1"></i>
                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Kiểm tra lại tên nguyên liệu trước khi cập nhật
                                    </span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check text-green-600 mt-1"></i>
                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Nhập đơn vị tính chính xác
                                    </span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check text-orange-600 mt-1"></i>
                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Các trường có dấu * là bắt buộc
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Current Info Card -->
                    <div class="bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 rounded-2xl shadow-xl p-6 text-white">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center">
                                <i class="pi pi-box text-white"></i>
                            </div>
                            <h3 class="font-semibold">Thông tin hiện tại</h3>
                        </div>

                        <div class="space-y-3">
                            <div class="p-3 bg-white/10 rounded-lg">
                                <div class="text-xs opacity-80 mb-1">Tên nguyên liệu</div>
                                <div class="font-semibold truncate">
                                    {{ ingredient.name || '-' }}
                                </div>
                            </div>

                            <div class="p-3 bg-white/10 rounded-lg">
                                <div class="text-xs opacity-80 mb-1">Đơn vị tính</div>
                                <div class="font-semibold">
                                    {{ ingredient.unit || '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>
