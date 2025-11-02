<div class="p-6 flex flex-col items-center">
    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-6xl overflow-x-auto">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Data Profiling</h2>

        <table class="w-full text-sm border-collapse rounded-lg overflow-hidden">
            <thead class="sticky top-0 bg-gradient-to-r from-indigo-100 to-purple-100">
            <tr>
                <th class="p-3 text-left text-gray-700 uppercase tracking-wider">ID</th>
                <th class="p-3 text-left text-gray-700 uppercase tracking-wider">Payload</th>
                <th class="p-3 text-left text-gray-700 uppercase tracking-wider">Submitted At</th>
                <th class="p-3 text-left text-gray-700 uppercase tracking-wider">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($formDatas as $data)
                <tr class="odd:bg-gray-50 even:bg-white hover:bg-indigo-50 transition duration-150">
                    <td class="p-3">{{ $data->id }}</td>
                    <td class="p-3 text-gray-700 flex flex-wrap gap-2">
                        @php
                            $payloadItems = collect($data->payload)->take(4);
                            $remaining = max(count($data->payload) - 4, 0);
                        @endphp

                        @foreach($payloadItems as $key => $value)
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">
                                <strong>{{ $key }}:</strong> {{ $value }}
                            </span>
                        @endforeach

                        @if($remaining > 0)
                            <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded-full">
                                +{{ $remaining }} more
                            </span>
                        @endif
                    </td>
                    <td class="p-3 text-gray-600">{{ $data->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-3 flex space-x-2">
                        <button
                            wire:click="deleteData({{ $data->id }})"
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-sm flex items-center space-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Delete</span>
                        </button>

                        <button
                            wire:click="exportDocx({{ $data->id }})"
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-full text-sm flex items-center space-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Export DOCX</span>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="p-3 text-center text-gray-500" colspan="4">No data submitted yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
