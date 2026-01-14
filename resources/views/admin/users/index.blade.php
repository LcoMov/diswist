@extends('admin.layouts.app')

@section('header', 'Data Pengguna')

@section('content')
    <div class="bg-white rounded-2xl p-8 shadow-lg shadow-indigo-50 border border-indigo-50">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">Daftar Pengguna / User</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-left text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="pb-4">No</th>
                        <th class="pb-4">User</th>
                        <th class="pb-4">Email</th>
                        <th class="pb-4">Terdaftar Sejak</th>
                        <th class="pb-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 text-gray-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-gray-800 text-sm">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-4 text-center">
                                <a href="{{ route('admin.users.show', $user->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-white bg-primary hover:bg-blue-700 px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="bi bi-eye-fill"></i> Detail & Pesanan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">Belum ada user yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection