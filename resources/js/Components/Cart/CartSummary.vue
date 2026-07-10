<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import { 
    Ticket, 
    X, 
    ArrowRight, 
    Info,
    BadgeCheck
} from 'lucide-vue-next';

const props = defineProps({
    summary: {
        type: Object,
        required: true,
    }
});

const emit = defineEmits(['apply-coupon', 'remove-coupon']);

const couponForm = useForm({
    code: '',
});

const formattedPrice = (price) => {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
    }).format(price);
};

const handleApplyCoupon = () => {
    if (couponForm.code) {
        emit('apply-coupon', couponForm.code);
        couponForm.code = '';
    }
};
</script>

<template>
    <div class="bg-zinc-900 rounded-[3rem] p-8 lg:p-10 sticky top-40 border border-white/5 shadow-2xl">
        <h2 class="text-2xl font-black uppercase italic tracking-tighter text-white mb-8">Tóm tắt đơn hàng</h2>

        <!-- Mã giảm giá -->
        <div class="mb-10">
            <label for="coupon" class="block text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-3">Bạn có mã giảm giá?</label>
            <div v-if="summary.coupon" class="flex items-center justify-between p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl">
                <div class="flex items-center">
                    <BadgeCheck class="w-5 h-5 text-emerald-500 mr-3" />
                    <span class="text-sm font-black text-emerald-500 uppercase tracking-widest">{{ summary.coupon.code }}</span>
                </div>
                <button @click="emit('remove-coupon')" class="text-emerald-500 hover:text-white transition-colors">
                    <X class="w-5 h-5" />
                </button>
            </div>
            <div v-else class="relative">
                <input 
                    v-model="couponForm.code"
                    type="text" 
                    id="coupon" 
                    placeholder="Nhập mã"
                    class="block w-full px-6 py-4 bg-black border border-white/5 rounded-2xl text-xs font-bold uppercase tracking-widest text-white focus:ring-1 focus:ring-white/20 transition-all placeholder:text-zinc-700 placeholder:normal-case"
                    @keyup.enter="handleApplyCoupon"
                />
                <button 
                    @click="handleApplyCoupon"
                    class="absolute right-2 top-2 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-black bg-white rounded-xl hover:bg-zinc-200 transition-all"
                >
                    Áp dụng
                </button>
            </div>
        </div>

        <!-- Chi tiết thanh toán -->
        <div class="space-y-5 mb-10">
            <div class="flex justify-between text-xs font-bold uppercase tracking-widest">
                <span class="text-zinc-500">Tạm tính</span>
                <span class="text-white">{{ formattedPrice(summary.subtotal) }}</span>
            </div>
            
            <div v-if="summary.discount > 0" class="flex justify-between text-xs font-bold uppercase tracking-widest">
                <span class="text-emerald-500">Giảm giá</span>
                <span class="text-emerald-500">-{{ formattedPrice(summary.discount) }}</span>
            </div>

            <div class="flex justify-between text-xs font-bold uppercase tracking-widest">
                <span class="text-zinc-500 flex items-center">
                    Phí vận chuyển
                    <Info class="w-4 h-4 ml-2 text-zinc-700 cursor-help" title="Phí vận chuyển tiêu chuẩn" />
                </span>
                <span class="text-white">
                    {{ summary.shipping > 0 ? formattedPrice(summary.shipping) : 'MIỄN PHÍ' }}
                </span>
            </div>

            <!-- Tiến trình miễn phí vận chuyển -->
            <div v-if="summary.shipping > 0" class="pt-4">
                <div class="flex justify-between text-[9px] font-black uppercase tracking-widest mb-2">
                    <span class="text-zinc-600">Mua thêm {{ formattedPrice(summary.free_shipping_threshold - summary.subtotal) }} để được miễn phí vận chuyển</span>
                    <span class="text-white">{{ Math.round(summary.free_shipping_progress) }}%</span>
                </div>
                <div class="w-full bg-black rounded-full h-1">
                    <div 
                        class="bg-white h-1 rounded-full transition-all duration-1000" 
                        :style="{ width: summary.free_shipping_progress + '%' }"
                    ></div>
                </div>
            </div>

            <div class="pt-6 border-t border-white/5 flex justify-between items-end">
                <span class="text-xl font-black uppercase italic tracking-tighter text-white">Tổng cộng</span>
                <span class="text-3xl font-black uppercase italic tracking-tighter text-white">{{ formattedPrice(summary.total) }}</span>
            </div>
        </div>

        <!-- Nút thanh toán -->
        <Link 
            :href="route('checkout.index')"
            as="button"
            class="w-full flex items-center justify-center px-8 py-6 bg-white text-black rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-zinc-200 transition-all duration-300 group shadow-2xl active:scale-95"
        >
            Thanh toán
            <ArrowRight class="w-5 h-5 ml-3 transition-transform group-hover:translate-x-1" />
        </Link>

        <!-- Cam kết -->
        <div class="mt-10">
            <p class="text-center text-[8px] font-black uppercase tracking-[0.2em] text-zinc-700 mt-6 leading-relaxed">
                🔒 Thanh toán khi nhận hàng an toàn<br>
                Miễn phí đổi trả trong 30 ngày
            </p>
        </div>
    </div>
</template>