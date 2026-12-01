<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    reviews: Array,
});

const editingId = ref(null);
const showModal = ref(false);

const form = useForm({
    author_name: '',
    review_date: '',
    rating: 5,
    quote: '',
    sort_order: 1,
    is_published: true,
});

const openCreate = () => {
    editingId.value = null;
    form.reset();
    form.rating = 5;
    form.sort_order = 1;
    form.is_published = true;
    showModal.value = true;
};

const openEdit = (review) => {
    editingId.value = review.id;
    form.author_name = review.author_name;
    form.review_date = review.review_date;
    form.rating = review.rating;
    form.quote = review.quote;
    form.sort_order = review.sort_order;
    form.is_published = Boolean(review.is_published);
    showModal.value = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/reviews/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    } else {
        form.post('/admin/reviews', {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    }
};

const removeReview = (review) => {
    if (!confirm(`Xóa đánh giá của "${review.author_name}"?`)) return;
    router.delete(`/admin/reviews/${review.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Đánh giá khách hàng" />

    <AdminLayout title="Quản lý Đánh giá khách hàng">
        <div class="flex items-center justify-between mb-5">
            <p class="text-sm text-[#62534d]">Các đánh giá hiển thị trong slider ở trang chủ (UI giới hạn tối đa 4 chấm).</p>
            <button
                type="button"
                @click="openCreate"
                class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
                + Thêm đánh giá
            </button>
        </div>

        <div class="space-y-4">
            <div
                v-for="review in reviews"
                :key="review.id"
                class="rounded-2xl bg-white border border-[#b88940]/40 border-l-4 border-l-[#b52025] p-5"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#b52025] text-white font-bold flex items-center justify-center">
                            {{ review.author_name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <div class="font-bold text-[#3a312e]">{{ review.author_name }}</div>
                            <div class="text-xs text-[#62534d]">{{ review.review_date }} · {{ '★'.repeat(review.rating) }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-xs">
                        <span
                            :class="[
                                'rounded-full px-2.5 py-0.5 font-semibold',
                                review.is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600',
                            ]"
                        >
                            {{ review.is_published ? 'Đang hiện' : 'Đang ẩn' }}
                        </span>
                        <span class="text-[#62534d]">Thứ tự: {{ review.sort_order }}</span>
                        <button type="button" @click="openEdit(review)" class="font-semibold text-[#3a312e] hover:text-[#b52025] cursor-pointer">Sửa</button>
                        <button type="button" @click="removeReview(review)" class="font-semibold text-[#b52025] hover:underline cursor-pointer">Xóa</button>
                    </div>
                </div>
                <p class="text-sm text-[#3a312e] italic">{{ review.quote }}</p>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-[#b88940]/50 w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">{{ editingId ? 'Chỉnh sửa đánh giá' : 'Thêm đánh giá mới' }}</h3>
                    <button type="button" @click="showModal = false" class="text-stone-400 hover:text-black cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Tên khách hàng</label>
                            <input v-model="form.author_name" type="text" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Tháng, năm</label>
                            <input v-model="form.review_date" type="text" required placeholder="November, 2026" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Nội dung đánh giá</label>
                        <textarea v-model="form.quote" rows="4" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                    </div>

                    <div class="grid grid-cols-3 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Số sao (1–5)</label>
                            <select v-model.number="form.rating" class="w-full rounded-xl border border-[#b88940]/50 px-3 py-1.5 text-sm bg-white">
                                <option v-for="n in [5, 4, 3, 2, 1]" :key="n" :value="n">{{ n }} sao</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Thứ tự</label>
                            <input v-model.number="form.sort_order" type="number" min="0" class="w-full rounded-xl border border-[#b88940]/50 px-3 py-1.5 text-sm" />
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium pt-4 cursor-pointer">
                            <input v-model="form.is_published" type="checkbox" class="accent-[#b52025]" />
                            Hiển thị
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

