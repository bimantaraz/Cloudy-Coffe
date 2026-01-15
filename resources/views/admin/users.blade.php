<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
            User Management
        </h2>
        <p class="text-sm text-[#A0826D] mt-1">Manage all registered customers</p>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-[#6B5437]">All Users</h3>
                        <p class="text-sm text-[#A0826D]">Total: {{ $users->total() }} users</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#F5EDE0]">
                                <th class="text-left py-3 px-2 text-xs font-semibold text-[#A0826D] uppercase">ID</th>
                                <th class="text-left py-3 px-2 text-xs font-semibold text-[#A0826D] uppercase">Name</th>
                                <th class="text-left py-3 px-2 text-xs font-semibold text-[#A0826D] uppercase">Email</th>
                                <th class="text-left py-3 px-2 text-xs font-semibold text-[#A0826D] uppercase">Role</th>
                                <th class="text-left py-3 px-2 text-xs font-semibold text-[#A0826D] uppercase">Registered</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($users as $user)
                            <tr class="border-b border-[#F5EDE0] hover:bg-[#FFF8F0] transition">
                                <td class="py-4 px-2 font-medium text-[#6B5437]">#{{ $user->id }}</td>
                                <td class="py-4 px-2 text-[#6B5437]">{{ $user->name }}</td>
                                <td class="py-4 px-2 text-[#A0826D]">{{ $user->email }}</td>
                                <td class="py-4 px-2">
                                    <span class="px-3 py-1 bg-[#F5EDE0] text-[#8B6F47] rounded-full text-xs font-medium">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="py-4 px-2 text-[#A0826D]">{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#A0826D]">No users found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
