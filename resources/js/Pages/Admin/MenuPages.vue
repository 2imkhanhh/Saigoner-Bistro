<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    menuPages: Array,
});

const editingItem = ref(null);
const showModal = ref(false);
const previewUrl = ref('');

const form = useForm({
    title: '',
    image: null,
    sort_order: 1,
    is_active: true,
});

const openCreate = () => {
    editingItem.value = null;
    previewUrl.value = '';
    form.reset();
    form.sort_order = 1;
    form.is_active = true;
    showModal.value = true;
};

const openEdit = (item) => {
    editingItem.value = item;
    previewUrl.value = '/' + item.image_path;
    form.title = item.title;
    form.image = null;
    form.sort_order = item.sort_order;
    form.is_active = Boolean(item.is_active);
    showModal.value = true;
};

const onFileChange = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    form.image = file;
    previewUrl.value = URL.createObjectURL(file);
};

const submit = () => {
    const url = editingItem.value ? `/admin/menu-pages/${editingItem.value.id}` : '/admin/menu-pages';
    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => (showModal.value = false),
    });
};

const removePage = (item) => {
    if (!confirm(`Xóa "${item.title}"?`)) return;
    router.delete(`/admin/menu-pages/${item.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Trang ảnh Menukort" />

    <AdminLayout title="Quản lý các trang ảnh Menukort (/menu)">
        <div class="flex items-center justify-between mb-5">
            <p class="text-sm text-[#62534d]">Upload, thay thế hoặc sắp xếp thứ tự các trang thực đơn.</p>
            <button
                type="button"
                @click="openCreate"
                class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
                + Thêm trang thực đơn
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="item in menuPages"
                :key="item.id"
                class="rounded-2xl bg-white border border-[#b88940]/40 overflow-hidden flex flex-col"
            >
                <div class="relative aspect-[3/4] bg-[#faf6f0] border-b border-[#b88940]/25">
                    <img :src="'/' + item.image_path" :alt="item.title" class="w-full h-full object-contain p-2" />
                    <span class="absolute top-3 left-3 rounded-full bg-[#3a312e] text-[#ffebcc] text-xs font-semibold px-2.5 py-1">
                        Thứ tự: {{ item.sort_order }}
                    </span>
                    <span
                        :class="[
                            'absolute top-3 right-3 rounded-full text-xs font-semibold px-2.5 py-1',
                            item.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600',
                        ]"
                    >
                        {{ item.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                    </span>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div class="font-semibold text-sm text-[#3a312e]">{{ item.title }}</div>
                    <div class="flex items-center justify-between pt-2 border-t border-[#b88940]/20">
                        <button type="button" @click="openEdit(item)" class="text-xs font-semibold text-[#3a312e] hover:text-[#b52025] cursor-pointer">
                            Sửa / Đổi ảnh
                        </button>
                        <button type="button" @click="removePage(item)" class="text-xs font-semibold text-[#b52025] hover:underline cursor-pointer">
                            Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-[#b88940]/50 w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">{{ editingItem ? 'Cập nhật trang thực đơn' : 'Thêm trang thực đơn' }}</h3>
                    <button type="button" @click="showModal = false" class="text-stone-400 hover:text-black cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Tiêu đề trang</label>
                        <input v-model="form.title" type="text" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        <p v-if="form.errors.title" class="text-xs text-[#b52025] mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">
                            Ảnh trang thực đơn {{ editingItem ? '(chọn file mới nếu muốn thay)' : '*' }}
                        </label>
                        <img v-if="previewUrl" :src="previewUrl" alt="Preview" class="h-44 w-auto object-contain rounded-lg border border-[#b88940]/30 mb-2 bg-[#faf6f0] p-1" />
                        <input
                            type="file"
                            accept="image/*"
                            :required="!editingItem"
                            @change="onFileChange"
                            class="text-xs file:mr-3 file:rounded-full file:border-0 file:bg-[#3a312e] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white cursor-pointer"
                        />
                        <p v-if="form.errors.image" class="text-xs text-[#b52025] mt-1">{{ form.errors.image }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Thứ tự</label>
                            <input v-model.number="form.sort_order" type="number" min="0" class="w-full rounded-xl border border-[#b88940]/50 px-3 py-1.5 text-sm" />
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium pt-4 cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="accent-[#b52025]" />
                            Hiển thị trên web
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showModal = false" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium cursor-pointer">Hủy</button>
                        <button type="submit" :disabled="form.processing" class="rounded-full bg-[#b52025] text-white px-5 py-2 text-sm font-semibold cursor-pointer">
                            {{ form.processing ? 'Đang lưu...' : 'Lưu' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

