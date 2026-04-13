<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in as Admin!") }}
                </div>
            </div>

            {{-- Approved User Table --}}
            <div class="bg-white mt-6 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-bold text-lg">
                    Daftar User
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white divide-y divide-gray-200">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">Nama</th>
                                <th class="px-6 py-3 text-left">Email</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $user->name }}</td>
                                    <td class="px-6 py-4">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($user->status === 'approve')
                                            <span class="px-2 py-1 text-green-700 bg-green-100 rounded-full text-xs font-medium">Approved</span>
                                        @elseif ($user->status === 'reject')
                                            <span class="px-2 py-1 text-red-700 bg-red-100 rounded-full text-xs font-medium">Rejected</span>
                                        @else
                                            <span class="px-2 py-1 text-yellow-700 bg-yellow-100 rounded-full text-xs font-medium">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        @if ($user->status === 'pending')
                                            <a href="{{ route('admin.approveUser', $user->id) }}"
                                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-medium">Approve</a>
                                            <a href="{{ route('admin.rejectUser', $user->id) }}"
                                               class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-medium">Reject</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
