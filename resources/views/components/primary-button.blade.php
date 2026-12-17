<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#4A2511] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#F5B700] hover:text-[#3A1C0A] focus:bg-[#5C2D0C] active:bg-[#3B1D0A] focus:outline-none focus:ring-2 focus:ring-[#F5B700] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
