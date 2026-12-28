
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-black p-6">
                <h2 class="text-2xl font-bold text-black mb-6">Admin Dashboard</h2>
                <p class="text-black">Welcome to the administrative control panel.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.users.index') }}" class="bg-black text-white px-4 py-2 font-bold">Manage Users</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
