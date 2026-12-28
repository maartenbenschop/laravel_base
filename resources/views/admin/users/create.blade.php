
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-black p-6">
                <h2 class="text-2xl font-bold text-black mb-6">Create New User</h2>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Name</label>
                        <input type="text" name="name" class="w-full border border-black p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Email</label>
                        <input type="email" name="email" class="w-full border border-black p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Password</label>
                        <input type="password" name="password" class="w-full border border-black p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Roles</label>
                        <div class="border border-black p-2">
                            @foreach($roles as $role)
                            <div class="flex items-center mb-2">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}" class="mr-2">
                                <label for="role_{{ $role->id }}">{{ $role->name }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="bg-black text-white px-4 py-2 font-bold">Save User</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
