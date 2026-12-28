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
                            @foreach ($users as $user)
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>