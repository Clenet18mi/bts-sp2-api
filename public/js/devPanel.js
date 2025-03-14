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
