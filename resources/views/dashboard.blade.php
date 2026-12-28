<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#EDEDEC] leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#161615] overflow-hidden shadow-sm">
                <div class="p-6 text-[#EDEDEC]">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
