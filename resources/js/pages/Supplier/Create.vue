<script setup>
import { onMounted, ref } from "vue";
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
import { useRouter } from "vue-router";
import { getAllWards } from "../../../services/userService";
import { useToast } from "primevue/usetoast";
import MultiSelect from "primevue/multiselect";
import { getIngredient } from "../../../services/ingredientService";
import AutoComplete from "primevue/autocomplete";
import { createSupplier, searchSupplier } from "../../../services/supplierService";

const router = useRouter()
const loading = ref(false)
const toast = useToast()
const listWard = ref([])
const listIngredient = ref([])
const filteredSuppliers = ref([])

const supplier = ref({
    name: "",
    phone: "",
    street: "",
    ward: null,
    ingredient_ids: [],
});

const onSupplierSelect = (event) => {
    const selectedSupplier = event.value;

    supplier.value.name = selectedSupplier.name;
    supplier.value.phone = selectedSupplier.phone;
    supplier.value.street = selectedSupplier.street;
    supplier.value.ward = selectedSupplier.ward;
};

onMounted( async () => {
    await loadWards(),
    await loadIngredient()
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

const handleSummit = async () =>{
    loading.value = true
    try {
        await createSupplier(supplier.value)
        toast.add({
            severity: 'success',
            summary: 'Thành công',
            detail: 'Tạo nhà cung cấp thành công',
            life: 3000
        })
        router.push('/supplier')
    } catch (error) {
        console.log(error);
        
        toast.add({
            severity: 'error',
            summary: 'Lỗi',
            detail: error.response?.data?.message || 'Có lỗi xảy ra',
            life: 3000
        })
    }
}

const searchSuppliers = async (event) => {
    const query = event.query.trim();

    if (query.length >= 2) {
        try {
            const response = await searchSupplier(query);
            filteredSuppliers.value = response.data?.data?.items?.slice(0, 10) || [];
        } catch (error) {
            console.error("Lỗi tìm kiếm nhà cung cấp:", error);
            filteredSuppliers.value = [];
        }
    } else {
        filteredSuppliers.value = [];
    }
};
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
                        type="button"
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-600 dark:hover:to-gray-500 flex items-center justify-center shadow-lg transition-all duration-200 hover:scale-105"
                        aria-label="Quay lại"
                        @click="router.push('/supplier')"
                    >
                        <i
                            class="pi pi-arrow-left text-gray-700 dark:text-gray-200 text-lg"
                        ></i>
                    </button>

                    <div class="flex items-center gap-3 flex-1">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg"
                        >
                            <i class="pi pi-building text-white text-xl"></i>
                        </div>
                        <div>
                            <h1
                                class="font-bold text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent"
                            >
                                Tạo Nhà cung cấp Mới
                            </h1>
                            <p
                                class="text-sm text-gray-500 dark:text-gray-400 mt-1"
                            >
                                Nhập thông tin nhà cung cấp mới vào hệ thống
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
                        <div
                            class="p-6 border-b border-gray-200 dark:border-gray-700"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center"
                                >
                                    <i
                                        class="pi pi-file-edit text-indigo-600 dark:text-indigo-400"
                                    ></i>
                                </div>
                                <div>
                                    <h2
                                        class="text-lg font-semibold text-gray-900 dark:text-white"
                                    >
                                        Thông tin Nhà cung cấp
                                    </h2>
                                    <p
                                        class="text-sm text-gray-500 dark:text-gray-400"
                                    >
                                        Điền đầy đủ thông tin bên dưới
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <div class="p-8">
                            <div class="space-y-8">
                                <!-- Grid 2 hàng, 2 cột -->
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-6"
                                >
                                    <!-- Tên nhà cung cấp -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center"
                                            >
                                                <i
                                                    class="pi pi-building text-emerald-600 dark:text-emerald-400 text-xs"
                                                ></i>
                                            </div>
                                            <span>Tên nhà cung cấp</span>
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <InputText
                                            v-model="supplier.name"
                                            placeholder="Nhập tên nhà cung cấp"
                                            class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 dark:focus:!border-indigo-400 !shadow-sm"
                                        />
                                    </div>

                                    <!-- Số điện thoại -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center"
                                            >
                                                <i
                                                    class="pi pi-phone text-green-600 dark:text-green-400 text-xs"
                                                ></i>
                                            </div>
                                            <span>Số điện thoại</span>
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <AutoComplete
                                            v-model="supplier.phone"
                                            :suggestions="filteredSuppliers"
                                            optionLabel="phone"
                                            @complete="searchSuppliers"
                                            @item-select="onSupplierSelect"
                                            placeholder="Nhập số điện thoại nhà cung cấp"
                                            class="w-full"
                                            inputClass="w-full"
                                        >
                                            <template #option="{ option }">
                                                <div class="flex flex-col">
                                                    <span class="font-bold">{{ option.name }}</span>
                                                    <span>{{ option.phone }}</span>
                                                    <small>{{ option.address }}</small>
                                                </div>
                                            </template>
                                        </AutoComplete>
                                    </div>

                                    <!-- Đường -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center"
                                            >
                                                <i
                                                    class="pi pi-map-marker text-orange-600 dark:text-orange-400 text-xs"
                                                ></i>
                                            </div>
                                            <span>Đường</span>
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <InputText
                                            v-model="supplier.street"
                                            placeholder="Nhập tên đường"
                                            class="w-full !py-3 !px-4 !rounded-xl !border-2 !border-gray-200 dark:!border-gray-600 focus:!border-indigo-500 dark:focus:!border-indigo-400 !shadow-sm"
                                        />
                                    </div>

                                    <!-- Xã / Phường -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                        >
                                            <div
                                                class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center"
                                            >
                                                <i
                                                    class="pi pi-map text-blue-600 dark:text-blue-400 text-xs"
                                                ></i>
                                            </div>
                                            <span>Xã / Phường</span>
                                            <span class="text-red-500">*</span>
                                        </label>

                                        <Dropdown
                                            v-model="supplier.ward"
                                            :options="listWard"
                                            placeholder="Chọn xã / phường"
                                            class="w-full custom-dropdown"
                                            option-label="label"
                                            option-value="id"
                                        />
                                    </div>
                                </div>

                                <!-- Nguyên liệu cung cấp -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        <div
                                            class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center"
                                        >
                                            <i
                                                class="pi pi-box text-purple-600 dark:text-purple-400 text-xs"
                                            ></i>
                                        </div>

                                        <span>Nguyên liệu cung cấp</span>
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <MultiSelect
                                        v-model="supplier.ingredient_ids"
                                        :options="listIngredient"
                                        optionLabel="name"
                                        optionValue="id"
                                        placeholder="Chọn nguyên liệu"
                                        display="chip"
                                        :filter="true"
                                        filterPlaceholder="Tìm kiếm nguyên liệu..."
                                        class="w-full custom-multiselect"
                                    />
                                </div>

                                <!-- Action Buttons -->
                                <div
                                    class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700"
                                >
                                    <button
                                        type="button"
                                        @click="router.push('/supplier')"
                                        class="px-6 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 shadow-sm hover:shadow-md"
                                    >
                                        <i class="pi pi-times mr-2"></i>
                                        Hủy bỏ
                                    </button>

                                    <button
                                        @click="handleSummit"
                                        type="button"
                                        class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-xl hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl"
                                    >
                                        <i class="pi pi-check mr-2"></i>
                                        Tạo Nhà cung cấp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Sidebar -->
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
                                <h3
                                    class="font-semibold text-blue-900 dark:text-blue-300"
                                >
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
                                        <i
                                            class="pi pi-check text-indigo-600 dark:text-indigo-400 text-xs"
                                        ></i>
                                    </div>
                                    <span
                                        class="text-sm text-gray-700 dark:text-gray-300"
                                    >
                                        Nhập đầy đủ thông tin có dấu
                                        <span class="text-red-500 font-semibold"
                                            >*</span
                                        >
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i
                                            class="pi pi-check text-green-600 dark:text-green-400 text-xs"
                                        ></i>
                                    </div>
                                    <span
                                        class="text-sm text-gray-700 dark:text-gray-300"
                                    >
                                        Số điện thoại phải đủ
                                        <span class="font-semibold"
                                            >10 chữ số</span
                                        >
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i
                                            class="pi pi-check text-purple-600 dark:text-purple-400 text-xs"
                                        ></i>
                                    </div>
                                    <span
                                        class="text-sm text-gray-700 dark:text-gray-300"
                                    >
                                        Nhập chính xác thông tin liên hệ của nhà
                                        cung cấp
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i
                                            class="pi pi-check text-orange-600 dark:text-orange-400 text-xs"
                                        ></i>
                                    </div>
                                    <span
                                        class="text-sm text-gray-700 dark:text-gray-300"
                                    >
                                        Địa chỉ bao gồm tên đường và xã/phường
                                    </span>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5"
                                    >
                                        <i
                                            class="pi pi-check text-purple-600 dark:text-purple-400 text-xs"
                                        ></i>
                                    </div>

                                    <span class="text-sm text-gray-700 dark:text-gray-300">
                                        Chọn các nguyên liệu mà nhà cung cấp có thể cung cấp.
                                        Có thể chọn nhiều nguyên liệu cùng lúc.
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
