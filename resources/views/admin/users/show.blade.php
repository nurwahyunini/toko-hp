<x-admin-layout title="Detail Pengguna">

    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Detail Pengguna</h1>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">Edit</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-2xl font-bold text-blue-600">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-lg">{{ $user->name }}</p>
                        <x-badge :color="$user->role === 'admin' ? 'blue' : 'green'">
                            {{ $user->role === 'admin' ? 'Admin' : 'Pembeli' }}
                        </x-badge>
                    </div>
                </div>
                <div class="space-y-2 text-sm border-t pt-4">
                    <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="font-medium">{{ $user->email }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Telepon</span><span class="font-medium">{{ $user->phone ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Bergabung</span><span class="font-medium">{{ $user->created_at->format('d M Y') }}</span></div>
                </div>
                @if($user->address)
                    <div class="mt-3 pt-3 border-t text-sm">
                        <p class="text-gray-500 mb-1">Alamat</p>
                        <p class="text-gray-700">{{ $user->address }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b font-bold text-gray-800">Riwayat Pesanan (10 Terakhir)</div>
                @if($user->orders->isEmpty())
                    <div class="px-6 py-12 text-center text-gray-400">Belum ada pesanan.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">No. Pesanan</th>
                                <th class="px-6 py-3 text-left">Total</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($user->orders as $order)
                                @php $statusColor = match($order->status) { 'pending'=>'yellow','processing'=>'blue','shipped'=>'purple','delivered'=>'green','cancelled'=>'red',default=>'gray' }; @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                                    <td class="px-6 py-3 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3"><x-badge :color="$statusColor">{{ $order->status_label }}</x-badge></td>
                                    <td class="px-6 py-3 text-gray-500 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

</x-admin-layout>
