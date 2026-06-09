@props(['name', 'options', 'value' => '', 'placeholder' => 'Please select', 'required' => false])

<div x-data="{ 
    open: false, 
    selectedLabel: '', 
    selectedValue: '{{ $value }}',
    options: {{ json_encode($options) }},
    init() {
        const found = this.options.find(opt => opt.value == this.selectedValue);
        if (found) {
            this.selectedLabel = found.label;
        } else {
            this.selectedLabel = '{{ $placeholder }}';
        }
    },
    select(option) {
        this.selectedLabel = option.label;
        this.selectedValue = option.value;
        this.open = false;
        // Dispatch event for any parent listeners
        this.$dispatch('change', this.selectedValue);
    }
}" 
class="relative w-full">
    
    <!-- Hidden Input for Form Submission -->
    <input type="hidden" name="{{ $name }}" :value="selectedValue" {{ $required ? 'required' : '' }}>

    <!-- Trigger Button -->
    <button 
        @click="open = !open" 
        type="button"
        class="w-full flex items-center justify-between text-left bg-white rounded-base shadow px-3 py-2 text-sm focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200"
        :class="{'shadow-md bg-gray-50': open}"
    >
        <span x-text="selectedLabel" :class="selectedValue === '' ? 'text-gray-400' : 'text-gray-900'"></span>
        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        class="absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-2xl shadow-2xl p-2 focus:outline-none"
        style="display: none;"
    >
        <div class="max-h-60 overflow-y-auto custom-scrollbar flex flex-col gap-1.5">
            <template x-for="option in options" :key="option.value">
                <div 
                    @click="select(option)"
                    class="group flex items-center px-4 py-2.5 text-sm cursor-pointer rounded-xl transition-all duration-150"
                    :class="selectedValue == option.value ? 'bg-gray-100 text-gray-900 font-medium' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900'"
                >
                    <span x-text="option.label" class="flex-grow"></span>
                    <svg x-show="selectedValue == option.value" class="w-4 h-4 text-gray-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
            </template>
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e5e7eb;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #d1d5db;
}
</style>
