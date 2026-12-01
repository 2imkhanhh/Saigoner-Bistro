<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put('/admin/account', {
        preserveScroll: true,
        onSuccess: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Tài khoản quản trị" />

    <AdminLayout title="Thông tin tài khoản quản trị">
        <div class="max-w-xl rounded-2xl bg-white border border-[#b88940]/40 p-6">
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Tên hiển thị</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <p v-if="form.errors.name" class="text-xs text-[#b52025] mt-1">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Email đăng nhập</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <p v-if="form.errors.email" class="text-xs text-[#b52025] mt-1">{{ form.errors.email }}</p>
                </div>

                <div class="pt-3 border-t border-[#b88940]/25">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">
                        Mật khẩu mới (để trống nếu giữ nguyên)
                    </label>
                    <input
                        v-model="form.password"
                        type="password"
                        class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                    <p v-if="form.errors.password" class="text-xs text-[#b52025] mt-1">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#62534d] mb-1">Nhập lại mật khẩu mới</label>
                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        class="w-full rounded-xl border border-[#b88940]/50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#b52025]"
                    />
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-full bg-[#b52025] hover:bg-[#8e171b] text-white font-semibold px-6 py-2.5 text-sm transition cursor-pointer disabled:opacity-60"
                    >
                        {{ form.processing ? 'Đang lưu...' : 'Cập nhật tài khoản' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

