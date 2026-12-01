<script setup>
import { computed, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    settings: Array,
    hours: Array,
});

const initialValues = {};
const initialTags = ref([]);

props.settings.forEach((s) => {
    if (s.key === 'culinary_tags') {
        try {
            initialTags.value = JSON.parse(s.value || '[]');
        } catch {
            initialTags.value = [];
        }
    } else if (s.type !== 'image') {
        initialValues[s.key] = s.value ?? '';
    }
});

const form = useForm({
    values: initialValues,
    culinary_tags: [...initialTags.value],
    images: {},
    hours: props.hours.map((h) => ({
        id: h.id,
        day_label: h.day_label,
        hours_text: h.hours_text,
        is_closed: Boolean(h.is_closed),
    })),
});

const previews = ref({});
const newTag = ref('');

const generalSettings = computed(() => props.settings.filter((s) => s.group === 'general'));
const linkSettings = computed(() => props.settings.filter((s) => s.group === 'links'));
const brandingSettings = computed(() => props.settings.filter((s) => s.group === 'branding'));

const handleImageChange = (key, event) => {
    const file = event.target.files?.[0];
    if (!file) return;
    form.images[key] = file;
    previews.value[key] = URL.createObjectURL(file);
};

const addTag = () => {
    const val = newTag.value.trim();
    if (!val) return;
    form.culinary_tags.push(val);
    newTag.value = '';
};

const removeTag = (idx) => {
    form.culinary_tags.splice(idx, 1);
};

const submit = () => {
    form.post('/admin/settings', {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Cài đặt & Giờ mở cửa" />

    <AdminLayout title="Cài đặt chung, Logo & Giờ mở cửa">
        <form @submit.prevent="submit" class="space-y-8">
            <!-- General Info -->
            <section class="rounded-2xl bg-white border border-[#b88940]/40 p-6">
                <h2 class="text-base font-bold text-[#3a312e] mb-4">Thông tin nhà hàng &amp; Liên hệ</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="item in generalSettings"
                        :key="item.key"
                        :class="item.type === 'textarea' ? 'md:col-span-2' : ''"
                    >
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">
                            {{ item.label }}
                        </label>
                        <textarea
                            v-if="item.type === 'textarea'"
                            v-model="form.values[item.key]"
                            rows="2"
                            class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                        <input
                            v-else
                            v-model="form.values[item.key]"
                            type="text"
                            class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>
                </div>
            </section>

            <!-- External Links -->
            <section class="rounded-2xl bg-white border border-[#b88940]/40 p-6">
                <h2 class="text-base font-bold text-[#3a312e] mb-4">Liên kết đặt bàn, Take Away &amp; Mạng xã hội</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div v-for="item in linkSettings" :key="item.key">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">
                            {{ item.label }}
                        </label>
                        <input
                            v-model="form.values[item.key]"
                            type="url"
                            class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>
                </div>
            </section>

            <!-- Branding Images -->
            <section class="rounded-2xl bg-white border border-[#b88940]/40 p-6">
                <h2 class="text-base font-bold text-[#3a312e] mb-4">Logo &amp; Ảnh chứng nhận</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div
                        v-for="item in brandingSettings"
                        :key="item.key"
                        class="rounded-xl border border-[#b88940]/35 bg-[#faf6f0] p-4 flex flex-col justify-between"
                    >
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-2">
                                {{ item.label }}
                            </div>
                            <div class="h-28 flex items-center justify-center bg-[#ffebcc]/70 rounded-lg border border-[#b88940]/30 p-2 mb-3">
                                <img
                                    :src="previews[item.key] || '/' + item.value"
                                    :alt="item.label"
                                    class="max-h-24 w-auto object-contain"
                                />
                            </div>
                        </div>
                        <input
                            type="file"
                            accept="image/*"
                            @change="handleImageChange(item.key, $event)"
                            class="text-xs file:mr-2 file:rounded-full file:border-0 file:bg-[#3a312e] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#b52025] cursor-pointer"
                        />
                    </div>
                </div>
            </section>

            <!-- Culinary Ticker Tags -->
            <section class="rounded-2xl bg-white border border-[#b88940]/40 p-6">
                <h2 class="text-base font-bold text-[#3a312e] mb-1">Dải món nổi bật màu đỏ (Trang chủ)</h2>
                <p class="text-xs text-[#62534d] mb-4">Nên giữ từ 5–7 mục ngắn để hiển thị đẹp trong 1 hàng trên màn hình lớn.</p>

                <div class="flex flex-wrap gap-2 mb-4">
                    <div
                        v-for="(tag, idx) in form.culinary_tags"
                        :key="idx"
                        class="inline-flex items-center gap-2 rounded-full bg-[#b52025] text-[#ffebcc] px-3.5 py-1.5 text-xs font-semibold"
                    >
                        <input
                            v-model="form.culinary_tags[idx]"
                            type="text"
                            class="bg-transparent border-0 text-[#ffebcc] focus:outline-none w-36"
                        />
                        <button type="button" @click="removeTag(idx)" class="text-white/80 hover:text-white cursor-pointer">✕</button>
                    </div>
                </div>

                <div class="flex gap-2 max-w-sm">
                    <input
                        v-model="newTag"
                        type="text"
                        placeholder="Thêm tên món / danh mục..."
                        @keydown.enter.prevent="addTag"
                        class="flex-1 rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <button
                        type="button"
                        @click="addTag"
                        class="rounded-xl bg-[#3a312e] hover:bg-[#b52025] text-white text-sm font-semibold px-4 py-2 transition cursor-pointer"
                    >
                        + Thêm
                    </button>
                </div>
            </section>

            <!-- Opening Hours -->
            <section class="rounded-2xl bg-white border border-[#b88940]/40 p-6">
                <h2 class="text-base font-bold text-[#3a312e] mb-4">Giờ mở cửa (dùng cho cả Footer &amp; trang Kontakt)</h2>
                <div class="space-y-3">
                    <div
                        v-for="hour in form.hours"
                        :key="hour.id"
                        class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center bg-[#faf6f0] p-3 rounded-xl border border-[#b88940]/25"
                    >
                        <div class="sm:col-span-4">
                            <input
                                v-model="hour.day_label"
                                type="text"
                                class="w-full rounded-lg border border-[#b88940]/40 bg-white px-3 py-1.5 text-sm font-medium"
                            />
                        </div>
                        <div class="sm:col-span-5">
                            <input
                                v-model="hour.hours_text"
                                type="text"
                                class="w-full rounded-lg border border-[#b88940]/40 bg-white px-3 py-1.5 text-sm"
                            />
                        </div>
                        <div class="sm:col-span-3">
                            <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
                                <input v-model="hour.is_closed" type="checkbox" class="accent-[#b52025]" />
                                Đóng cửa (chữ đỏ)
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white font-semibold px-7 py-3 text-sm transition cursor-pointer disabled:opacity-60"
                >
                    {{ form.processing ? 'Đang lưu...' : 'Lưu tất cả cài đặt' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>

