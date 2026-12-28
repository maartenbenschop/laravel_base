
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-black p-6">
                <h2 class="text-2xl font-bold text-black mb-6">Edit User</h2>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border border-black p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border border-black p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black font-bold mb-1">Roles</label>
                        <div class="border border-black p-2">
                            @foreach($roles as $role)
                            <div class="flex items-center mb-2">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}" {{ in_array($role->id, $userRoles) ? 'checked' : '' }} class="mr-2">
                                <label for="role_{{ $role->id }}">{{ $role->name }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="bg-black text-white px-4 py-2 font-bold">Update User</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
