<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    images: Array,
});

const groupLabels = {
    home_about: 'Trang chủ — Ảnh phần Om os',
    home_kitchen: 'Trang chủ — Ảnh cạnh Udpluk fra køkkenet',
    menu_gallery: 'Trang Menu — Thư viện món & không gian',
};

const activeGroup = ref('all');
const editingItem = ref(null);
const showModal = ref(false);
const previewUrl = ref('');

const form = useForm({
    group_key: 'home_about',
    caption: '',
    image: null,
    sort_order: 1,
    is_active: true,
});

const filteredImages = computed(() =>
    activeGroup.value === 'all'
        ? props.images
        : props.images.filter((i) => i.group_key === activeGroup.value)
);

const openCreate = () => {
    editingItem.value = null;
    previewUrl.value = '';
    form.reset();
    form.group_key = activeGroup.value === 'all' ? 'home_about' : activeGroup.value;
    form.sort_order = 1;
    form.is_active = true;
    showModal.value = true;
};

const openEdit = (item) => {
    editingItem.value = item;
    previewUrl.value = '/' + item.image_path;
    form.group_key = item.group_key;
    form.caption = item.caption ?? '';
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
    const url = editingItem.value ? `/admin/gallery/${editingItem.value.id}` : '/admin/gallery';
    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => (showModal.value = false),
    });
};

const removeImage = (item) => {
    if (!confirm('Xóa ảnh này khỏi thư viện?')) return;
    router.delete(`/admin/gallery/${item.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Thư viện ảnh" />

    <AdminLayout title="Quản lý Thư viện ảnh">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="activeGroup = 'all'"
                    :class="[
                        'px-3.5 py-1.5 rounded-full text-xs font-semibold cursor-pointer',
                        activeGroup === 'all' ? 'bg-[#b52025] text-white' : 'bg-white border border-[#b88940]/40',
                    ]"
                >
                    Tất cả ({{ images.length }})
                </button>
                <button
                    v-for="(label, key) in groupLabels"
                    :key="key"
                    type="button"
                    @click="activeGroup = key"
                    :class="[
                        'px-3.5 py-1.5 rounded-full text-xs font-semibold cursor-pointer',
                        activeGroup === key ? 'bg-[#b52025] text-white' : 'bg-white border border-[#b88940]/40',
                    ]"
                >
                    {{ label }}
                </button>
            </div>

            <button
                type="button"
                @click="openCreate"
                class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
                + Thêm ảnh mới
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="item in filteredImages"
                :key="item.id"
                class="rounded-2xl bg-white border border-[#b88940]/40 overflow-hidden flex flex-col"
            >
                <div class="relative aspect-[4/3] bg-[#faf6f0]">
                    <img :src="'/' + item.image_path" :alt="item.caption || 'Gallery'" class="w-full h-full object-cover" />
                    <span class="absolute top-3 left-3 rounded-full bg-[#3a312e]/90 text-[#ffebcc] text-[11px] font-semibold px-2.5 py-0.5">
                        #{{ item.sort_order }}
                    </span>
                    <span
                        :class="[
                            'absolute top-3 right-3 rounded-full text-[11px] font-semibold px-2.5 py-0.5',
                            item.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600',
                        ]"
                    >
                        {{ item.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                    </span>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#b52025]">
                            {{ groupLabels[item.group_key] }}
                        </div>
                        <div class="text-sm font-medium text-[#3a312e] mt-0.5">{{ item.caption || 'Không có chú thích' }}</div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-[#b88940]/20">
                        <button type="button" @click="openEdit(item)" class="text-xs font-semibold text-[#3a312e] hover:text-[#b52025] cursor-pointer">
                            Sửa / Đổi ảnh
                        </button>
                        <button type="button" @click="removeImage(item)" class="text-xs font-semibold text-[#b52025] hover:underline cursor-pointer">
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
                    <h3 class="text-lg font-bold">{{ editingItem ? 'Cập nhật ảnh' : 'Thêm ảnh vào thư viện' }}</h3>
                    <button type="button" @click="showModal = false" class="text-stone-400 hover:text-black cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Vị trí hiển thị</label>
                        <select v-model="form.group_key" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm bg-white">
                            <option v-for="(label, key) in groupLabels" :key="key" :value="key">{{ label }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Chú thích (hiển thị trong Lightbox)</label>
                        <input v-model="form.caption" type="text" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">
                            Chọn ảnh {{ editingItem ? '(để trống nếu giữ ảnh cũ)' : '*' }}
                        </label>
                        <img v-if="previewUrl" :src="previewUrl" alt="Preview" class="h-36 w-auto object-cover rounded-lg border border-[#b88940]/30 mb-2" />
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

