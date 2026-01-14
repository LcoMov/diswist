@extends('admin.layouts.app')

@section('header')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-slate-600"><i
                class="bi bi-arrow-left"></i></a>
        <span>Detail Pengguna: {{ $user->name }}</span>
    </div>
@endsection

@section('content')

    <!-- User Info -->
    <div class="bg-white rounded-2xl p-6 shadow-lg shadow-indigo-50 border border-indigo-50 mb-8">
        <div class="flex items-start gap-6">
            <div
                class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 text-2xl font-bold">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800">{{ $user->name }}</h3>
                <p class="text-gray-500">{{ $user->email }}</p>
                <div class="flex gap-4 mt-2 text-sm text-gray-500">
                    <span class="flex items-center gap-1"><i class="bi bi-calendar"></i> Bergabung:
                        {{ $user->created_at->format('d M Y') }}</span>
                    <span class="flex items-center gap-1"><i class="bi bi-ticket-perforated"></i> Total Pesanan:
                        {{ $user->bookings->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking History -->
    <div class="bg-white rounded-2xl p-8 shadow-lg shadow-indigo-50 border border-indigo-50">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">Riwayat Pesanan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-left text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="pb-4">Tanggal Trip</th>
                        <th class="pb-4">Paket/Tujuan</th>
                        <th class="pb-4">Total Biaya</th>
                        <th class="pb-4">Metode Pembayaran</th>
                        <th class="pb-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($user->bookings as $booking)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 text-sm text-gray-600">{{ $booking->travel_date }}</td>
                                    <td class="py-4 text-sm font-bold text-gray-800">{{ $booking->package_name }}</td>
                                    <td class="py-4 text-sm font-bold text-gray-800">
                                        Rp {{ number_format((float) preg_replace('/[^0-9]/', '', $booking->total_price), 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 text-sm text-gray-600">{{ $booking->payment_method }}</td>
                                    <td class="py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                            {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                        ($booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">User ini belum melakukan pemesanan apapun.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection