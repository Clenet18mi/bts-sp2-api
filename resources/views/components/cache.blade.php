<div id="cache-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
    <div class="bg-gradient-to-r from-purple-800 to-purple-600 animated-gradient p-5 rounded-t-xl flex items-center">
        <i class="fas fa-bolt text-white text-xl mr-3"></i>
        <h2 class="text-xl font-semibold text-white">Cache Management</h2>
    </div>
    <div class="p-5 max-h-[500px] overflow-y-auto">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-700 text-left">
                    <th class="pb-4 pl-4 pr-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Cache Type</th>
                    <th class="pb-4 px-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Description</th>
                    <th class="pb-4 px-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/30">
                @foreach($cacheInfo as $key => $cache)
                    <tr class="group hover:bg-gray-700/50">
                        <td class="py-4 pl-4 pr-6 text-sm font-medium text-gray-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 rounded-full bg-purple-500 mr-3 flex-shrink-0"></div>
                                <span>{{ $cache['name'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-400 truncate-cell" data-full-text="{{ $cache['description'] }}">
                            <span class="truncate block">{{ $cache['description'] }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm font-medium whitespace-nowrap">
                            <button
                                data-cache-type="{{ $key }}"
                                class="clear-cache-btn text-white bg-gradient-to-r from-yellow-700 to-amber-600 hover:from-yellow-600 hover:to-amber-500 py-1.5 px-4 rounded-lg text-sm transition-all shadow-lg shadow-amber-900/20"
                            >
                                <i class="fas fa-broom mr-1"></i> Clear
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
