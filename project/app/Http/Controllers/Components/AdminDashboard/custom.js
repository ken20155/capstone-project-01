(function ($) {
    'use strict';

    const root = '#admin-dashboard-content';
    let dashboardCharts = [];

    const money = function (value) {
        return '₱' + Number(value || 0).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };

    const esc = function (value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    };

    function destroyCharts() {
        dashboardCharts.forEach(function (chart) {
            if (chart) chart.destroy();
        });
        dashboardCharts = [];
    }

    function summaryCard(label, value, icon, color, note) {
        return `
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small mb-2">${label}</div>
                                <div class="fs-3 fw-bold">${value}</div>
                                <div class="small text-muted mt-1">${note || ''}</div>
                            </div>
                            <div class="rounded-circle bg-${color}-subtle text-${color} p-3">
                                <i class="${icon} fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
    }

    function renderDashboard(res) {
        const s = res.summary || {};
        const charts = res.charts || {};
        const appointments = charts.appointments || {};
        const revenue = charts.revenue || {};
        const services = charts.top_services || {};
        const rows = res.recent_appointments || [];

        let html = `
            <div class="row g-3 mb-4">
                ${summaryCard('Appointments Today', s.appointments_today, 'ri-calendar-check-line', 'primary', 'Scheduled for today')}
                ${summaryCard('Pending Appointments', s.pending_appointments, 'ri-time-line', 'warning', 'Awaiting action')}
                ${summaryCard('Active Patients', s.total_patients, 'ri-user-heart-line', 'success', 'Registered child profiles')}
                ${summaryCard('Active Doctors', s.total_doctors, 'ri-stethoscope-line', 'info', 'Active doctor accounts')}
                ${summaryCard('Confirmed Appointments', s.confirmed_appointments, 'ri-checkbox-circle-line', 'success', 'All dates')}
                ${summaryCard('Completed Appointments', s.completed_appointments, 'ri-check-double-line', 'primary', 'All dates')}
                ${summaryCard('Unpaid Invoices', s.unpaid_invoices, 'ri-file-warning-line', 'danger', 'Unpaid or partially paid')}
                ${summaryCard("Today's Collections", money(s.today_collections), 'ri-wallet-3-line', 'success', 'Posted payments')}
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Appointment Statistics</h5>
                            <p class="text-muted small mb-3">Monthly completed and cancelled appointments · ${esc(charts.year || '')}</p>
                            <div class="d-flex flex-wrap gap-4 mb-2">
                                <div><div class="fs-5 fw-semibold text-success">${Number(s.completed_appointments || 0).toLocaleString()}</div><small class="text-muted">Completed · all dates</small></div>
                                <div><div class="fs-5 fw-semibold text-danger">${Number(s.cancelled_appointments || 0).toLocaleString()}</div><small class="text-muted">Cancelled · all dates</small></div>
                            </div>
                            <div id="area_chart" style="min-height:320px"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Revenue Overview</h5>
                            <p class="text-muted small mb-3">Monthly posted payment collections</p>
                            <div class="d-flex flex-wrap gap-4 mb-2">
                                <div><div class="fs-5 fw-semibold">${money((revenue.current_year || []).reduce((a,b)=>a+Number(b||0),0))}</div><small class="text-muted">${esc(charts.year || '')}</small></div>
                                <div><div class="fs-5 fw-semibold">${money((revenue.last_year || []).reduce((a,b)=>a+Number(b||0),0))}</div><small class="text-muted">${esc(charts.last_year || '')}</small></div>
                            </div>
                            <div id="column_line_chart" style="min-height:320px"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Top 3 Most Availed Services</h5>
                            <p class="text-muted small mb-3">Based on completed consultation services</p>
                            <div id="donut-chart" style="min-height:286px"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Financial Snapshot</h5>
                            <p class="text-muted small mb-3">Current outstanding clinic balances</p>
                            <div class="py-4">
                                <div class="text-muted small mb-2">Total Outstanding Balance</div>
                                <div class="display-6 fw-bold">${money(s.total_outstanding)}</div>
                                <hr class="my-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Unpaid / Partially Paid Invoices</span>
                                    <strong>${Number(s.unpaid_invoices || 0).toLocaleString()}</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Collections Today</span>
                                    <strong>${money(s.today_collections)}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Recent Appointments</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Appointment No.</th><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
                        </thead>
                        <tbody>`;

        if (!rows.length) {
            html += '<tr><td colspan="6" class="text-center text-muted py-4">No appointment records found.</td></tr>';
        }

        rows.forEach(function (r) {
            html += `<tr>
                <td class="fw-semibold">${esc(r.appointment_number)}</td>
                <td>${esc(r.appointment_date)}</td>
                <td>${esc(r.start_time)} - ${esc(r.end_time)}</td>
                <td>${esc(r.patient_name)}</td>
                <td>${esc(r.doctor_name || '—')}</td>
                <td><span class="badge bg-light text-dark">${esc(r.status)}</span></td>
            </tr>`;
        });

        html += '</tbody></table></div></div>';
        $(root).html(html);

        renderCharts(charts, s);
    }

    function renderCharts(data, summary) {
        if (typeof ApexCharts === 'undefined') {
            $('#area_chart, #column_line_chart, #donut-chart').html(
                '<div class="alert alert-warning">ApexCharts is not loaded. Please include the ApexCharts library before admin-dashboard.js.</div>'
            );
            return;
        }

        const months = data.months || ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const appt = data.appointments || {};
        const revenue = data.revenue || {};
        const services = data.top_services || {};

        const areaOptions = {
            series: [
                { name: 'Completed', data: appt.completed || [] },
                { name: 'Cancelled', data: appt.cancelled || [] }
            ],
            chart: { toolbar: { show: false }, height: 320, type: 'area', fontFamily: 'inherit' },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
            grid: { borderColor: '#e9ecef', strokeDashArray: 4 },
            legend: { position: 'top', horizontalAlign: 'right' },
            colors: ['#6fd088', '#f32f53'],
            xaxis: { categories: months },
            yaxis: { min: 0, forceNiceScale: true, labels: { formatter: v => Math.round(v).toLocaleString() } },
            tooltip: { y: { formatter: v => Number(v).toLocaleString() } },
            noData: { text: 'No appointment data available' }
        };

        const revenueOptions = {
            series: [
                { name: String(data.year || 'Current Year'), type: 'column', data: revenue.current_year || [] },
                { name: String(data.last_year || 'Previous Year'), type: 'line', data: revenue.last_year || [] }
            ],
            chart: { height: 320, type: 'line', toolbar: { show: false }, fontFamily: 'inherit' },
            stroke: { width: [0, 2.5], curve: 'smooth' },
            plotOptions: { bar: { horizontal: false, columnWidth: '38%', borderRadius: 3 } },
            dataLabels: { enabled: false },
            markers: { size: [0, 4], colors: ['#6fd088'], strokeWidth: 2, strokeColors: '#6fd088', hover: { size: 6 } },
            legend: { position: 'top', horizontalAlign: 'right' },
            colors: ['#0f9cf3', '#6fd088'],
            xaxis: { categories: months },
            yaxis: { min: 0, forceNiceScale: true, labels: { formatter: v => '₱' + Number(v).toLocaleString('en-PH') } },
            tooltip: { y: { formatter: v => money(v) } },
            noData: { text: 'No payment data available' }
        };

        const donutOptions = {
            series: services.series || [],
            chart: { height: 286, type: 'donut', fontFamily: 'inherit' },
            labels: services.labels || [],
            plotOptions: {
                pie: {
                    donut: {
                        size: '73%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '16px', offsetY: 5 },
                            value: { show: true, fontSize: '20px', color: '#343a40', offsetY: 8, formatter: v => Number(v).toLocaleString() },
                            total: { show: true, label: 'Top 3', color: '#6c757d', fontWeight: 600, formatter: w => w.globals.seriesTotals.reduce((a,b)=>a+b,0).toLocaleString() }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            legend: { position: 'bottom' },
            colors: ['#0f9cf3', '#6fd088', '#ffbb44'],
            noData: { text: 'No completed service data available' }
        };

        const areaEl = document.querySelector('#area_chart');
        const revenueEl = document.querySelector('#column_line_chart');
        const donutEl = document.querySelector('#donut-chart');

        if (areaEl) { const chart = new ApexCharts(areaEl, areaOptions); dashboardCharts.push(chart); chart.render(); }
        if (revenueEl) { const chart = new ApexCharts(revenueEl, revenueOptions); dashboardCharts.push(chart); chart.render(); }
        if (donutEl) { const chart = new ApexCharts(donutEl, donutOptions); dashboardCharts.push(chart); chart.render(); }
    }

    function loadDashboard() {
        destroyCharts();

        const request = main.form_ajax(
            getRunURL('get-dashboard-summary'),
            {},
            'GET',
            function () {
                if (main.block_ui) main.block_ui();
            }
        );

        request.done(function (response) {
            if (!response || response.success !== true) {
                $(root).html('<div class="alert alert-danger">Unable to load dashboard summary.</div>');
                return;
            }
            renderDashboard(response);
        }).fail(function () {
            $(root).html('<div class="alert alert-danger">Request failed while loading dashboard.</div>');
        }).always(function () {
            if ($.unblockUI) $.unblockUI();
        });
    }

    $(document).ready(function () {
        loadDashboard();
        $(document).on('click', '#btn-refresh-dashboard', loadDashboard);
    });

})(jQuery);
