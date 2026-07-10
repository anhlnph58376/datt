<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { 
    Edit3, 
    Trash2, 
    Plus, 
    Package, 
    Search,
    ChevronRight
} from 'lucide-vue-next';

const props = defineProps({
    products: Array
});

const deleteProduct = (id) => {
    if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        router.delete(route('admin.products.destroy', id));
    }
};
</script>

<template>
    <Head title="Admin - Sản phẩm" />

    <AdminLayout>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 lg:mb-12 gap-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-2 h-8 bg-admin-modern rounded-full"></div>
                    <h1 class="text-3xl sm:text-4xl font-black italic uppercase tracking-tighter text-white">Kho sản phẩm</h1>
                </div>
                <p class="text-zinc-500 font-bold uppercase tracking-widest text-[10px]">Theo dõi tồn kho, giá bán và chi tiết danh mục</p>
            </div>
            <Link 
                :href="route('admin.products.create')"
                class="w-full sm:w-auto bg-white text-black px-8 py-4 rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-admin-modern transition-all shadow-xl active:scale-95 flex items-center justify-center gap-2"
            >
                <Plus class="w-4 h-4" />
                Thêm sản phẩm mới
            </Link>
        </div>

        <div class="bg-zinc-900/40 rounded-[2rem] lg:rounded-[3rem] border border-white/5 overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-white/5 flex flex-col sm:flex-row justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <Search class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-600" />
                    <input type="text" placeholder="Lọc sản phẩm..." class="w-full bg-black/40 border border-white/5 rounded-xl py-3 pl-11 pr-4 text-xs font-bold text-white focus:ring-1 focus:ring-admin-modern/30" />
                </div>
                <div class="flex items-center gap-2">
                    <button class="px-4 py-3 bg-zinc-800/50 text-zinc-400 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/5 hover:text-white transition-all">Xuất CSV</button>
                </div>
            </div>

            <div class="p-4 sm:p-8">
                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-4">
                        <thead>
                            <tr>
                                <th class="pb-2 px-6 font-black uppercase text-[10px] tracking-[0.2em] text-zinc-600">Chi tiết sản phẩm</th>
                                <th class="pb-2 px-6 font-black uppercase text-[10px] tracking-[0.2em] text-zinc-600">Thương hiệu / Danh mục</th>
                                <th class="pb-2 px-6 font-black uppercase text-[10px] tracking-[0.2em] text-zinc-600">Giá bán</th>
                                <th class="pb-2 px-6 font-black uppercase text-[10px] tracking-[0.2em] text-zinc-600">Tồn kho</th>
                                <th class="pb-2 px-6 font-black uppercase text-[10px] tracking-[0.2em] text-zinc-600 text-right">Quản lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="product in products" :key="product.id" class="group">
                                <td class="py-4 px-6 bg-black/20 rounded-l-3xl border-y border-l border-white/5 group-hover:bg-zinc-800/40 transition-all duration-300">
                                    <div class="flex items-center gap-5">
                                        <div class="w-16 h-16 rounded-2xl bg-zinc-900 border border-white/5 p-2 flex items-center justify-center overflow-hidden shrink-0">
                                            <img :src="product.image" :alt="product.name" class="w-full h-full object-contain group-hover:scale-110 group-hover:-rotate-6 transition-all duration-700" />
                                        </div>
                                        <div>
                                            <p class="font-black text-white uppercase italic tracking-tight leading-none mb-1.5 group-hover:text-admin-modern transition-colors">{{ product.name }}</p>
                                            <p class="text-[9px] font-black text-zinc-600 uppercase tracking-widest">SKU: SH-{{ 1000 + product.id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 bg-black/20 border-y border-white/5 group-hover:bg-zinc-800/40 transition-all duration-300">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs font-black text-zinc-300 uppercase tracking-wide">
                                            {{ product.brands?.length ? product.brands[0].name : 'Cơ bản' }}
                                        </span>
                                        <span class="text-[9px] font-bold text-zinc-600 uppercase tracking-widest">{{ product.category?.name || 'Chính' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 bg-black/20 border-y border-white/5 group-hover:bg-zinc-800/40 transition-all duration-300">
                                    <div class="flex flex-col">
                                        <span class="font-black text-xl italic tracking-tighter text-white">
                                            ₫{{ (product.sale_price && parseFloat(product.sale_price) > 0) ? parseFloat(product.sale_price).toLocaleString('vi-VN') : parseFloat(product.price).toLocaleString('vi-VN') }}
                                        </span>
                                        <span v-if="product.sale_price" class="text-[10px] text-zinc-600 line-through font-bold">₫{{ parseFloat(product.price).toLocaleString('vi-VN') }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 bg-black/20 border-y border-white/5 group-hover:bg-zinc-800/40 transition-all duration-300">
                                    <div class="flex items-center gap-3">
                                        <div 
                                            class="w-2 h-2 rounded-full animate-pulse"
                                            :class="[product.stock > 10 ? 'bg-admin-modern shadow-[0_0_10px_rgba(159,232,112,0.4)]' : product.stock > 0 ? 'bg-orange-500 shadow-[0_0_10px_rgba(249,115,22,0.4)]' : 'bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.4)]']"
                                        ></div>
                                        <span class="text-[10px] font-black uppercase tracking-[0.1em]" :class="[product.stock > 0 ? 'text-zinc-400' : 'text-rose-500']">
                                            {{ product.stock > 0 ? `${product.stock} đơn vị` : 'Hết hàng' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 bg-black/20 rounded-r-3xl border-y border-r border-white/5 group-hover:bg-zinc-800/40 transition-all duration-300 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link 
                                            :href="route('admin.products.edit', product.id)"
                                            class="p-3 bg-zinc-900 border border-white/5 text-zinc-400 hover:text-admin-modern hover:border-admin-modern/30 rounded-xl transition-all"
                                        >
                                            <Edit3 class="w-4 h-4" />
                                        </Link>
                                        <button 
                                            @click="deleteProduct(product.id)"
                                            class="p-3 bg-zinc-900 border border-white/5 text-zinc-400 hover:text-rose-500 hover:border-rose-500/30 rounded-xl transition-all"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="lg:hidden space-y-4">
                    <div v-for="product in products" :key="product.id" class="bg-black/20 rounded-3xl border border-white/5 p-6 space-y-6">
                        <div class="flex items-center gap-5">
                            <div class="w-20 h-20 rounded-2xl bg-zinc-900 border border-white/5 p-2 flex items-center justify-center overflow-hidden shrink-0">
                                <img :src="product.image" :alt="product.name" class="w-full h-full object-contain" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-black text-lg text-white uppercase italic tracking-tighter truncate">{{ product.name }}</h3>
                                <p class="text-[9px] font-black text-zinc-600 uppercase tracking-widest mb-2">{{ product.category?.name }}</p>
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-xl text-admin-modern italic tracking-tighter">₫{{ Math.round(product.sale_price || product.price).toLocaleString('vi-VN') }}</span>
                                    <span v-if="product.sale_price" class="text-[10px] text-zinc-700 line-through font-bold">₫{{ Math.round(product.price).toLocaleString('vi-VN') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-white/5">
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] font-black text-zinc-500 uppercase tracking-widest">Tình trạng</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full" :class="[product.stock > 0 ? 'bg-admin-modern' : 'bg-rose-500']"></div>
                                    <span class="text-[10px] font-black text-white uppercase tracking-widest">{{ product.stock }} đơn vị</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] font-black text-zinc-500 uppercase tracking-widest">Thương hiệu</span>
                                <span class="text-[10px] font-black text-white uppercase tracking-widest truncate">{{ product.brands?.[0]?.name || 'Cao cấp' }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2 pt-2">
                            <Link :href="route('admin.products.edit', product.id)" class="flex-1 bg-white text-black py-4 rounded-xl font-black uppercase text-[10px] tracking-widest text-center">Sửa sản phẩm</Link>
                            <button @click="deleteProduct(product.id)" class="p-4 bg-zinc-800 text-rose-500 rounded-xl border border-white/5">
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="products.length === 0" class="py-32 text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-zinc-800/50 rounded-full flex items-center justify-center mb-6 border border-white/5">
                        <Package class="w-8 h-8 text-zinc-600" />
                    </div>
                    <h3 class="text-2xl font-black uppercase italic tracking-tighter text-zinc-700 mb-2">Chưa có sản phẩm</h3>
                    <p class="text-zinc-600 font-bold uppercase tracking-widest text-[10px]">Bắt đầu bằng cách thêm sản phẩm đầu tiên vào danh mục</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.overflow-x-auto::-webkit-scrollbar { height: 4px; }
.overflow-x-auto::-webkit-scrollbar-track { background: transparent; }
.overflow-x-auto::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
</style>