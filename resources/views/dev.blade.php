<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Developer Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            '50': '#f8fafc',
                            '100': '#f1f5f9',
                            '200': '#e2e8f0',
                            '300': '#cbd5e1',
                            '400': '#94a3b8',
                            '500': '#64748b',
                            '600': '#475569',
                            '700': '#334155',
                            '800': '#1e293b',
                            '900': '#0f172a',
                            '950': '#020617',
                        },
                    },
                    animation: {
                        'glow': 'glow 3s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        glow: {
                            '0%': { boxShadow: '0 0 5px rgba(99, 102, 241, 0.5)' },
                            '100%': { boxShadow: '0 0 20px rgba(99, 102, 241, 0.8)' },
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        .glow-card {
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
            transition: box-shadow 0.3s ease;
        }

        .glow-card:hover {
            box-shadow: 0 0 25px rgba(99, 102, 241, 0.1);
        }

        .animated-gradient {
            background-size: 200% 200%;
            animation: gradient-shift 6s ease infinite;
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(20, 20, 40, 0.7);
        }

        /* Ensure text doesn't overflow in table cells */
        td {
            max-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Add tooltip behavior for truncated text */
        .truncate-cell {
            position: relative;
        }

        .truncate-cell:hover::after {
            content: attr(data-full-text);
            position: absolute;
            left: 0;
            top: 100%;
            background: #1f2937;
            padding: 8px;
            border-radius: 4px;
            z-index: 10;
            white-space: normal;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 300px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-200 min-h-screen">
<div class="container mx-auto px-6 py-10">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                /Developer Admin
            </h1>
            <p class="text-gray-400 mt-2">Manage your local development environment</p>
        </div>
        <!-- Status Alert -->
        <div id="statusAlert" class="p-4 rounded-xl glass-effect border border-opacity-20 transform transition-all duration-500 scale-100"></div>

        <div class="mt-4 md:mt-0 flex space-x-3">
            <button class="bg-indigo-700 hover:bg-indigo-600 py-2 px-4 rounded-lg text-indigo-100 transition-all duration-300 flex items-center shadow-lg shadow-indigo-900/20">
                <i class="fas fa-sync-alt mr-2"></i> Refresh
            </button>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-6">
        <!-- Stacked Cards (Tower) -->
        <div class="w-full md:w-1/3">
            <div class="grid grid-cols-1 gap-6">
                <!-- Migration Card -->
                <div
                    id="migration-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="updateTable('migrations')"
                >
                    <div class="w-12 h-12 rounded-lg bg-indigo-700 flex items-center justify-center mr-4">
                        <i class="fas fa-database text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Migrations</h3>
                        <p class="text-indigo-400 font-semibold text-xl">{{ count($migrations) }} Total</p>
                    </div>
                </div>

                <!-- Seeder Card -->
                <div
                    id="seeder-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="updateTable('seeders')"
                >
                    <div class="w-12 h-12 rounded-lg bg-green-700 flex items-center justify-center mr-4">
                        <i class="fas fa-seedling text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Seeders</h3>
                        <p class="text-green-400 font-semibold text-xl">{{ count($seeders) }} Available</p>
                    </div>
                </div>

                <!-- Cache Types Card -->
                <div
                    id="cache-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="updateTable('cache')"
                >
                    <div class="w-12 h-12 rounded-lg bg-purple-700 flex items-center justify-center mr-4">
                        <i class="fas fa-bolt text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Cache Types</h3>
                        <p class="text-purple-400 font-semibold text-xl">{{ count($cacheInfo) }} Types</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="w-full md:w-2/3">
            <div class="bg-gray-800 rounded-xl p-6 shadow-lg">
                <h3 id="table-title" class="text-lg font-semibold text-gray-100 mb-4">Migrations</h3>
                <table id="dynamic-table" class="w-full text-gray-100">
                    <thead>
                    <tr class="border-b border-gray-700">
                        <th class="py-2 px-4 text-left">Column 1</th>
                        <th class="py-2 px-4 text-left">Column 2</th>
                        <th class="py-2 px-4 text-left">Column 3</th>
                    </tr>
                    </thead>
                    <tbody id="table-body">
                    <!-- Table rows will be dynamically inserted here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-6">
        <!-- Stacked Cards (Tower) -->
        <div class="w-full md:w-1/3">
            <div class="grid grid-cols-1 gap-6">
                <!-- Migration Card -->
                <div
                    id="migration-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="showTable('migrations')"
                >
                    <div class="w-12 h-12 rounded-lg bg-indigo-700 flex items-center justify-center mr-4">
                        <i class="fas fa-database text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Migrations</h3>
                        <p class="text-indigo-400 font-semibold text-xl">{{ count($migrations) }} Total</p>
                    </div>
                </div>

                <!-- Seeder Card -->
                <div
                    id="seeder-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="showTable('seeders')"
                >
                    <div class="w-12 h-12 rounded-lg bg-green-700 flex items-center justify-center mr-4">
                        <i class="fas fa-seedling text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Seeders</h3>
                        <p class="text-green-400 font-semibold text-xl">{{ count($seeders) }} Available</p>
                    </div>
                </div>

                <!-- Cache Types Card -->
                <div
                    id="cache-card"
                    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
                    onclick="showTable('cache')"
                >
                    <div class="w-12 h-12 rounded-lg bg-purple-700 flex items-center justify-center mr-4">
                        <i class="fas fa-bolt text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-100">Cache Types</h3>
                        <p class="text-purple-400 font-semibold text-xl">{{ count($cacheInfo) }} Types</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="w-full md:w-2/3">
            <!-- Migrations Table -->
            <div id="migrations-table" class="bg-gray-800 rounded-xl p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-gray-100 mb-4">Migrations</h3>
                <table class="w-full text-gray-100">
                    <thead>
                    <tr class="border-b border-gray-700">
                        <th class="py-2 px-4 text-left">Migration Name</th>
                        <th class="py-2 px-4 text-left">Status</th>
                        <th class="py-2 px-4 text-left">Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Migration 1</td>
                        <td class="py-2 px-4">Pending</td>
                        <td class="py-2 px-4">2023-10-01</td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Migration 2</td>
                        <td class="py-2 px-4">Completed</td>
                        <td class="py-2 px-4">2023-10-02</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <!-- Seeders Table -->
            <div id="seeders-table" class="bg-gray-800 rounded-xl p-6 shadow-lg hidden">
                <h3 class="text-lg font-semibold text-gray-100 mb-4">Seeders</h3>
                <table class="w-full text-gray-100">
                    <thead>
                    <tr class="border-b border-gray-700">
                        <th class="py-2 px-4 text-left">Seeder Name</th>
                        <th class="py-2 px-4 text-left">Status</th>
                        <th class="py-2 px-4 text-left">Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Seeder 1</td>
                        <td class="py-2 px-4">Pending</td>
                        <td class="py-2 px-4">2023-10-01</td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Seeder 2</td>
                        <td class="py-2 px-4">Completed</td>
                        <td class="py-2 px-4">2023-10-02</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <!-- Cache Types Table -->
            <div id="cache-table" class="bg-gray-800 rounded-xl p-6 shadow-lg hidden">
                <h3 class="text-lg font-semibold text-gray-100 mb-4">Cache Types</h3>
                <table class="w-full text-gray-100">
                    <thead>
                    <tr class="border-b border-gray-700">
                        <th class="py-2 px-4 text-left">Cache Type</th>
                        <th class="py-2 px-4 text-left">Size</th>
                        <th class="py-2 px-4 text-left">Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Cache Type 1</td>
                        <td class="py-2 px-4">10MB</td>
                        <td class="py-2 px-4">2023-10-01</td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-4">Cache Type 2</td>
                        <td class="py-2 px-4">5MB</td>
                        <td class="py-2 px-4">2023-10-02</td>
                    </tr>
                    </tbody>
                </table>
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

    <!-- Main Content -->
    <div class="grid grid-cols-1 gap-8">
        <!-- Migrations Section -->
        <div class="glow-card bg-gray-800 rounded-xl shadow-xl">
            <div class="bg-gradient-to-r from-indigo-800 to-blue-700 animated-gradient p-5 rounded-t-xl flex items-center">
                <i class="fas fa-database text-white text-xl mr-3"></i>
                <h2 class="text-xl font-semibold text-white">Database Migrations</h2>
            </div>
            <div class="p-5">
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
                                        onclick="runMigration('{{ $migration['filename'] }}', 'up')"
                                        class="migrate-up-btn text-white bg-gradient-to-r from-green-700 to-green-600 hover:from-green-600 hover:to-green-500 py-1.5 px-3 rounded-lg text-sm transition-all mr-2 shadow-lg shadow-green-900/20 {{ $migration['applied'] ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ $migration['applied'] ? 'disabled' : '' }}
                                    >
                                        <i class="fas fa-arrow-up mr-1"></i> Migrate
                                    </button>
                                    <button
                                        onclick="runMigration('{{ $migration['filename'] }}', 'down')"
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-4">
            <!-- Seeders Section -->
            <div class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-green-800 to-green-600 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-seedling text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Database Seeders</h2>
                </div>
                <div class="p-5">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                            <tr class="border-b border-gray-700 text-left">
                                <th class="pb-4 pl-4 pr-6 text-sm font-medium text-gray-400 uppercase tracking-wider">Seeder</th>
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
                                        <button
                                            onclick="runSeeder('{{ $seeder['class'] }}')"
                                            class="text-white bg-gradient-to-r from-blue-700 to-blue-600 hover:from-blue-600 hover:to-blue-500 py-1.5 px-4 rounded-lg text-sm transition-all shadow-lg shadow-blue-900/20"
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
            <div class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-purple-800 to-purple-600 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-bolt text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Cache Management</h2>
                </div>
                <div class="p-5">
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
                                            onclick="clearCache('{{ $key }}')"
                                            class="text-white bg-gradient-to-r from-yellow-700 to-amber-600 hover:from-yellow-600 hover:to-amber-500 py-1.5 px-4 rounded-lg text-sm transition-all shadow-lg shadow-amber-900/20"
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
</div>

<script src="{{asset('js/devPanel.js')}}"></script>
</body>
</html>
