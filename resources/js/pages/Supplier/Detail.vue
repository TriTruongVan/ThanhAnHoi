
<script setup lang="ts">
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
import MultiSelect from "primevue/multiselect";
import AutoComplete from "primevue/autocomplete";
import { onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { getIngredient } from "../../../services/ingredientService";
import { getAllWards } from "../../../services/userService";
import { getSupplierById, update } from "../../../services/supplierService";
import { useRoute, useRouter } from 'vue-router';
import type { Ingredient } from "../../../types/ingredient";

const listWard = ref([])
const listIngredient = ref<Ingredient[]>([])
const loading = ref(false)
const router = useRouter()
const toast = useToast()
const route = useRoute()

const supplier = ref({
    name: "",
    phone: "",
    street: "",
    ward: null,
    ingredient_ids: [],
});

onMounted( async () => {
    await loadWards(),
    await loadIngredient()
    await loadSupplier()
})

const loadWards = async () =>{
    loading.value = true
    try {
        const respList = await getAllWards()
        listWard.value = respList.data.data.wards
        if (!listWard.value) {
            toast.add({
                severity: 'error',
                summary: 'Thành công',
                detail: 'Cập nhật thành công',
                life: 3000
            })
            return
        }
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Lỗi',
            detail: 'Cập nhật địa chỉ thất bại',
            life: 3000
        })
    }
}

const loadIngredient = async () =>{
    loading.value = true
    try {
        const respListIngredient = await getIngredient()
        listIngredient.value = respListIngredient.data.data.data
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Lỗi',
            detail: 'Cập nhật địa chỉ thất bại',
            life: 3000
        })
    }
}

const searchIngredient = async (event: any) => {
    try {
        const keyword = event.value;

        const response = await getIngredient(
            1,
            20,
            'created_at',
            'desc',
            keyword
        );

        const ingredients = response.data.data.data;

        // Giữ lại nguyên liệu đã chọn để không mất chip
        const selectedIngredients = listIngredient.value.filter(
            (item) => supplier.value.ingredient_ids.includes(item.id)
        );

        // Kết hợp nguyên liệu đã chọn và kết quả tìm kiếm
        listIngredient.value = [
            ...selectedIngredients,
            ...ingredients.filter(
                (item: Ingredient) =>
                    !selectedIngredients.some(
                        (selected) => selected.id === item.id
                    )
            )
        ];
    } catch (error) {
        console.log('Lỗi tìm kiếm nguyên liệu:', error);
    }
};

const loadSupplier = async () => {
    loading.value = true

    try {
        const response = await getSupplierById(route.params.id)
        const data = response.data.data

        // Lấy ID nguyên liệu của nhà cung cấp
        const ingredientIds = data.ingredients.map(
            (item: any) => item.id
        )

        // Bổ sung nguyên liệu chưa có trong danh sách options
        const missingIngredients = data.ingredients.filter(
            (ingredient: any) =>
                !listIngredient.value.some(
                    (item: any) => item.id === ingredient.id
                )
        )

        listIngredient.value = [
            ...listIngredient.value,
            ...missingIngredients
        ]

        // Gán thông tin nhà cung cấp
        supplier.value = {
            name: data.name,
            phone: data.phone,
            street: data.street,
            ward: data.ward,
            ingredient_ids: ingredientIds
        }

    } catch (error: any) {
        console.log(error.response?.data)

        toast.add({
            severity: 'error',
            summary: 'Lỗi',
            detail: 'Tải thông tin nhà cung cấp thất bại',
            life: 3000
        })
    } finally {
        loading.value = false
    }
}

const handleSubmit = async () => {
    loading.value = true
    try {
        await update(route.params.id, supplier.value)
        toast.add({
            severity: 'success',
            summary: 'Thành công',
            detail: 'Cập nhật nguyên liệu thành công',
            life: 3000
        })
        router.push('/supplier')
    } catch (error: any) {
        console.log("hehehe",error.response?.data);
        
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
</script>


<template>
    <div
        class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-slate-900 p-6"
    >
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 mb-6"
            >
                <div class="flex items-center gap-4">
                    <button
                        @click="router.push('/supplier')"
                        type="button"
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 hover:from-gray-200 hover:to-gray-300 flex items-center justify-center shadow-lg"
                    >
                        <i class="pi pi-arrow-left text-gray-700 dark:text-gray-200 text-lg"></i>
                    </button>

                    <div class="flex items-center gap-3 flex-1">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg"
                        >
                            <i class="pi pi-building text-white text-xl"></i>
                        </div>

                        <div>
                            <h1
                                class="font-bold text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent"
                            >
                                Cập nhật Nhà cung cấp
                            </h1>

                            <p class="text-sm text-gray-500 mt-1">
                                Chỉnh sửa thông tin nhà cung cấp trong hệ thống
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form -->
                <div class="lg:col-span-2">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                    >
                        <!-- Card Header -->
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center"
                                >
                                    <i class="pi pi-file-edit text-indigo-600"></i>
                                </div>

                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Thông tin Nhà cung cấp
                                    </h2>

                                    <p class="text-sm text-gray-500">
                                        Chỉnh sửa thông tin bên dưới
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <form @submit.prevent="handleSubmit" class="p-8">
                            <div class="space-y-8">
                                <!-- Basic Information -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Name -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center"
                                            >
                                                <i class="pi pi-building text-emerald-600 text-xs"></i>
                                            </div>

                                            Tên nhà cung cấp
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <InputText
                                            v-model="supplier.name"
                                            placeholder="Nhập tên nhà cung cấp"
                                            class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600"
                                        />
                                    </div>

                                    <!-- Phone -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center"
                                            >
                                                <i class="pi pi-phone text-green-600 text-xs"></i>
                                            </div>

                                            Số điện thoại
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <AutoComplete
                                            v-model="supplier.phone"
                                            placeholder="Nhập số điện thoại nhà cung cấp"
                                            class="w-full"
                                            inputClass="w-full"
                                        />
                                    </div>

                                    <!-- Street -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center"
                                            >
                                                <i class="pi pi-map-marker text-orange-600 text-xs"></i>
                                            </div>

                                            Đường
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <InputText
                                            v-model="supplier.street"
                                            placeholder="Nhập tên đường"
                                            class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600"
                                        />
                                    </div>

                                    <!-- Ward -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center"
                                            >
                                                <i class="pi pi-map text-blue-600 text-xs"></i>
                                            </div>

                                            Xã / Phường
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <Dropdown
                                            v-model="supplier.ward"
                                            placeholder="Chọn xã / phường"
                                            class="w-full custom-dropdown"
                                            :options="listWard"
                                            option-label="label"
                                            option-value="id"
                                        />
                                    </div>
                                </div>

                                <!-- Ingredients -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        <div
                                            class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center"
                                        >
                                            <i class="pi pi-box text-purple-600 text-xs"></i>
                                        </div>

                                        Nguyên liệu cung cấp
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <MultiSelect
                                        v-model="supplier.ingredient_ids"
                                        placeholder="Chọn nguyên liệu"
                                        display="chip"
                                        filter
                                        @filter="searchIngredient"
                                        filterPlaceholder="Tìm kiếm nguyên liệu..."
                                        class="w-full custom-multiselect"
                                        :options="listIngredient"
                                        optionLabel="name"
                                        optionValue="id"
                                    />
                                </div>

                                <!-- Action Buttons -->
                                <div
                                    class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700"
                                >
                                    <button
                                        @click="router.push('/supplier')"
                                        type="button"
                                        class="px-6 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-all shadow-sm"
                                    >
                                        <i class="pi pi-times mr-2"></i>
                                        Hủy bỏ
                                    </button>

                                    <button
                                        type="submit"
                                        class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-xl hover:opacity-90 transition-all shadow-lg"
                                    >
                                        <i class="pi pi-check mr-2"></i>
                                        Lưu thay đổi
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                    >
                        <div
                            class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-b border-blue-200 dark:border-blue-800"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center shadow-md"
                                >
                                    <i class="pi pi-info-circle text-white"></i>
                                </div>

                                <h3 class="font-semibold text-blue-900 dark:text-blue-300">
                                    Hướng dẫn cập nhật
                                </h3>
                            </div>
                        </div>

                        <div class="p-6">
                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check-circle text-indigo-600 mt-1"></i>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Kiểm tra thông tin nhà cung cấp trước khi lưu.
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check-circle text-green-600 mt-1"></i>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Số điện thoại phải chính xác và đủ 10 chữ số.
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check-circle text-purple-600 mt-1"></i>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Kiểm tra lại địa chỉ nhà cung cấp.
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check-circle text-orange-600 mt-1"></i>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Có thể thêm hoặc bỏ nguyên liệu đang cung cấp.
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <i class="pi pi-check-circle text-indigo-600 mt-1"></i>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Nhấn Lưu thay đổi sau khi hoàn tất chỉnh sửa.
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

<style scoped>
.custom-dropdown :deep(.p-dropdown) {
    @apply !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 !shadow-sm;
}

.custom-dropdown :deep(.p-dropdown:focus) {
    @apply !border-indigo-500 dark:!border-indigo-400;
}

.custom-dropdown :deep(.p-dropdown-trigger) {
    @apply !w-10;
}
</style>
