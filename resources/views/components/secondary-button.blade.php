<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-[#161615] border border-[#3E3E3A] rounded-md font-semibold text-xs text-[#EDEDEC] uppercase tracking-widest shadow-sm hover:bg-[#2a2a2a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
