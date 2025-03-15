// API Endpoints (Laravel routes)
const API_ENDPOINTS = {
    RUN_MIGRATION: '/developer/migration',
    RUN_SEEDER: '/developer/seeder',
    CLEAR_CACHE: '/developer/cache',
    RUN_COMMAND: '/developer/command',
};

class AjaxManager {
    constructor() {
        this.setupCSRF();
    }

    // Set up CSRF token for AJAX requests
    setupCSRF() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    }

    // Disable buttons during AJAX requests
    disableButtons() {
        $('button').prop('disabled', true);
    }

    // Enable buttons after AJAX requests
    enableButtons() {
        $('button').prop('disabled', false);
    }

    // Handle AJAX errors
    handleError(xhr) {
        console.error('Error:', xhr.responseJSON?.message || 'Something went wrong');
        // You can add a notification system here (e.g., Toastr, SweetAlert)
    }
}

class MigrationManager extends AjaxManager {
    runMigration(migration, action) {
        const migrationId = migration.replace('.php', '');
        const actionText = action === 'up' ? 'Migrating' : 'Rolling back';

        $.ajax({
            url: API_ENDPOINTS.RUN_MIGRATION,
            type: 'POST',
            data: {migration, action},
            beforeSend: () => this.disableButtons(),
            success: (response) => this.handleMigrationResponse(response, migrationId),
            error: (xhr) => this.handleError(xhr),
            complete: () => this.enableButtons()
        });
    }

    handleMigrationResponse(response, migrationId) {
        if (response.success) {
            const row = $(`#migration-${migrationId}`);
            row.addClass('bg-indigo-900/30');
            setTimeout(() => row.removeClass('bg-indigo-900/30'), 2000);

            response.migrations.forEach(migration => this.updateMigrationStatus(migration));
        } else {
            console.error('Migration failed:', response.message);
        }
    }

    updateMigrationStatus(migration) {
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
    }
}

class SeederManager extends AjaxManager {
    runSeeder(seeder) {
        seeder = seeder.replace("DatabaseSeeders", "");
        $.ajax({
            url: API_ENDPOINTS.RUN_SEEDER,
            type: 'POST',
            data: {seeder},
            beforeSend: () => this.disableButtons(),
            success: (response) => this.handleSeederResponse(response, seeder),
            error: (xhr) => this.handleError(xhr),
            complete: () => this.enableButtons()
        });
    }

    handleSeederResponse(response, seeder) {
        console.log(response);
        if (response.success) {
            console.log(seeder);
            document.getElementById(seeder).textContent = response.date.row;
        } else {
            console.error('Seeder failed:', response.message);
        }
    }
}

class CacheManager extends AjaxManager {
    clearCache(type) {
        $.ajax({
            url: API_ENDPOINTS.CLEAR_CACHE,
            type: 'POST',
            data: {type},
            beforeSend: () => this.disableButtons(),
            success: (response) => this.handleCacheResponse(response),
            error: (xhr) => this.handleError(xhr),
            complete: () => this.enableButtons()
        });
    }

    handleCacheResponse(response) {
        if (response.success) {
            console.log('Cache cleared:', response.message);
        } else {
            console.error('Cache clear failed:', response.message);
        }
    }
}

class Terminal extends AjaxManager {
    constructor() {
        super();
        this.terminalInput = document.getElementById('terminal-input');
        this.terminalOutput = document.getElementById('terminal-output');
        this.commandHistory = [];
        this.historyIndex = -1;
        this.init();
    }

    init() {
        this.terminalInput.addEventListener('keydown', (e) => this.handleKeyDown(e));
        document.querySelector('.terminal-container').addEventListener('click', () => this.terminalInput.focus());
    }

    handleKeyDown(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const command = this.terminalInput.value.trim();
            if (command) {
                this.commandHistory.push(command);
                this.historyIndex = this.commandHistory.length;
                this.displayCommand(command);
                this.runCommand(command);
                this.terminalInput.value = '';
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (this.historyIndex > 0) {
                this.historyIndex--;
                this.terminalInput.value = this.commandHistory[this.historyIndex];
            }
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (this.historyIndex < this.commandHistory.length - 1) {
                this.historyIndex++;
                this.terminalInput.value = this.commandHistory[this.historyIndex];
            } else {
                this.historyIndex = this.commandHistory.length;
                this.terminalInput.value = '';
            }
        }
    }

    displayCommand(command) {
        const cmdLine = document.createElement('div');
        cmdLine.innerHTML = `<span class="text-green-400">$</span> <span class="text-gray-300">${command}</span>`;
        this.terminalOutput.appendChild(cmdLine);
    }

     runCommand(command) {
        // Hide the input line
        $('.terminal-input-line').hide();

        // Create a loading indicator
        const loadingLine = document.createElement('div');
        loadingLine.classList.add('terminal-loading');
        loadingLine.innerHTML = '<span class="text-yellow-400">Running command...</span>';
        $('#terminal-output').append(loadingLine);

        // Scroll to the bottom of the terminal output
        const container = document.querySelector('.terminal-container');
        container.scrollTop = container.scrollHeight;

        // Send the command to the server
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: API_ENDPOINTS.RUN_COMMAND,
            type: 'POST',
            data: { command },
            success: (response) => {
                this.handleCommandResponse(response, loadingLine);
                this.showInputLine(); // Show the input line after success
            },
            error: (xhr) => {
                this.handleCommandError(xhr, loadingLine);
                this.showInputLine(); // Show the input line after error
            }
        });
    }

    showInputLine() {
        $('.terminal-input-line').show(); // Show the input line
        $('#terminal-input').focus(); // Focus the input field
    }

    handleCommandResponse(response, loadingLine) {
        this.terminalOutput.removeChild(loadingLine);

        const resultLine = document.createElement('div');
        resultLine.innerHTML = `<pre class="text-gray-300 whitespace-pre-wrap">${response.output}</pre>`;
        this.terminalOutput.appendChild(resultLine);

        const separator = document.createElement('div');
        separator.classList.add('border-t', 'border-gray-700', 'my-2');
        this.terminalOutput.appendChild(separator);

        const container = document.querySelector('.terminal-container');
        container.scrollTop = container.scrollHeight;
    }

    handleCommandError(xhr, loadingLine) {
        this.terminalOutput.removeChild(loadingLine);

        const errorLine = document.createElement('div');
        errorLine.innerHTML = `<span class="text-red-400">Error: ${xhr.responseJSON?.message || 'Command execution failed'}</span>`;
        this.terminalOutput.appendChild(errorLine);

        const separator = document.createElement('div');
        separator.classList.add('border-t', 'border-gray-700', 'my-2');
        this.terminalOutput.appendChild(separator);

        const container = document.querySelector('.terminal-container');
        container.scrollTop = container.scrollHeight;
    }
}

$(document).ready(function () {
    const migrationManager = new MigrationManager();
    const seederManager = new SeederManager();
    const cacheManager = new CacheManager();
    const terminal = new Terminal();

    // Event listeners for Migrations
    $('.migrate-up-btn, .migrate-down-btn').on('click', function () {
        const migration = $(this).data('migration');
        const action = $(this).data('action'); // 'up' or 'down'
        migrationManager.runMigration(migration, action);
    });

    // Event listeners for Seeders
    $('.run-seeder-btn').on('click', function () {
        const seeder = $(this).data('seeder');
        seederManager.runSeeder(seeder);
    });

    // Event listeners for Cache
    $('.clear-cache-btn').on('click', function () {
        const $button = $(this);
        const cacheType = $button.data('cache-type');

        // Change button text and appearance
        $button.html('<i class="fas fa-check mr-1"></i> Cleared'); // Update text/icon
        $button.addClass('cache-cleared');

        cacheManager.clearCache(cacheType);

        setTimeout(() => {
            $button.html('<i class="fas fa-broom mr-1"></i> Clear'); // Revert text/icon
            $button.removeClass('cache-cleared');
        }, 3000);
    });

    $('#migrate-status').on('click', function () {
        $('#terminal-input').val('php artisan migrate:status').focus();
    });

    $('#migrate-fresh-seed').on('click', function () {
        $('#terminal-input').val('php artisan migrate:fresh --seed').focus();
    });

    $('#route-list').on('click', function () {
        $('#terminal-input').val('php artisan route:list').focus();
    });

    $('#config-clear').on('click', function () {
        $('#terminal-input').val('php artisan config:clear').focus();
    });
});

document.getElementById('refresh-button').addEventListener('click', function () {
    // Reload the page
    location.reload();
});
