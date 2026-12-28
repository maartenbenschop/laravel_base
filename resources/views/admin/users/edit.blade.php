<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#EDEDEC] leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#161615] p-8 shadow-sm">
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="mt-6">
                        <h3 class="text-md font-medium text-[#EDEDEC] mb-4">{{ __('Roles') }}</h3>
                        <div class="space-y-2">
                            @foreach($roles as $role)
                                <div class="flex items-center">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->name }}" {{ in_array($role->name, $userRoles) ? 'checked' : '' }} class="rounded border-[#3E3E3A] bg-[#161615] text-indigo-600 focus:ring-indigo-500">
                                    <label for="role_{{ $role->name }}" class="ms-2 text-sm text-[#EDEDEC]">
                                        {{ $role->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('roles')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update User') }}</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-400 hover:text-[#EDEDEC]">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>