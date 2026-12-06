<div class="container-fluid tv-monitor-page py-4">
    <div class="tv-monitor-header text-center mb-4">
        <div class="small text-uppercase fw-semibold text-primary mb-2">Clinic Queue System</div>
        <h1 class="display-4 fw-bold mb-1">NOW SERVING</h1>
        <div class="text-secondary fs-5">Please wait for your queue number to be called.</div>
    </div>

    <div class="row g-4 align-items-stretch">
        <div class="col-12 col-lg-5">
            <section class="tv-now-serving h-100 rounded-4 p-4 p-lg-5 text-center">
                <div class="text-uppercase fw-bold mb-3">Now Serving</div>
                <div id="tv-now-serving-number" class="tv-queue-number">---</div>
                <div id="tv-now-serving-status" class="fs-5 mt-3">Please wait</div>
            </section>
        </div>

        <div class="col-12 col-lg-7">
            <section class="tv-up-next h-100 rounded-4 p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h2 fw-bold mb-0">UP NEXT</h2>
                    <span id="tv-waiting-count" class="badge rounded-pill text-bg-primary fs-6">0 Waiting</span>
                </div>
                <div id="tv-waiting-list" class="tv-waiting-list">
                    <div class="text-center text-secondary py-5">Loading queue...</div>
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 px-2">
        <div class="small text-secondary">
            <span id="tv-connection-indicator" class="text-success fw-semibold">● CONNECTING</span>
           
        </div>
        <div id="tv-last-updated" class="small text-secondary">Updating...</div>
    </div>
</div>

<style>
    .tv-monitor-page {
        min-height: 100vh;
        background: #f4f7fb;
    }
    .tv-monitor-header h1 {
        letter-spacing: .04em;
        color: #172554;
    }
    .tv-now-serving {
        background: #102a56;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 390px;
    }
    .tv-now-serving .tv-queue-number {
        font-size: clamp(5rem, 12vw, 10rem);
        line-height: 1;
        font-weight: 800;
        letter-spacing: .02em;
        overflow-wrap: anywhere;
    }
    .tv-up-next {
        background: #fff;
        min-height: 390px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, .06);
    }
    .tv-waiting-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .tv-waiting-item {
        border: 1px solid #e5eaf2;
        background: #f8fafc;
        border-radius: 16px;
        padding: 18px 12px;
        text-align: center;
    }
    .tv-waiting-number {
        color: #173b73;
        font-size: clamp(2rem, 4vw, 3.5rem);
        line-height: 1.1;
        font-weight: 800;
    }
    .tv-waiting-label {
        color: #64748b;
        font-size: .9rem;
        margin-top: 6px;
        text-transform: uppercase;
        font-weight: 600;
    }
    @media (max-width: 575.98px) {
        .tv-waiting-list { grid-template-columns: 1fr; }
    }
    @media (min-width: 1200px) {
        .tv-monitor-page { padding-left: 4rem !important; padding-right: 4rem !important; }
    }
</style>
