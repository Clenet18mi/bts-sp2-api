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
<div class="container mx-auto py-10">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                /Developer Admin
            </h1>
            <p class="text-gray-400 mt-2">Manage your local development environment</p>
        </div>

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
                <!-- Status Alert -->
                <div id="statusAlert" class="p-4 rounded-xl glass-effect border border-opacity-20 transform transition-all duration-500 scale-100"></div>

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
            <!-- Migrations Section -->
            <div id="migrations-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-indigo-800 to-blue-700 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-database text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Database Migrations</h2>
                </div>
                <div class="p-5 max-h-[500px] min-h-[500px] overflow-y-auto">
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

            <!-- Seeders Section -->
            <div id="seeders-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-green-800 to-green-600 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-seedling text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Database Seeders</h2>
                </div>
                <div class="p-5 max-h-[500px] min-h-[500px] overflow-y-auto">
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
            <div id="cache-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
                <div class="bg-gradient-to-r from-purple-800 to-purple-600 animated-gradient p-5 rounded-t-xl flex items-center">
                    <i class="fas fa-bolt text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Cache Management</h2>
                </div>
                <div class="p-5 max-h-[500px] min-h-[500px] overflow-y-auto">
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

<script>
    // Set up CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Show status message
    // Enhanced status message that reverts to default after displaying
    function showStatus(message, type) {
        const alertBox = $('#statusAlert');
        const statusMessage = $('#statusMessage');
        const originalMessage = statusMessage.text();

        // Store original classes
        const originalClasses = alertBox.attr('class');

        // Remove existing color classes
        alertBox.removeClass('bg-green-900/70 text-green-300 border-green-500/50 bg-red-900/70 text-red-300 border-red-500/50 bg-blue-900/70 text-blue-300 border-blue-500/50 bg-gray-800/70 text-gray-300 border-gray-500/50');

        // Determine color scheme based on message type
        if (type === 'success') {
            alertBox.addClass('bg-green-900/70 text-green-300 border-green-500/50');
        } else if (type === 'error') {
            alertBox.addClass('bg-red-900/70 text-red-300 border-red-500/50');
        } else if (type === 'info') {
            alertBox.addClass('bg-blue-900/70 text-blue-300 border-blue-500/50');
        }

        // Update the icon and content
        alertBox.html(`
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="bg-${type === 'success' ? 'green' : type === 'error' ? 'red' : type === 'info' ? 'blue' : 'gray'}-500/20 p-2 rounded-lg mr-3">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'info' ? 'info-circle' : 'terminal'} text-${type === 'success' ? 'green' : type === 'error' ? 'red' : type === 'info' ? 'blue' : 'gray'}-400 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-medium text-${type === 'success' ? 'green' : type === 'error' ? 'red' : type === 'info' ? 'blue' : 'gray'}-300">${type === 'success' ? 'Success' : type === 'error' ? 'Error' : type === 'info' ? 'Info' : 'Status'}</h3>
                    <p id="statusMessage">${message}</p>
                </div>
            </div>
        </div>
    `);

        // Add subtle pulse animation
        alertBox.addClass('animate-pulse');
        setTimeout(() => alertBox.removeClass('animate-pulse'), 1000);

        // Add sound effect (optional)
        const audioElement = document.createElement('audio');
        audioElement.src = type === 'success' ? '/audio/success.mp3' : type === 'error' ? '/audio/error.mp3' : '/audio/info.mp3';
        audioElement.volume = 0.2;
        audioElement.play().catch(e => console.log('Audio playback prevented: ' + e));

        // Revert to default message after delay
        setTimeout(() => {
            // Fade transition for text change
            alertBox.addClass('opacity-50');
            setTimeout(() => {
                // Restore default classes and message
                alertBox.removeClass('bg-green-900/70 text-green-300 border-green-500/50 bg-red-900/70 text-red-300 border-red-500/50 bg-blue-900/70 text-blue-300 border-blue-500/50 opacity-50')
                    .addClass('bg-gray-800/70 text-gray-300 border-gray-500/50');

                alertBox.html(`
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-gray-500/20 p-2 rounded-lg mr-3">
                            <i class="fas fa-terminal text-gray-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-300">Status</h3>
                            <p id="statusMessage">${DEFAULT_MESSAGE}</p>
                        </div>
                    </div>
                </div>
            `);
                alertBox.addClass('opacity-100');
            }, 300);
        }, 5000);
    }


    // Add to the runMigration function
    function runMigration(migration, action) {
        const migrationId = migration.replace('.php', '');
        const actionText = action === 'up' ? 'Migrating' : 'Rolling back';

        $.ajax({
            url: '{{ route("run.migration") }}',
            type: 'POST',
            data: {
                migration: migration,
                action: action
            },
            beforeSend: function() {
                // Show processing message
                showStatus(`${actionText} "${migrationId}" in progress...`, 'info');
                // Disable buttons to prevent multiple clicks
                $('button').prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    showStatus(response.message, 'success');

                    // Add a highlight effect to the row
                    const row = $(`#migration-${migrationId}`);
                    row.addClass('bg-indigo-900/30');
                    setTimeout(() => row.removeClass('bg-indigo-900/30'), 2000);

                    // Update migration status without page reload
                    response.migrations.forEach(function(migration) {
                        const row = $(`#migration-${migration.name}`);
                        const statusCell = row.find('td:nth-child(2)');
                        const upButton = row.find('.migrate-up-btn');
                        const downButton = row.find('.migrate-down-btn');
                        const statusDot = row.find('td:first-child div div');

                        if (migration.applied) {
                            statusCell.html(`
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                Applied
                            </span>
                        `);
                            statusDot.removeClass('bg-yellow-500').addClass('bg-green-500');
                            upButton.addClass('opacity-50 cursor-not-allowed').prop('disabled', true);
                            downButton.removeClass('opacity-50 cursor-not-allowed').prop('disabled', false);
                        } else {
                            statusCell.html(`
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-900/50 text-yellow-300">
                                Pending
                            </span>
                        `);
                            statusDot.removeClass('bg-green-500').addClass('bg-yellow-500');
                            upButton.removeClass('opacity-50 cursor-not-allowed').prop('disabled', false);
                            downButton.addClass('opacity-50 cursor-not-allowed').prop('disabled', true);
                        }
                    });
                } else {
                    showStatus(response.message, 'error');
                }
            },
            error: function(xhr) {
                showStatus('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'), 'error');
            },
            complete: function() {
                // Re-enable buttons
                $('button').prop('disabled', false);
            }
        });
    }

    // Add click feedback animation
    // Click feedback animation for buttons
    function addClickFeedback() {
        // Add this to the document ready function or at the end of your script
        $('button').on('click', function() {
            const button = $(this);
            const originalContent = button.html();
            const originalWidth = button.width();

            // Don't apply to disabled buttons
            if (button.prop('disabled')) return;

            // Maintain button width during spinner display
            button.css('min-width', originalWidth + 'px');

            // Show loading state
            button.html('<i class="fas fa-spinner fa-spin"></i>');

            // Get action text for notification
            const buttonText = button.text().trim() || button.attr('title') || "Action";

            // Show processing message in status area
            showStatus(`${buttonText} in progress...`, 'info');

            // Reset button after the AJAX call completes
            $(document).ajaxComplete(function(event, xhr, settings) {
                button.html(originalContent);
                button.css('min-width', '');

                // Update status message based on response
                if (xhr.responseJSON && xhr.responseJSON.success) {
                    showStatus(xhr.responseJSON.message || `${buttonText} completed successfully!`, 'success');
                } else {
                    showStatus(xhr.responseJSON?.message || `${buttonText} failed!`, 'error');
                }

                // Remove handler after use
                $(document).off('ajaxComplete', arguments.callee);
            });
        });
    }

    // Default message to display when no active notifications
    const DEFAULT_MESSAGE = "Developer Admin Panel — Ready for actions";

    // Set up the persistent message area on page load
    $(document).ready(function() {
        // Make sure status alert is visible and has default message
        const alertBox = $('#statusAlert');

        // Remove 'hidden' class and add default styling
        alertBox.removeClass('hidden').addClass('bg-gray-800/70 text-gray-300 border-gray-500/50');

        // Set default content
        alertBox.html(`
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="bg-gray-500/20 p-2 rounded-lg mr-3">
                    <i class="fas fa-terminal text-gray-400 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-300">Status</h3>
                    <p id="statusMessage">${DEFAULT_MESSAGE}</p>
                </div>
            </div>
        </div>
    `);

        // Initialize click feedback for buttons
        addClickFeedback();
    });


    // Run seeder
    function runSeeder(seeder) {
        $.ajax({
            url: '{{ route("run.seeder") }}',
            type: 'POST',
            data: {
                seeder: seeder
            },
            beforeSend: function() {
                $('button').prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    showStatus(response.message, 'success');
                } else {
                    showStatus(response.message, 'error');
                }
            },
            error: function(xhr) {
                showStatus('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'), 'error');
            },
            complete: function() {
                $('button').prop('disabled', false);
            }
        });
    }

    // Clear cache
    function clearCache(type) {
        $.ajax({
            url: '{{ route("clear.cache") }}',
            type: 'POST',
            data: {
                type: type
            },
            beforeSend: function() {
                $('button').prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    showStatus(response.message, 'success');
                } else {
                    showStatus(response.message, 'error');
                }
            },
            error: function(xhr) {
                showStatus('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'), 'error');
            },
            complete: function() {
                $('button').prop('disabled', false);
            }
        });
    }
</script>
</body>
</html>
