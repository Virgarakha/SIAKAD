@props([
    'label' => 'Rentang Tanggal',
    'name' => 'date_range',
    'startDate' => null,
    'endDate' => null,
    'required' => false,
])

<div x-data="{
    startDate: '{{ $startDate }}',
    endDate: '{{ $endDate }}',
    showPicker: false,
    updateRange() {
        const input = this.$refs.input;
        if (this.startDate && this.endDate) {
            input.value = this.startDate + ' s/d ' + this.endDate;
        } else if (this.startDate) {
            input.value = this.startDate;
        } else {
            input.value = '';
        }
    }
}" {{ $attributes->merge(['class' => 'relative']) }}>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <div class="relative">
        <input
            x-ref="input"
            type="text"
            readonly
            @click="showPicker = !showPicker"
            placeholder="Pilih rentang tanggal"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer"
        >
        <span class="absolute right-3 top-1/2 -translate-y-1/2 mdi mdi-calendar text-gray-400"></span>
    </div>

    <input type="hidden" name="{{ $name }}_start" :value="startDate">
    <input type="hidden" name="{{ $name }}_end" :value="endDate">

    <div x-show="showPicker"
         @click.away="showPicker = false"
         x-transition
         class="absolute z-10 mt-2 bg-white border border-gray-300 rounded-lg shadow-lg p-4 w-80"
    >
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                <input
                    type="date"
                    x-model="startDate"
                    @change="updateRange()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Akhir</label>
                <input
                    type="date"
                    x-model="endDate"
                    :min="startDate"
                    @change="updateRange()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="flex justify-end space-x-2">
                <button
                    @click="startDate = ''; endDate = ''; updateRange(); showPicker = false"
                    type="button"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    Reset
                </button>
                <button
                    @click="showPicker = false"
                    type="button"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>
</div>
