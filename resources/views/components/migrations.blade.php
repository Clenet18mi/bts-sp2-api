<div id="migrations-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
    <div class="bg-gradient-to-r from-indigo-800 to-blue-700 animated-gradient p-5 rounded-t-xl flex items-center">
        <i class="fas fa-database text-white text-xl mr-3"></i>
        <h2 class="text-xl font-semibold text-white">Database Migrations</h2>
    </div>
    <div class="p-5 max-h-[600px] overflow-y-auto">
        <div id="migrationsTable" class="overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-700 text-left">
                    <th class="pb-4 pl-4 pr-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Migration</th>
                    <th class="pb-4 px-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="pb-4 px-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/30">
                @foreach($migrations as $migration)
                    <tr id="migration-{{ str_replace('.php', '', $migration['filename']) }}"
                        class="group hover:bg-gray-700/50">
                        <td class="py-4 pl-4 pr-6 text-sm font-medium text-gray-200 truncate-cell"
                            data-full-text="{{ $migration['name'] }}">
                            <div class="flex items-center">
                                <div
                                    class="w-2 h-2 rounded-full {{ $migration['applied'] ? 'bg-green-500' : 'bg-yellow-500' }} mr-3 flex-shrink-0"></div>
                                <span class="truncate">{{ $migration['name'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm">
                            @if($migration['applied'])
                                <span
                                    class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                                Applied
                                            </span>
                            @else
                                <span
                                    class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900/50 text-yellow-300">
                                                Pending
                                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-sm font-medium whitespace-nowrap">
                            <button
                                data-migration="{{ $migration['filename'] }}"
                                data-action="up"
                                class="migrate-up-btn text-white bg-gradient-to-r from-green-700 to-green-600 hover:from-green-600 hover:to-green-500 py-1.5 px-3 rounded-lg text-sm transition-all mr-2 shadow-lg shadow-green-900/20 {{ $migration['applied'] ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $migration['applied'] ? 'disabled' : '' }}
                            >
                                <i class="fas fa-arrow-up mr-1"></i> Migrate
                            </button>
                            <button
                                data-migration="{{ $migration['filename'] }}"
                                data-action="down"
                                class="migrate-down-btn text-white bg-gradient-to-r from-red-700 to-red-600 hover:from-red-600 hover:to-red-500 py-1.5 px-3 rounded-lg text-sm transition-all shadow-lg shadow-red-900/20 {{ !$migration['applied'] ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ !$migration['applied'] ? 'disabled' : '' }}
                            >
                                <i class="fas fa-arrow-down mr-1"></i> Rollback
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
