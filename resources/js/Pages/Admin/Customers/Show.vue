<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    customer: Object
});

const formatDate = (dateString) => {
    if (!dateString) return 'Chưa có';
    return new Date(dateString).toLocaleDateString('vi-VN', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatPrice = (value) => {
    const num = parseFloat(value);
    if (isNaN(num)) return '0 ₫';
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(num);
};
</script>

<template>
    <Head :title="'Khách hàng: ' + customer.name" />
    <AdminLayout>
        <div class="p-10 space-y-10">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <Link :href="route('admin.customers.index')" class="p-3 bg-zinc-900 border border-white/5 rounded-2xl text-zinc-500 hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-4xl font-black text-white tracking-tighter uppercase">{{ customer.name }}</h1>
                        <p class="text-zinc-500 font-medium">{{ customer.email }} • Tham gia {{ formatDate(customer.created_at) }}</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button 
                        @click="router.post(route('admin.customers.toggle-status', customer.id))"
                        class="px-8 py-3 rounded-2xl font-black uppercase tracking-widest text-xs transition-all border border-white/5"
                        :class="customer.is_banned ? 'bg-green-500 text-black' : 'bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white'"
                    >
                        {{ customer.is_banned ? 'Bỏ cấm' : 'Cấm người dùng' }}
                    </button>
                    <button 
                        @click="router.post(route('admin.customers.toggle-vip', customer.id))"
                        class="px-8 py-3 rounded-2xl font-black uppercase tracking-widest text-xs transition-all border border-white/5"
                        :class="customer.is_vip ? 'bg-amber-500 text-black' : 'bg-amber-500/10 text-amber-500 hover:bg-amber-500 hover:text-white'"
                    >
                        {{ customer.is_vip ? 'Xóa VIP' : 'Thêm VIP' }}
                    </button>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-zinc-900/40 backdrop-blur-md border border-white/5 p-8 rounded-[2.5rem]">
                    <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Giá trị trọn đời</p>
                    <p class="text-3xl font-black text-admin-modern mt-2">{{ formatPrice(customer.total_spent) }}</p>
                </div>
                <div class="bg-zinc-900/40 backdrop-blur-md border border-white/5 p-8 rounded-[2.5rem]">
                    <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Tổng đơn hàng</p>
                    <p class="text-3xl font-black text-white mt-2">{{ customer.orders.length }}</p>
                </div>
                <div class="bg-zinc-900/40 backdrop-blur-md border border-white/5 p-8 rounded-[2.5rem]">
                    <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Hoạt động cuối</p>
                    <p class="text-xl font-black text-white mt-2">{{ formatDate(customer.last_active_at) }}</p>
                </div>
                <div class="bg-zinc-900/40 backdrop-blur-md border border-white/5 p-8 rounded-[2.5rem]">
                    <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Trạng thái</p>
                    <p class="text-xl font-black mt-2 uppercase italic" :class="customer.is_banned ? 'text-red-500' : (customer.is_vip ? 'text-amber-500' : 'text-green-500')">
                        {{ customer.is_banned ? 'Bị cấm' : (customer.is_vip ? 'VIP' : 'Hoạt động') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order History -->
                <div class="lg:col-span-2 space-y-6">
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter text-white">Lịch sử đơn hàng</h2>
                    <div class="bg-zinc-900/40 border border-white/5 rounded-[2.5rem] overflow-hidden">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-white/5 text-[10px] uppercase font-black text-zinc-500">
                                    <th class="p-6">Mã ĐH</th>
                                    <th class="p-6">Ngày</th>
                                    <th class="p-6">Sản phẩm</th>
                                    <th class="p-6">Tổng tiền</th>
                                    <th class="p-6">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <tr v-for="order in customer.orders" :key="order.id" class="hover:bg-white/[0.02]">
                                    <td class="p-6 font-bold text-white">#{{ order.id }}</td>
                                    <td class="p-6 text-zinc-400">{{ formatDate(order.created_at) }}</td>
                                    <td class="p-6 text-zinc-400">{{ order.items.length }} sản phẩm</td>
                                    <td class="p-6 text-white font-black">{{ formatPrice(order.total_amount) }}</td>
                                    <td class="p-6">
                                        <span class="px-3 py-1 bg-white/5 rounded-full text-[10px] font-black uppercase">{{ order.status }}</span>
                                    </td>
                                </tr>
                                <tr v-if="customer.orders.length === 0">
                                    <td colspan="5" class="p-10 text-center text-zinc-500 font-bold uppercase tracking-widest">Chưa có đơn hàng nào</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Favorites -->
                <div class="space-y-6">
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter text-white">Yêu thích</h2>
                    <div class="bg-zinc-900/40 border border-white/5 rounded-[2.5rem] p-8 space-y-6">
                        <div v-for="product in customer.favorites" :key="product.id" class="flex items-center gap-4 group">
                            <div class="w-16 h-16 bg-zinc-800 rounded-2xl overflow-hidden border border-white/5">
                                <img :src="product.image" class="w-full h-full object-cover group-hover:scale-110 transition-all" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white leading-tight">{{ product.name }}</p>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mt-1">{{ formatPrice(product.price) }}</p>
                            </div>
                        </div>
                        <p v-if="customer.favorites.length === 0" class="text-center text-zinc-500 font-bold uppercase tracking-widest py-10">Danh sách yêu thích trống</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>