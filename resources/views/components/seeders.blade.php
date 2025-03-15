<div id="seeders-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
    <div class="bg-gradient-to-r from-green-800 to-green-600 animated-gradient p-5 rounded-t-xl flex items-center">
        <i class="fas fa-seedling text-white text-xl mr-3"></i>
        <h2 class="text-xl font-semibold text-white">Database Seeders</h2>
    </div>
    <div class="p-5 max-h-[500px] overflow-y-auto">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-700 text-left">
                    <th class="pb-4 pl-4 pr-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Seeder</th>
                    <th class="pb-4 pl-4 pr-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Count</th>
                    <th class="pb-4 px-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/30">
                @foreach($seeders as $seeder)
                    <tr class="group hover:bg-gray-700/50">
                        <td class="py-4 pl-4 pr-6 text-sm font-medium text-gray-200 truncate-cell" data-full-text="{{ $seeder['name'] }}">
                            <div class="flex items-center">
                                <div class="w-2 h-2 rounded-full bg-green-500 mr-3 flex-shrink-0"></div>
                                <span class="truncate">{{ $seeder['name'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm font-medium whitespace-nowrap">
                            <span class="truncate" id="Database\Seeders\{{ $seeder['name'] }}">{{ $seeder['row_count'] }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm font-medium whitespace-nowrap">
                            <button
                                data-seeder="{{ $seeder['class'] }}"
                                class="run-seeder-btn text-white bg-gradient-to-r from-blue-700 to-blue-600 hover:from-blue-600 hover:to-blue-500 py-1.5 px-4 rounded-lg text-sm transition-all shadow-lg shadow-blue-900/20"
                            >
                                <i class="fas fa-play mr-1"></i> Run Seeder
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
