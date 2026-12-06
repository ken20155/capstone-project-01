(function () {
    'use strict';

    var refreshTimer = null;
    var isRequestRunning = false;

    function esc(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function setConnectionStatus(connected, message) {
        var $indicator = $('#tv-connection-indicator');

        if (connected) {
            $indicator.removeClass('text-danger').addClass('text-success')
                .text('● CONNECTED');
        } else {
            $indicator.removeClass('text-success').addClass('text-danger')
                .text('● ' + (message || 'CONNECTION ISSUE'));
        }
    }

    function renderNowServing(row) {
        if (!row) {
            $('#tv-now-serving-number').text('---');
            $('#tv-now-serving-status').text('No patient is currently being called');
            return;
        }

        $('#tv-now-serving-number').text(row.appointment_number || '---');
        $('#tv-now-serving-status').text('Please proceed to the consultation room');
    }

    function renderWaitingList(rows) {
        var html = '';

        if (!rows || !rows.length) {
            html = '<div class="col-12 text-center text-secondary py-5">No patients waiting in the queue.</div>';
        } else {
            $.each(rows, function (index, row) {
                html += ''
                    + '<div class="tv-waiting-item">'
                    + '  <div class="tv-waiting-number">' + esc(row.appointment_number || '—') + '</div>'
                    + '  <div class="tv-waiting-label">' + (index === 0 ? 'Next in line' : 'Waiting') + '</div>'
                    + '</div>';
            });
        }

        $('#tv-waiting-list').html(html);
    }

    function loadLiveQueue() {
        if (isRequestRunning) return;
        isRequestRunning = true;

        var url = getRunURL('get-live-queue');
        var request = main.form_ajax(url, {}, 'GET', function () {
            // Read-only polling request. No page blocking on the TV display.
        });

        request.done(function (response) {
            if (!response || response.success !== true) {
                setConnectionStatus(false, 'UNAVAILABLE');
                return;
            }

            renderNowServing(response.now_serving);
            renderWaitingList(response.waiting || []);
            $('#tv-waiting-count').text((response.waiting_count || 0) + ' Waiting');
            $('#tv-last-updated').text('Last updated: ' + (response.server_time || '—'));
            setConnectionStatus(true);
        });

        request.fail(function () {
            setConnectionStatus(false, 'RETRYING');
        });

        request.always(function () {
            isRequestRunning = false;
        });
    }

    $(document).ready(function () {
        loadLiveQueue();

        if (refreshTimer) {
            clearInterval(refreshTimer);
        }

        refreshTimer = setInterval(loadLiveQueue, 5000);
    });
})();
