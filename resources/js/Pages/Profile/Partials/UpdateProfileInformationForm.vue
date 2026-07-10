<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-2xl font-black uppercase italic tracking-tighter text-white">
                Thông tin hồ sơ
            </h2>

            <p class="mt-2 text-[10px] font-black uppercase tracking-widest text-zinc-500">
                Cập nhật thông tin hồ sơ và địa chỉ email của tài khoản.
            </p>
        </header>

        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-10 space-y-8"
        >
            <div>
                <InputLabel for="name" value="Họ và tên" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-zinc-400 font-bold uppercase italic">
                    Địa chỉ email của bạn chưa được xác minh.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-white underline hover:text-zinc-300 focus:outline-none"
                    >
                        Nhấp vào đây để gửi lại email xác minh.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-black uppercase text-emerald-500"
                >
                    Một liên kết xác minh mới đã được gửi đến địa chỉ email của bạn.
                </div>
            </div>

            <div class="flex items-center gap-6">
                <PrimaryButton :disabled="form.processing">Lưu thay đổi</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-xs font-black uppercase tracking-widest text-emerald-500"
                    >
                        Đã lưu thành công
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>