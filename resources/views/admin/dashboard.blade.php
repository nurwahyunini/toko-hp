<x-admin-layout title="Dashboard">

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-2xl">📦</div>
            <div>
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalProducts) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-2xl">🛒</div>
            <div>
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalOrders) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-2xl">👥</div>
            <div>
                <p class="text-sm text-gray-500">Total Pembeli</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalUsers) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-2xl">💰</div>
            <div>
                <p class="text-sm text-gray-500">Total Pendapatan</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Alert cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 flex items-center gap-3">
            <span class="text-2xl">⏳</span>
            <div>
                <p class="text-sm text-orange-600 font-medium">Pesanan Menunggu Konfirmasi</p>
                <p class="text-xl font-bold text-orange-700">{{ $pendingOrders }}</p>
            </div>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="ml-auto text-sm text-orange-600 hover:underline">Lihat →</a>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center gap-3">
            <span class="text-2xl">⚠️</span>
            <div>
                <p class="text-sm text-red-600 font-medium">Produk Stok Rendah (≤5)</p>
                <p class="text-xl font-bold text-red-700">{{ $lowStockProducts }}</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="ml-auto text-sm text-red-600 hover:underline">Lihat →</a>
        </div>
    </div>

    {{-- Recent orders --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">No. Pesanan</th>
                        <th class="px-6 py-3 text-left">Pembeli</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">{{ $order->user->name }}</td>
                            <td class="px-6 py-4 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $colors = ['pending'=>'yellow','processing'=>'blue','shipped'=>'purple','delivered'=>'green','cancelled'=>'red'];
                                @endphp
                                <x-badge :color="$colors[$order->status] ?? 'gray'">{{ $order->status_label }}</x-badge>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>
