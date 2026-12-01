<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    stats: Object,
});

const cards = [
    { key: 'sections', label: 'Khối nội dung trang', desc: 'Chỉnh sửa tiêu đề, mô tả, bài viết và ảnh bìa 4 trang', href: '/admin/sections' },
    { key: 'dishes', label: 'Món ăn nổi bật', desc: 'Quản lý danh sách món trong mục Udpluk fra køkkenet', href: '/admin/dishes' },
    { key: 'menuPages', label: 'Trang ảnh Menukort', desc: 'Thêm, thay thế hoặc sắp xếp các trang thực đơn', href: '/admin/menu-pages' },
    { key: 'gallery', label: 'Thư viện ảnh', desc: 'Ảnh món ăn & không gian ở Trang chủ và Menu', href: '/admin/gallery' },
    { key: 'traits', label: 'Đặc trưng Sài Gòn', desc: '6 thẻ nội dung ở mục En Saigoner helt ind til hjertet', href: '/admin/traits' },
    { key: 'reviews', label: 'Đánh giá khách hàng', desc: 'Quản lý các nhận xét hiển thị trên slider trang chủ', href: '/admin/reviews' },
];
</script>

<template>
    <Head title="Tổng quan" />

    <AdminLayout title="Tổng quan hệ thống">
        <div class="mb-6 rounded-2xl bg-[#fff5e6] border border-[#b88940]/50 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#3a312e]">Quản trị nội dung Saigoner Bistro</h2>
                <p class="text-sm text-[#62534d] mt-1">
                    Mọi thay đổi bạn lưu tại đây sẽ cập nhật trực tiếp lên website công khai (MySQL).
                </p>
            </div>
            <Link
                href="/admin/settings"
                class="inline-flex items-center justify-center rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white text-sm font-semibold px-5 py-2.5 transition shrink-0"
            >
                Cài đặt chung &amp; Giờ mở cửa
            </Link>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <Link
                v-for="card in cards"
                :key="card.key"
                :href="card.href"
                class="block rounded-2xl bg-white border border-[#b88940]/40 p-5 hover:border-[#b52025] transition group"
            >
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#b52025]">{{ card.label }}</span>
                    <span class="text-2xl font-bold text-[#3a312e]">{{ stats[card.key] }}</span>
                </div>
                <p class="text-sm text-[#62534d]">{{ card.desc }}</p>
                <div class="mt-3 text-xs font-semibold text-[#3a312e] group-hover:text-[#b52025]">
                    Quản lý mục này →
                </div>
            </Link>
        </div>
    </AdminLayout>
</template>

