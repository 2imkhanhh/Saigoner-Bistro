<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    traits: Array,
});

const editingId = ref(null);
const showModal = ref(false);

const form = useForm({
    number_label: '01',
    title: '',
    description: '',
    sort_order: 1,
    is_active: true,
});

const openCreate = () => {
    editingId.value = null;
    form.reset();
    form.number_label = '01';
    form.sort_order = 1;
    form.is_active = true;
    showModal.value = true;
};

const openEdit = (trait) => {
    editingId.value = trait.id;
    form.number_label = trait.number_label;
    form.title = trait.title;
    form.description = trait.description;
    form.sort_order = trait.sort_order;
    form.is_active = Boolean(trait.is_active);
    showModal.value = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/traits/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    } else {
        form.post('/admin/traits', {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    }
};

const removeTrait = (trait) => {
    if (!confirm(`Xóa thẻ "${trait.title}"?`)) return;
    router.delete(`/admin/traits/${trait.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Đặc trưng Sài Gòn" />

    <AdminLayout title="Quản lý thẻ Đặc trưng (En Saigoner helt ind til hjertet!)">
        <div class="flex items-center justify-between mb-5">
            <p class="text-sm text-[#62534d]">Các thẻ nội dung đánh số hiển thị trên nền tối ở trang chủ.</p>
            <button
                type="button"
                @click="openCreate"
                class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
                + Thêm thẻ mới
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div
                v-for="trait in traits"
                :key="trait.id"
                class="rounded-2xl bg-white border border-[#b88940]/40 p-5 flex flex-col justify-between gap-3"
            >
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-[#b52025] text-[#ffebcc] text-xs font-bold inline-flex items-center justify-center">
                                {{ trait.number_label }}
                            </span>
                            <h3 class="font-bold text-[#3a312e]">{{ trait.title }}</h3>
                        </div>
                        <span
                            :class="[
                                'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                trait.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600',
                            ]"
                        >
                            {{ trait.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                        </span>
                    </div>
                    <p class="text-sm text-[#62534d]">{{ trait.description }}</p>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-[#b88940]/20 text-xs">
                    <span class="text-[#62534d]">Thứ tự: {{ trait.sort_order }}</span>
                    <div class="space-x-3">
                        <button type="button" @click="openEdit(trait)" class="font-semibold text-[#3a312e] hover:text-[#b52025] cursor-pointer">Sửa</button>
                        <button type="button" @click="removeTrait(trait)" class="font-semibold text-[#b52025] hover:underline cursor-pointer">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-[#b88940]/50 w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">{{ editingId ? 'Chỉnh sửa thẻ' : 'Thêm thẻ đặc trưng' }}</h3>
                    <button type="button" @click="showModal = false" class="text-stone-400 hover:text-black cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Số hiển thị</label>
                            <input v-model="form.number_label" type="text" required maxlength="10" placeholder="01" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Tiêu đề</label>
                            <input v-model="form.title" type="text" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Mô tả</label>
                        <textarea v-model="form.description" rows="3" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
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

