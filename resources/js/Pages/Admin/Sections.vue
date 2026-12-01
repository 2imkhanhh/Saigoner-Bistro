<script setup>
import { computed, reactive, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    sections: Array,
});

const activeTab = ref('home');
const tabs = [
    { slug: 'home', label: 'Trang chủ' },
    { slug: 'menu', label: 'Trang Menu' },
    { slug: 'takeaway', label: 'Trang Take Away' },
    { slug: 'contact', label: 'Trang Kontakt' },
];

const forms = reactive({});
const previews = reactive({});
const savingId = ref(null);

props.sections.forEach((s) => {
    forms[s.id] = {
        eyebrow: s.eyebrow ?? '',
        title: s.title ?? '',
        subtitle: s.subtitle ?? '',
        body: s.body ?? '',
        cta_text: s.cta_text ?? '',
        extra_data: s.extra_data ? JSON.parse(JSON.stringify(s.extra_data)) : {},
        image: null,
    };
});

const filteredSections = computed(() =>
    props.sections.filter((s) => s.page_slug === activeTab.value)
);

const onFileChange = (id, event) => {
    const file = event.target.files?.[0];
    if (!file) return;
    forms[id].image = file;
    previews[id] = URL.createObjectURL(file);
};

const saveSection = (section) => {
    savingId.value = section.id;
    router.post(`/admin/sections/${section.id}`, forms[section.id], {
        forceFormData: true,
        preserveScroll: true,
        onFinish: () => {
            savingId.value = null;
        },
    });
};

const extraLabels = {
    highlight_word: 'Từ được tô đỏ nghiêng trong tiêu đề',
    secondary_cta_text: 'Chữ nút phụ',
    info_right_label: 'Tiêu đề cột thông tin phải',
    info_right_text: 'Nội dung cột thông tin phải',
    stamp_top: 'Con dấu — Dòng trên',
    stamp_mid: 'Con dấu — Dòng giữa',
    stamp_bottom: 'Con dấu — Dòng dưới',
    signature: 'Chữ ký cuối bài',
    location_tag: 'Nhãn địa điểm bên phải',
    chef_attribution: 'Tên tác giả trích dẫn',
    brand_label: 'Nhãn thương hiệu trên khung CTA',
    image_caption: 'Chú thích ảnh bài viết',
    lead_caption: 'Đoạn mô tả dưới ảnh bài viết',
    smiley_label: 'Chữ cạnh biểu tượng FindSmiley',
};
</script>

<template>
    <Head title="Nội dung các trang" />

    <AdminLayout title="Quản lý nội dung các khối theo trang">
        <!-- Page Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button
                v-for="tab in tabs"
                :key="tab.slug"
                type="button"
                @click="activeTab = tab.slug"
                :class="[
                    'px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer',
                    activeTab === tab.slug
                        ? 'bg-[#b52025] text-white'
                        : 'bg-white border border-[#b88940]/40 text-[#3a312e] hover:border-[#b52025]',
                ]"
            >
                {{ tab.label }}
            </button>
        </div>

        <div class="space-y-6">
            <div
                v-for="section in filteredSections"
                :key="section.id"
                class="rounded-2xl bg-white border border-[#b88940]/40 p-6"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-[#b88940]/25">
                    <div>
                        <span class="text-[11px] uppercase tracking-widest font-semibold text-[#b52025]">
                            {{ section.page_slug }} / {{ section.section_key }}
                        </span>
                        <h3 class="text-base font-bold text-[#3a312e]">{{ section.section_name }}</h3>
                    </div>
                    <button
                        type="button"
                        @click="saveSection(section)"
                        :disabled="savingId === section.id"
                        class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-xs font-semibold px-5 py-2 transition cursor-pointer disabled:opacity-60"
                    >
                        {{ savingId === section.id ? 'Đang lưu...' : 'Lưu khối này' }}
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div v-if="section.eyebrow !== null || section.section_key === 'hero'">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Nhãn nhỏ (Eyebrow)</label>
                        <input
                            v-model="forms[section.id].eyebrow"
                            type="text"
                            class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>

                    <div v-if="section.cta_text !== null">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Chữ trên nút CTA chính</label>
                        <input
                            v-model="forms[section.id].cta_text"
                            type="text"
                            class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>

                    <div v-if="section.title !== null" class="md:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Tiêu đề</label>
                        <input
                            v-model="forms[section.id].title"
                            type="text"
                            class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>

                    <div v-if="section.subtitle !== null" class="md:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Mô tả ngắn / Tiêu đề phụ</label>
                        <textarea
                            v-model="forms[section.id].subtitle"
                            rows="2"
                            class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>

                    <div v-if="section.body !== null" class="md:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">
                            Nội dung bài viết (ngắt đoạn bằng 1 dòng trống)
                        </label>
                        <textarea
                            v-model="forms[section.id].body"
                            rows="6"
                            class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                        />
                    </div>

                    <!-- Special editor for Take Away 3 steps -->
                    <div
                        v-if="section.section_key === 'steps' && forms[section.id].extra_data?.steps"
                        class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4"
                    >
                        <div
                            v-for="(step, idx) in forms[section.id].extra_data.steps"
                            :key="idx"
                            class="rounded-xl border border-[#b88940]/35 bg-[#faf6f0] p-4 space-y-2.5"
                        >
                            <div class="text-xs font-bold text-[#b52025]">Bước {{ idx + 1 }}</div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[#62534d] mb-0.5">Tiêu đề</label>
                                <input v-model="step.title" type="text" class="w-full rounded-lg border border-[#b88940]/40 bg-white px-2.5 py-1.5 text-sm" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[#62534d] mb-0.5">Bootstrap Icon</label>
                                <input v-model="step.icon" type="text" class="w-full rounded-lg border border-[#b88940]/40 bg-white px-2.5 py-1.5 text-xs" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[#62534d] mb-0.5">Mô tả</label>
                                <textarea v-model="step.desc" rows="3" class="w-full rounded-lg border border-[#b88940]/40 bg-white px-2.5 py-1.5 text-xs" />
                            </div>
                        </div>
                    </div>

                    <!-- Other scalar extra_data fields -->
                    <template v-for="(val, key) in forms[section.id].extra_data" :key="key">
                        <div v-if="typeof val === 'string'" :class="key === 'lead_caption' ? 'md:col-span-2' : ''">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">
                                {{ extraLabels[key] || key }}
                            </label>
                            <textarea
                                v-if="key === 'lead_caption'"
                                v-model="forms[section.id].extra_data[key]"
                                rows="2"
                                class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                            />
                            <input
                                v-else
                                v-model="forms[section.id].extra_data[key]"
                                type="text"
                                class="w-full rounded-xl border border-[#b88940]/45 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                            />
                        </div>
                    </template>

                    <!-- Section image -->
                    <div v-if="section.image_path !== null" class="md:col-span-2 pt-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-2">Hình ảnh của khối</label>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 bg-[#faf6f0] p-4 rounded-xl border border-[#b88940]/30">
                            <img
                                :src="previews[section.id] || '/' + section.image_path"
                                alt="Preview"
                                class="h-28 w-36 object-cover rounded-lg border border-[#b88940]/40 bg-white shrink-0"
                            />
                            <div>
                                <input
                                    type="file"
                                    accept="image/*"
                                    @change="onFileChange(section.id, $event)"
                                    class="text-xs file:mr-3 file:rounded-full file:border-0 file:bg-[#3a312e] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#b52025] cursor-pointer"
                                />
                                <p class="text-xs text-[#62534d] mt-1.5">Ảnh hiện tại: {{ section.image_path }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

