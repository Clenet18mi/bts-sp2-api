<div id="terminal-table" class="glow-card bg-gray-800 rounded-xl shadow-xl">
    <div class="bg-gradient-to-r from-gray-800 to-gray-700 animated-gradient p-5 rounded-t-xl flex items-center">
        <i class="fas fa-terminal text-white text-xl mr-3"></i>
        <h2 class="text-xl font-semibold text-white">Console Terminal</h2>
    </div>
    <div class="p-5">
        <div class="bg-gray-900 rounded-lg px-3 py-1 mb-1 text-xs text-gray-400">
            <i class="fas fa-folder mr-1"></i> Working directory: <span id="current-directory">{{ base_path() }}</span>
        </div>
        <div class="terminal-container bg-gray-950 rounded-lg p-3 font-mono text-sm"
             style="height: 400px; overflow-y: auto;">
            <div id="terminal-output" class="text-gray-300 mb-2">
                <div class="text-green-400">Welcome to Laravel Developer Console</div>
                <div class="text-gray-500">This is a restricted terminal</div>
                <div class="text-yellow-400">Commands will run from project root directory</div>
            </div>
            <div class="terminal-input-line flex">
                <span class="text-green-400 mr-2">$</span>
                <input type="text" id="terminal-input" class="bg-transparent text-gray-200 focus:outline-none flex-grow"
                       autocomplete="off" spellcheck="false">
            </div>
        </div>
        <div class="mt-4">
            <div class="text-xs text-gray-500">Popular Laravel commands:</div>
            <div class="flex flex-wrap mt-2 gap-2">
                <button id="migrate-status"
                        class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">migrate:status
                </button>
                <button id="migrate-fresh-seed"
                        class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">fresh migration +
                    seed
                </button>
                <button id="route-list" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">
                    route:list
                </button>
                <button id="config-clear" class="bg-gray-700 hover:bg-gray-600 text-xs text-gray-300 px-3 py-1 rounded">
                    config:clear
                </button>
            </div>
        </div>
    </div>
</div>
