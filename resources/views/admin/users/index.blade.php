<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-[#EDEDEC] leading-tight">
                {{ __('Users Management') }}
            </h2>
            <a href="{{ route('admin.users.create') }}" class="bg-[#161615] border border-[#3E3E3A] text-[#EDEDEC] px-4 py-2 text-sm font-medium hover:bg-[#2a2a2a] transition duration-150">
                {{ __('Create User') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#161615] overflow-hidden shadow-sm">
                <div class="p-6 text-[#EDEDEC]">
                    <!-- Search Bar -->
                    <div class="mb-8">
                        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full">
                            <div class="w-full sm:w-64">
                                <input 
                                    type="text" 
                                    name="name" 
                                    value="{{ request('name') }}" 
                                    placeholder="Search by name..." 
                                    class="bg-[#161615] border border-[#3E3E3A] text-[#EDEDEC] placeholder-gray-500 focus:border-[#EDEDEC] focus:ring-[#EDEDEC] rounded-none w-full px-4 py-2"
                                >
                            </div>
                            <div class="w-full sm:w-48">
                                <select name="role" class="bg-[#161615] border border-[#3E3E3A] text-[#EDEDEC] focus:border-[#EDEDEC] focus:ring-[#EDEDEC] rounded-none w-full px-4 py-2 appearance-none">
                                    <option value="">All Roles</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="submit" class="bg-[#161615] border border-[#3E3E3A] text-[#EDEDEC] px-4 py-2 hover:bg-[#2a2a2a] transition duration-150 flex-1 sm:flex-none">
                                    Search
                                </button>
                                @if(request('name') || request('role'))
                                    <a href="{{ route('admin.users.index') }}" class="bg-[#161615] border border-[#3E3E3A] text-gray-400 px-4 py-2 hover:text-[#EDEDEC] transition duration-150 text-center flex-1 sm:flex-none">
                                        Clear
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    <table class="min-w-full divide-y divide-[#3E3E3A]">
                        <thead class="bg-[#0a0a0a]">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Roles</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#3E3E3A]">
                            @forelse ($users as $user)
                                <tr class="hover:bg-[#2a2a2a] transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#EDEDEC]">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#EDEDEC]">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#EDEDEC]">
                                        @foreach ($user->roles as $role)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-[#2a2a2a] text-gray-300">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-indigo-400 hover:text-indigo-300 mr-4">Edit</a>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400">
                                        No users found matching your search.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>