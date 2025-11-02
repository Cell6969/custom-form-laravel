<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-xl w-full">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Configure Form</h2>

        <table class="w-full text-sm border-collapse">
            <thead>
            <tr class="bg-gray-100 border-b border-gray-300">
                <th class="p-3 text-left text-gray-600 font-medium">Label</th>
                <th class="p-3 text-left text-gray-600 font-medium">Type</th>
                <th class="p-3 text-left text-gray-600 font-medium">Required</th>
                <th class="p-3 text-left text-gray-600 font-medium">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($fields as $field)
                <tr class="hover:bg-gray-50 transition duration-200 {{ $loop->even ? 'bg-gray-50' : '' }}">
                    <td class="p-3 text-gray-700">{{ $field['field_label'] }}</td>
                    <td class="p-3 text-gray-700 capitalize">{{ $field['field_type'] }}</td>
                    <td class="p-3 text-gray-700">{{ $field['is_required'] ? 'Yes' : 'No' }}</td>
                    <td class="p-3">
                        <button wire:click="deleteField({{ $field['id'] }})"
                                class="text-red-500 hover:text-red-700 font-medium transition">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>


        <div class="mt-8 space-y-4">
            <input type="text" wire:model="newField.field_label" placeholder="Field Label"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none transition">

            <input type="text" wire:model="newField.field_name" placeholder="Field Name"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none transition">

            <select wire:model="newField.field_type" wire:change="$refresh"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none transition">
                <option value="text">Text</option>
                <option value="select">Select</option>
            </select>

            @if (data_get($newField, 'field_type') === 'select')
                <textarea wire:model="newField.options" placeholder="Enter options separated by comma"
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none transition"></textarea>
            @endif

            <label class="flex items-center space-x-2 text-gray-700">
                <input type="checkbox" wire:model="newField.is_required" class="accent-blue-500">
                <span>Required</span>
            </label>

            <div class="flex justify-between items-center">
                <button wire:click="addField"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition">
                    Add Field
                </button>
                <a href="/"
                   class="text-blue-500 hover:text-blue-700 font-medium transition">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
