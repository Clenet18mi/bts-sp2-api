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
            @include('components.migrations')
            @include('components.seeders')
            @include('components.cache')
            @include('components.terminal')
        </div>
    </div>
</div>

<script src="{{asset('js/devPanel.js')}}"></script>
<script src="{{asset('js/devPanelTab.js')}}"></script>
</body>
</html>
