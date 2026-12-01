<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    dishes: Array,
});

const editingId = ref(null);
const showModal = ref(false);

const form = useForm({
    name: '',
    description: '',
    category_tag: '',
    price_text: '',
    show_on_home: true,
    sort_order: 1,
    is_active: true,
});

const openCreate = () => {
    editingId.value = null;
    form.reset();
    form.show_on_home = true;
    form.is_active = true;
    form.sort_order = 1;
    showModal.value = true;
};

const openEdit = (dish) => {
    editingId.value = dish.id;
    form.name = dish.name;
    form.description = dish.description ?? '';
    form.category_tag = dish.category_tag;
    form.price_text = dish.price_text ?? '';
    form.show_on_home = Boolean(dish.show_on_home);
    form.sort_order = dish.sort_order;
    form.is_active = Boolean(dish.is_active);
    showModal.value = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/dishes/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    } else {
        form.post('/admin/dishes', {
            preserveScroll: true,
            onSuccess: () => (showModal.value = false),
        });
    }
};

const removeDish = (dish) => {
    if (!confirm(`Xóa món "${dish.name}"?`)) return;
    router.delete(`/admin/dishes/${dish.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Món ăn nổi bật" />

    <AdminLayout title="Quản lý món ăn nổi bật (Udpluk fra køkkenet)">
        <div class="flex items-center justify-between mb-5">
            <p class="text-sm text-[#62534d]">Các món hiển thị trong khung thực đơn ở trang chủ.</p>
            <button
                type="button"
                @click="openCreate"
                class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
                + Thêm món mới
            </button>
        </div>

        <div class="rounded-2xl bg-white border border-[#b88940]/40 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#fff5e6] border-b border-[#b88940]/30 text-xs uppercase tracking-wider text-[#62534d]">
                        <tr>
                            <th class="px-4 py-3">Thứ tự</th>
                            <th class="px-4 py-3">Tên món</th>
                            <th class="px-4 py-3">Nhãn nhóm</th>
                            <th class="px-4 py-3">Giá</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#b88940]/20">
                        <tr v-for="dish in dishes" :key="dish.id" class="hover:bg-[#faf6f0]">
                            <td class="px-4 py-3 font-semibold">{{ dish.sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#3a312e]">{{ dish.name }}</div>
                                <div class="text-xs text-[#62534d] line-clamp-1">{{ dish.description }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold uppercase text-[#b52025]">{{ dish.category_tag }}</span>
                            </td>
                            <td class="px-4 py-3">{{ dish.price_text || '—' }}</td>
                            <td class="px-4 py-3">
                                <span
                                    :class="[
                                        'inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                        dish.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600',
                                    ]"
                                >
                                    {{ dish.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <button type="button" @click="openEdit(dish)" class="text-xs font-semibold text-[#3a312e] hover:text-[#b52025] cursor-pointer">
                                    Sửa
                                </button>
                                <button type="button" @click="removeDish(dish)" class="text-xs font-semibold text-[#b52025] hover:underline cursor-pointer">
                                    Xóa
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-[#b88940]/50 w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">{{ editingId ? 'Chỉnh sửa món ăn' : 'Thêm món ăn mới' }}</h3>
                    <button type="button" @click="showModal = false" class="text-stone-400 hover:text-black cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Tên món</label>
                        <input v-model="form.name" type="text" required class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        <p v-if="form.errors.name" class="text-xs text-[#b52025] mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Mô tả món</label>
                        <textarea v-model="form.description" rows="2" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Nhãn nhóm (bên phải)</label>
                            <input v-model="form.category_tag" type="text" required placeholder="Snack Plate" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Giá (tùy chọn)</label>
                            <input v-model="form.price_text" type="text" placeholder="145,-" class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-[#62534d] mb-1">Thứ tự</label>
                            <input v-model.number="form.sort_order" type="number" min="0" class="w-full rounded-xl border border-[#b88940]/50 px-3 py-1.5 text-sm" />
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium pt-4 cursor-pointer">
                            <input v-model="form.show_on_home" type="checkbox" class="accent-[#b52025]" />
                            Hiện Trang chủ
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium pt-4 cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="accent-[#b52025]" />
                            Đang bật
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showModal = false" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium cursor-pointer">
                            Hủy
                        </button>
                        <button type="submit" :disabled="form.processing" class="rounded-full bg-[#b52025] text-white px-5 py-2 text-sm font-semibold cursor-pointer">
                            {{ form.processing ? 'Đang lưu...' : 'Lưu' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

