<div class="min-h-screen flex items-center justify-center bg-gray-50 py-10">
    <div class="bg-white shadow-lg rounded-lg max-w-xl w-full p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Form Profiling</h2>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-6 text-center font-medium">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit.prevent="submit" class="space-y-5">
            @foreach ($fields as $field)
                <div class="space-y-1">
                    <label class="block text-gray-700 font-medium">{{ $field->field_label }}</label>

                    @if ($field->field_type === 'text')
                        <input type="text" wire:model="formData.{{ $field->field_name }}"
                               class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    @elseif ($field->field_type === 'select')
                        <select wire:model="formData.{{ $field->field_name }}"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                            <option value="">Select an option</option>
                            @foreach($field->options as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    @elseif ($field->field_type === 'email')
                        <input type="email" wire:model="formData.{{ $field->field_name }}"
                               class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    @elseif ($field->field_type === 'number')
                        <input type="number" wire:model="formData.{{ $field->field_name }}"
                               class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    @elseif ($field->field_type === 'date')
                        <input type="date" wire:model="formData.{{ $field->field_name }}"
                               class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    @endif

                    @error("formData.{$field->field_name}")
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-md shadow-md hover:bg-blue-700 transition">
                Submit
            </button>
        </form>
    </div>
</div>
