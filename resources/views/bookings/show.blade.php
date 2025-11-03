<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pemesanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pemesanan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">ID Pemesanan</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($booking->status == 'checked_in') bg-green-100 text-green-800
                                    @elseif($booking->status == 'checked_out') bg-gray-100 text-gray-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pelanggan</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->user->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kamar</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->room->nomor_kamar }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->room->tipe_kamar }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tanggal</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Check-in</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->check_in_date->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Check-out</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $booking->check_out_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($booking->notes)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Catatan</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->notes }}</p>
                    </div>
                    @endif

                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ route('bookings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
