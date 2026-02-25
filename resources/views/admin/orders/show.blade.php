<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pesanan: {{ $order->order_number }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Order Info --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pesanan</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm text-gray-500">Order Number</dt>
                            <dd class="font-medium">{{ $order->order_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Landing Page</dt>
                            <dd>
                                <a href="{{ route('admin.landing-pages.edit', $order->landingPage) }}"
                                    class="text-indigo-600 hover:text-indigo-900">
                                    {{ $order->landingPage->name }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Quantity</dt>
                            <dd class="font-medium">{{ $order->quantity }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Total Harga</dt>
                            <dd class="text-xl font-bold text-indigo-600">{{ $order->formatted_total_price }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Catatan</dt>
                            <dd>{{ $order->notes ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Tanggal</dt>
                            <dd>{{ $order->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Customer Info --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Customer</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm text-gray-500">Nama</dt>
                            <dd class="font-medium">{{ $order->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Nomor HP</dt>
                            <dd>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}"
                                    target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                    {{ $order->customer_phone }} ↗
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Email</dt>
                            <dd>{{ $order->customer_email ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Alamat</dt>
                            <dd>{{ $order->customer_address ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Status Update --}}
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h3>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST"
                    class="flex items-center gap-4">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500">Status saat ini:</span>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $order->status_badge }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <select name="status"
                        class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach(['pending', 'confirmed', 'shipped', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>