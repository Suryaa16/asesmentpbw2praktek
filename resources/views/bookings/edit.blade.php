<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pemesanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST" id="bookingForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="room_id" class="block text-sm font-medium text-gray-700">Pilih Kamar</label>
                            <select name="room_id" id="room_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('room_id') border-red-500 @enderror" required>
                                <option value="">Pilih Kamar</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" data-price="{{ $room->harga }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                        {{ $room->nomor_kamar }} - {{ $room->tipe_kamar }} - Rp {{ number_format($room->harga, 0, ',', '.') }}/malam
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="check_in_date" class="block text-sm font-medium text-gray-700">Tanggal Check-in</label>
                            <input type="date" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('check_in_date') border-red-500 @enderror"
                                value="{{ old('check_in_date', $booking->check_in_date->format('Y-m-d')) }}" id="check_in_date" name="check_in_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('check_in_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="check_out_date" class="block text-sm font-medium text-gray-700">Tanggal Check-out</label>
                            <input type="date" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('check_out_date') border-red-500 @enderror"
                                value="{{ old('check_out_date', $booking->check_out_date->format('Y-m-d')) }}" id="check_out_date" name="check_out_date" required>
                            @error('check_out_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('status') border-red-500 @enderror" required>
                                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                                <option value="checked_out" {{ old('status', $booking->status) == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                                <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 p-4 bg-gray-50 rounded-md">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Durasi (Malam)</label>
                                    <p id="duration" class="text-lg font-semibold text-gray-900">0</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Harga per Malam</label>
                                    <p id="price_per_night" class="text-lg font-semibold text-gray-900">Rp 0</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Total Harga</label>
                                    <p id="total_price" class="text-lg font-semibold text-green-600">Rp 0</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('notes') border-red-500 @enderror" placeholder="Tambahkan catatan khusus...">{{ old('notes', $booking->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('bookings.index') }}" class="mr-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Kembali
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Pemesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roomSelect = document.getElementById('room_id');
            const checkInInput = document.getElementById('check_in_date');
            const checkOutInput = document.getElementById('check_out_date');
            const durationDisplay = document.getElementById('duration');
            const priceDisplay = document.getElementById('price_per_night');
            const totalDisplay = document.getElementById('total_price');

            function calculatePrice() {
                const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                const pricePerNight = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) || 0 : 0;
                const checkIn = new Date(checkInInput.value);
                const checkOut = new Date(checkOutInput.value);

                if (checkIn && checkOut && checkOut > checkIn) {
                    const duration = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                    const total = duration * pricePerNight;

                    durationDisplay.textContent = duration;
                    priceDisplay.textContent = 'Rp ' + pricePerNight.toLocaleString('id-ID');
                    totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    durationDisplay.textContent = '0';
                    priceDisplay.textContent = 'Rp 0';
                    totalDisplay.textContent = 'Rp 0';
                }
            }

            // Set minimum check-out date when check-in changes
            checkInInput.addEventListener('change', function() {
                if (this.value) {
                    const minCheckOut = new Date(this.value);
                    minCheckOut.setDate(minCheckOut.getDate() + 1);
                    checkOutInput.min = minCheckOut.toISOString().split('T')[0];
                }
                calculatePrice();
            });

            checkOutInput.addEventListener('change', calculatePrice);
            roomSelect.addEventListener('change', calculatePrice);

            // Initial calculation
            calculatePrice();
        });
    </script>
</x-app-layout>
