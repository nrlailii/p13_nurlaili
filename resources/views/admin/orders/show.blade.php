@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Detail Pesanan #{{ $order->id }}</h1>
            <p class="text-sm text-gray-600">Informasi ringkas dan daftar item pesanan.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center rounded border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Kembali ke Admin Orders</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Informasi Pesanan</h2>
            <div class="mt-4 space-y-3 text-sm text-gray-700">
                <div>
                    <span class="font-medium">Nama:</span>
                    <span>{{ $order->user->name }}</span>
                </div>
                <div>
                    <span class="font-medium">Email:</span>
                    <span>{{ $order->user->email }}</span>
                </div>
                <div>
                    <span class="font-medium">Total Harga:</span>
                    <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="font-medium">Status:</span>
                    <span>{{ ucfirst($order->status) }}</span>
                </div>
                <div>
                    <span class="font-medium">Dibuat:</span>
                    <span>{{ $order->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Item Pesanan</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->product->name }}</td>
                                <td class="px-4 py-3">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $item->quantity }}</td>
                                <td class="px-4 py-3">Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
