
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-black p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black">User Management</h2>
                    <a href="{{ route('admin.users.create') }}" class="bg-black text-white px-4 py-2 font-bold">Create User</a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-black">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-black px-4 py-2 text-left">Name</th>
                            <th class="border border-black px-4 py-2 text-left">Email</th>
                            <th class="border border-black px-4 py-2 text-left">Roles</th>
                            <th class="border border-black px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="border border-black px-4 py-2">{{ $user->name }}</td>
                            <td class="border border-black px-4 py-2">{{ $user->email }}</td>
                            <td class="border border-black px-4 py-2">
                                {{ $user->roles->pluck('name')->implode(', ') }}
                            </td>
                            <td class="border border-black px-4 py-2">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 underline">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
