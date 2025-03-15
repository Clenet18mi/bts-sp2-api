<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Developer Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{asset('js/tailwindConfig.js')}}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="{{asset("css/devPanel.css")}}" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-200 min-h-screen">
<div class="container mx-auto py-10">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                /Developer
            </h1>
            <p class="text-gray-400 mt-2">Manage your local development environment</p>
        </div>
        <button id="refresh-button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
    </div>

    <div class="flex flex-col md:flex-row gap-6">
        <!-- Stacked Cards -->
        <div class="w-full md:w-1/3">
            <div class="grid grid-cols-1 gap-6">
                <!-- Migration Card -->
                <x-card
                    id="migration-card"
                    icon="fas fa-database"
                    iconColor="bg-indigo-700"
                    title="Migrations"
                    count="{{ count($migrations) }}"
                    countColor="indigo"
                    countText="Total"
                    onClick="showTable('migrations')"
                />

                <!-- Seeder Card -->
                <x-card
                    id="seeder-card"
                    icon="fas fa-seedling"
                    iconColor="bg-green-700"
                    title="Seeders"
                    count="{{ count($seeders) }}"
                    countColor="green"
                    countText="Available"
                    onClick="showTable('seeders')"
                />

                <!-- Cache Types Card -->
                <x-card
                    id="cache-card"
                    icon="fas fa-bolt"
                    iconColor="bg-purple-700"
                    title="Cache Types"
                    count="{{ count($cacheInfo) }}"
                    countColor="purple"
                    countText="Types"
                    onClick="showTable('cache')"
                />

                <!-- Terminal Card -->
                <x-card
                    id="terminal-card"
                    icon="fas fa-terminal"
                    iconColor="bg-gray-700"
                    title="Terminal"
                    count="Console Access"
                    countColor="gray"
                    countText="Console Access"
                    onClick="showTable('terminal')"
                />

                <div class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg">
                    <div class="flex-1 space-y-3">
                        <div class="text-sm text-gray-400">
                            <span class="font-medium">Environment:</span>
                            <span class="ml-1 text-gray-300">{{ config('app.env') }}</span>
                        </div>
                        <div class="text-sm text-gray-400">
                            <span class="font-medium">Seed:</span>
                            <span class="ml-1 text-gray-300">{{ config('app.env_seed') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="w-full md:w-2/3">
            <!-- Terminal Section -->
            <div id="terminal-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-gray-800 to-gray-700 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-terminal text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Console Terminal</h2>
                </div>
                <div class="p-5">
                    <div class="bg-gray-900 rounded-lg px-3 py-1 mb-1 text-xs text-gray-400">
                        <i class="fas fa-folder mr-1"></i> Working directory: <span id="current-directory">{{ base_path() }}</span>
                    </div>
                    <div class="terminal-container bg-gray-950 rounded-lg p-3 font-mono text-sm" style="height: 400px; overflow-y: auto;">
                        <div id="terminal-output" class="text-gray-300 mb-2">
                            <div class="text-green-400">Welcome to Laravel Developer Console</div>
                            <div class="text-gray-500">Type 'help' for available commands</div>
                            <div class="text-yellow-400">Commands will run from project root directory</div>
                        </div>
                        <div class="terminal-input-line flex">
                            <span class="text-green-400 mr-2">$</span>
                            <input type="text" id="terminal-input" class="bg-transparent text-gray-200 focus:outline-none flex-grow" autocomplete="off" spellcheck="false">
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-xs text-gray-500">Popular Laravel commands:</div>
                        <div class="flex flex-wrap mt-2 gap-2">
                            <button onclick="runCommand('php artisan migrate:status')" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">migrate:status</button>
                            <button onclick="runCommand('php artisan migrate:fresh --seed')" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">fresh migration + seed</button>
                            <button onclick="runCommand('php artisan route:list')" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">route:list</button>
                            <button onclick="runCommand('php artisan config:clear')" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">config:clear</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Migrations Section -->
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
                                <tr id="migration-{{ str_replace('.php', '', $migration['filename']) }}" class="group hover:bg-gray-700/50">
                                    <td class="py-4 pl-4 pr-6 text-sm font-medium text-gray-200 truncate-cell" data-full-text="{{ $migration['name'] }}">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 rounded-full {{ $migration['applied'] ? 'bg-green-500' : 'bg-yellow-500' }} mr-3 flex-shrink-0"></div>
                                            <span class="truncate">{{ $migration['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-sm">
                                        @if($migration['applied'])
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                                Applied
                                            </span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900/50 text-yellow-300">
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

            <!-- Seeders Section -->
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

            <!-- Cache Section -->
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
        </div>
    </div>

    <!-- JavaScript to Show/Hide Tables -->
    <script>
        function showTable(type) {
            // Hide all tables
            document.querySelectorAll('[id$="-table"]').forEach((table) => {
                table.classList.add("hidden");
            });

            // Show the selected table
            const selectedTable = document.getElementById(`${type}-table`);
            if (selectedTable) {
                selectedTable.classList.remove("hidden");
            }
        }

        // Initialize by showing the migrations table
        showTable("migrations");
    </script>
</div>

<script src="{{asset('js/devPanel.js')}}"></script>
</body>
</html>
