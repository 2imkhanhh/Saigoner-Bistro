<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Bảng điều khiển',
    },
});

const page = usePage();
const mobileOpen = ref(false);

const navItems = [
    { label: 'Tổng quan', href: '/admin', match: '/admin' },
    { label: 'Cài đặt & Giờ mở cửa', href: '/admin/settings', match: '/admin/settings' },
    { label: 'Nội dung các trang', href: '/admin/sections', match: '/admin/sections' },
    { label: 'Món ăn nổi bật', href: '/admin/dishes', match: '/admin/dishes' },
    { label: 'Trang ảnh Menukort', href: '/admin/menu-pages', match: '/admin/menu-pages' },
    { label: 'Thư viện ảnh', href: '/admin/gallery', match: '/admin/gallery' },
    { label: 'Đặc trưng Sài Gòn', href: '/admin/traits', match: '/admin/traits' },
    { label: 'Đánh giá khách hàng', href: '/admin/reviews', match: '/admin/reviews' },
    { label: 'Tài khoản', href: '/admin/account', match: '/admin/account' },
];

const isActive = (match) => {
    const url = page.url.split('?')[0];
    return match === '/admin' ? url === '/admin' : url.startsWith(match);
};

const logout = () => {
    router.post('/admin/logout');
};
</script>

<template>
    <div class="min-h-screen flex bg-[#faf6f0] text-[#3a312e]">
        <!-- Mobile backdrop -->
        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-30 bg-black/40 lg:hidden"
            @click="mobileOpen = false"
        />

        <!-- Sidebar -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-40 w-68 bg-[#2a211e] text-[#ffebcc] flex flex-col border-r border-[#b88940]/30 transition-transform duration-200 lg:static lg:translate-x-0',
                mobileOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div class="px-5 py-4 border-b border-[#b88940]/25 flex items-center justify-between">
                <Link href="/admin" class="flex items-center gap-3">
                    <div class="bg-[#ffebcc] px-2.5 py-1.5 rounded-lg border border-[#b88940]">
                        <img src="/images/brand/logo-header.png" alt="Saigoner Bistro" class="h-8 w-auto" />
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-widest text-[#b88940] font-semibold">Admin CMS</div>
                        <div class="text-sm font-semibold text-[#ffebcc]">Saigoner Bistro</div>
                    </div>
                </Link>
                <button class="lg:hidden text-[#ffebcc]/70 hover:text-white" @click="mobileOpen = false">✕</button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    @click="mobileOpen = false"
                    :class="[
                        'block px-3.5 py-2.5 rounded-lg text-sm font-medium transition',
                        isActive(item.match)
                            ? 'bg-[#b52025] text-white'
                            : 'text-[#ffebcc]/80 hover:bg-white/10 hover:text-white',
                    ]"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <div class="p-4 border-t border-[#b88940]/25 space-y-2.5">
                <a
                    href="/"
                    target="_blank"
                    class="block w-full text-center px-3 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider border border-[#b88940]/50 text-[#ffebcc] hover:bg-[#b88940]/20 transition"
                >
                    Xem website công khai ↗
                </a>
                <div class="flex items-center justify-between text-xs text-[#ffebcc]/70 pt-1">
                    <span class="truncate">{{ page.props.auth?.user?.email }}</span>
                    <button
                        type="button"
                        @click="logout"
                        class="text-[#ffdda6] hover:text-white font-semibold underline cursor-pointer shrink-0 ml-2"
                    >
                        Đăng xuất
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-[#fff5e6]/95 backdrop-blur border-b border-[#b88940]/30 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="lg:hidden px-2.5 py-1.5 rounded-lg border border-[#b88940]/50 text-sm font-semibold"
                        @click="mobileOpen = true"
                    >
                        ☰ Menu
                    </button>
                    <h1 class="text-lg sm:text-xl font-bold text-[#3a312e]">{{ title }}</h1>
                </div>
                <span class="text-xs text-[#62534d] hidden sm:inline">
                    Xin chào, <strong>{{ page.props.auth?.user?.name }}</strong>
                </span>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
                <div
                    v-if="page.props.flash?.success"
                    class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900"
                >
                    {{ page.props.flash.success }}
                </div>
                <div
                    v-if="page.props.flash?.error"
                    class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-900"
                >
                    {{ page.props.flash.error }}
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>

