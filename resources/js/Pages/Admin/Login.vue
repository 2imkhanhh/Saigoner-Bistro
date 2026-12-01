<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Đăng nhập Quản trị" />

    <div class="min-h-screen flex items-center justify-center bg-[#ffebcc] px-4 py-12">
        <div class="w-full max-w-md bg-[#fff5e6] border border-[#b88940]/60 rounded-2xl p-8">
            <div class="text-center mb-7">
                <img src="/images/brand/logo-header.png" alt="Saigoner Bistro" class="h-16 mx-auto mb-3" />
                <span class="inline-block text-[11px] uppercase tracking-[0.18em] font-semibold text-[#b52025] bg-[#b52025]/10 px-3 py-1 rounded-full">
                    Saigoner Bistro CMS
                </span>
                <h1 class="text-2xl font-bold text-[#3a312e] mt-3">Đăng nhập quản trị</h1>
                <p class="text-sm text-[#62534d] mt-1">Quản lý nội dung, thực đơn và hình ảnh website</p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        placeholder="admin@saigonerbistro.dk"
                        class="w-full rounded-xl border border-[#b88940]/50 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <p v-if="form.errors.email" class="text-xs text-[#b52025] mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Mật khẩu</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-[#b88940]/50 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <p v-if="form.errors.password" class="text-xs text-[#b52025] mt-1">{{ form.errors.password }}</p>
                </div>

                <label class="flex items-center gap-2 text-sm text-[#62534d] cursor-pointer">
                    <input v-model="form.remember" type="checkbox" class="rounded accent-[#b52025]" />
                    Ghi nhớ đăng nhập
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white font-semibold py-2.5 text-sm transition cursor-pointer disabled:opacity-60"
                >
                    {{ form.processing ? 'Đang đăng nhập...' : 'Đăng nhập' }}
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-[#b88940]/30 text-center">
                <a href="/" class="text-xs font-medium text-[#62534d] hover:text-[#b52025]">
                    ← Quay về trang chủ Saigoner Bistro
                </a>
            </div>
        </div>
    </div>
</template>

