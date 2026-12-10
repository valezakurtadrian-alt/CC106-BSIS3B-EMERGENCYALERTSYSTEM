@extends('layouts.app')

@section('content')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #090d16 0%, #111827 52%, #2e1017 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        color: #f8fafc;
        position: relative;
        overflow: hidden;
    }
    .hero-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(153, 27, 27, 0.25), transparent 60%);
        pointer-events: none;
    }
    .hero-watermark-icons {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
        opacity: 0.055;
        color: #ffffff;
    }
    .hero-watermark-icons i {
        position: absolute;
    }
    .hero-banner > .hero-content {
        position: relative;
        z-index: 1;
    }
    .stat-card {
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        color: #f8fafc;
        position: relative;
        overflow: hidden;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(9, 13, 22, 0.24);
    }
    .stat-card .stat-watermark {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 5.2rem;
        color: #ffffff;
        opacity: 0.07;
        pointer-events: none;
        transform: rotate(-12deg);
    }
    .stat-card .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.12);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        position: relative;
        z-index: 1;
    }
    
    .grad-dark-amber {
        background: linear-gradient(135deg, #1c1917 0%, #451a03 60%, #78350f 100%);
    }
    .grad-dark-crimson {
        background: linear-gradient(135deg, #18181b 0%, #450a0a 58%, #7f1d1d 100%);
    }
    .grad-dark-slate {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #334155 100%);
    }
    .grad-dark-emerald {
        background: linear-gradient(135deg, #091512 0%, #064e3b 62%, #065f46 100%);
    }
    .btn-grad-primary {
        background: linear-gradient(90deg, #7f1d1d 0%, #9a3412 100%);
        border: 1px solid rgba(248, 113, 113, 0.28);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 8px 18px rgba(127, 29, 29, 0.35);
    }
    .btn-grad-primary:hover {
        background: linear-gradient(90deg, #991b1b 0%, #b45309 100%);
        color: #ffffff;
    }
    .section-card {
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 16px;
        overflow: hidden;
    }
    .section-card .card-header {
        background: linear-gradient(90deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        padding: 0.95rem 1.25rem;
    }
    .search-pill {
        border-radius: 999px;
        padding-left: 2.25rem;
        font-size: 0.88rem;
    }
    .search-wrap {
        position: relative;
    }
    .search-wrap i {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
    }
</style>

{{-- Hero Banner with Subtle Alert Background Icons --}}
<div class="hero-banner p-4 mb-4 shadow-sm">
    <div class="hero-watermark-icons" aria-hidden="true">
        <i class="bi bi-broadcast-pin" style="right: 4%; top: -15px; font-size: 7.5rem; transform: rotate(-12deg);"></i>
        <i class="bi bi-exclamation-triangle" style="right: 26%; bottom: -22px; font-size: 5.5rem; transform: rotate(12deg);"></i>
        <i class="bi bi-bell" style="left: 44%; top: -18px; font-size: 4.5rem; transform: rotate(-18deg);"></i>
    </div>

    <div class="hero-content d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-15 small mb-2">
                <i class="bi bi-shield-exclamation text-warning"></i>
                <span>Simulated Local System Only &mdash; No live SMS or external broadcast is transmitted.</span>
            </div>
            <h1 class="h4 fw-bold mb-1">
                {{ auth()->user()->role === 'sender' ? 'BFP / Barangay Command Overview' : 'Community Advisory Overview' }}
            </h1>
            <p class="text-white-50 small mb-0">
                Welcome back, <span class="text-white fw-semibold">{{ auth()->user()->name }}</span>. Monitor alert statuses, workflow queues, and recipient acknowledgements in real time.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if(auth()->user()->role === 'sender')
                <a href="{{ route('sender.alerts.create') }}" class="btn btn-grad-primary px-3 py-2">
                    <i class="bi bi-plus-circle-fill me-1"></i> New Draft Alert
                </a>
                <a href="{{ route('sender.alerts.index') }}" class="btn btn-outline-light btn-opacity-75 px-3 py-2">
                    <i class="bi bi-kanban me-1"></i> Manage All
                </a>
            @else
                <a href="{{ route('recipient.alerts.index') }}" class="btn btn-grad-primary px-3 py-2">
                    <i class="bi bi-megaphone-fill me-1"></i> View All Advisories
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Interactive Quick Filter Bar --}}
<div class="card section-card mb-4">
    <div class="card-body py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="search-wrap flex-grow-1" style="max-width: 380px;">
            <i class="bi bi-search"></i>
            <input type="text" id="dashboardSearchInput" class="form-control form-control-sm search-pill" placeholder="Quick filter alerts on this dashboard...">
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="text-muted small me-1">Quick Jump:</span>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-jump-btn active" data-target="all">All Sections</button>
            @if(auth()->user()->role === 'sender')
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-jump-btn" data-target="draftSection">Draft Queue</button>
            @endif
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-jump-btn" data-target="publishedSection">Published</button>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-jump-btn" data-target="archiveSection">Archive</button>
        </div>
    </div>
</div>

{{-- Dark Muted Gradient Stat Cards with Alert Background Icons --}}
@if(auth()->user()->role === 'sender')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('sender.alerts.index', ['status' => 'draft']) }}" class="text-decoration-none">
                <div class="card stat-card grad-dark-amber h-100 p-3 shadow-sm">
                    <i class="bi bi-exclamation-circle stat-watermark" aria-hidden="true"></i>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50 fw-semibold text-uppercase">Draft &amp; Reviewed</div>
                            <div class="display-6 fw-bold mt-1">{{ $stats['draft_reviewed'] ?? ($draftAlerts->count() ?? 0) }}</div>
                        </div>
                        <span class="stat-icon text-warning"><i class="bi bi-file-earmark-text-fill"></i></span>
                    </div>
                    <div class="small text-white-50 mt-2">Ready for review or publishing &rarr;</div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('sender.alerts.index', ['status' => 'published']) }}" class="text-decoration-none">
                <div class="card stat-card grad-dark-crimson h-100 p-3 shadow-sm">
                    <i class="bi bi-broadcast stat-watermark" aria-hidden="true"></i>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50 fw-semibold text-uppercase">Published (Active)</div>
                            <div class="display-6 fw-bold mt-1">{{ $stats['published'] ?? ($publishedAlerts->count() ?? 0) }}</div>
                        </div>
                        <span class="stat-icon text-danger"><i class="bi bi-broadcast"></i></span>
                    </div>
                    <div class="small text-white-50 mt-2">Currently visible to recipients &rarr;</div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('sender.alerts.index', ['status' => 'closed']) }}" class="text-decoration-none">
                <div class="card stat-card grad-dark-slate h-100 p-3 shadow-sm">
                    <i class="bi bi-bell-slash stat-watermark" aria-hidden="true"></i>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50 fw-semibold text-uppercase">Expired / Cancelled</div>
                            <div class="display-6 fw-bold mt-1">{{ $stats['expired_cancelled'] ?? ($closedAlerts->count() ?? 0) }}</div>
                        </div>
                        <span class="stat-icon text-info"><i class="bi bi-archive-fill"></i></span>
                    </div>
                    <div class="small text-white-50 mt-2">Closed historical advisories &rarr;</div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card grad-dark-emerald h-100 p-3 shadow-sm">
                <i class="bi bi-shield-check stat-watermark" aria-hidden="true"></i>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-white-50 fw-semibold text-uppercase">Total Acknowledgments</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['acknowledgments'] ?? 0 }}</div>
                    </div>
                    <span class="stat-icon text-success"><i class="bi bi-check2-all"></i></span>
                </div>
                <div class="small text-white-50 mt-2">Confirmed recipient receipts</div>
            </div>
        </div>
    </div>

    {{-- Draft & Reviewed Queue --}}
    <div class="card section-card mb-4 dashboard-section" id="draftSection">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-warning"></i>
                <span>Draft &amp; Reviewed Queue</span>
            </span>
            <a href="{{ route('sender.alerts.index', ['status' => 'draft']) }}" class="btn btn-sm btn-outline-secondary">View All</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 dashboard-table">
                <thead>
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($draftAlerts ?? [] as $alert)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $alert->title }}</td>
                            <td>{{ $alert->target_area ?? $alert->area ?? 'All Areas' }}</td>
                            <td>
                                <span class="badge rounded-pill text-bg-warning">
                                    {{ ucfirst($alert->status) }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('sender.alerts.edit', $alert) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-sliders me-1"></i> Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-5 d-block mb-1"></i>
                                No draft or reviewed alerts.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    {{-- Recipient Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card grad-dark-crimson h-100 p-3 shadow-sm">
                <i class="bi bi-broadcast stat-watermark" aria-hidden="true"></i>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-white-50 fw-semibold text-uppercase">Active Published Alerts</div>
                        <div class="display-6 fw-bold mt-1">{{ ($publishedAlerts ?? collect())->count() }}</div>
                    </div>
                    <span class="stat-icon text-danger"><i class="bi bi-broadcast"></i></span>
                </div>
                <div class="small text-white-50 mt-2">Requires your review &amp; acknowledgement</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card grad-dark-emerald h-100 p-3 shadow-sm">
                <i class="bi bi-shield-check stat-watermark" aria-hidden="true"></i>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-white-50 fw-semibold text-uppercase">Acknowledged by You</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['my_acknowledgments'] ?? 0 }}</div>
                    </div>
                    <span class="stat-icon text-success"><i class="bi bi-shield-check"></i></span>
                </div>
                <div class="small text-white-50 mt-2">Recorded safety confirmations</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card grad-dark-slate h-100 p-3 shadow-sm">
                <i class="bi bi-bell-slash stat-watermark" aria-hidden="true"></i>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-white-50 fw-semibold text-uppercase">Expired / Closed</div>
                        <div class="display-6 fw-bold mt-1">{{ ($closedAlerts ?? collect())->count() }}</div>
                    </div>
                    <span class="stat-icon text-info"><i class="bi bi-clock-history"></i></span>
                </div>
                <div class="small text-white-50 mt-2">Past advisories archive</div>
            </div>
        </div>
    </div>
@endif

{{-- Currently Published Alerts --}}
<div class="card section-card mb-4 dashboard-section" id="publishedSection">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-megaphone-fill text-danger"></i>
            <span>Currently Published Alerts</span>
        </span>
        <a href="{{ auth()->user()->role === 'sender' ? route('sender.alerts.index', ['status' => 'published']) : route('recipient.alerts.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 dashboard-table">
            <thead>
                <tr>
                    <th class="ps-4">Title</th>
                    <th>Severity</th>
                    <th>{{ auth()->user()->role === 'sender' ? 'Acks' : 'Status' }}</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($publishedAlerts ?? [] as $alert)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $alert->title }}</td>
                        <td>
                            @php
                                $sev = strtolower($alert->severity ?? 'moderate');
                                $sevBadge = match($sev) {
                                    'critical', 'high' => 'text-bg-danger',
                                    'moderate', 'medium' => 'text-bg-warning',
                                    default => 'text-bg-info',
                                };
                            @endphp
                            <span class="badge rounded-pill {{ $sevBadge }}">
                                {{ ucfirst($alert->severity ?? 'Published') }}
                            </span>
                        </td>
                        <td>
                            @if(auth()->user()->role === 'sender')
                                <span class="badge rounded-pill text-bg-light border">
                                    <i class="bi bi-people me-1"></i>{{ $alert->acknowledgments_count ?? ($alert->acknowledgments->count() ?? 0) }}
                                </span>
                            @else
                                <span class="badge rounded-pill text-bg-danger">Active</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if(auth()->user()->role === 'sender')
                                <a href="{{ route('sender.alerts.edit', $alert) }}" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-eye me-1"></i> Inspect
                                </a>
                            @else
                                <a href="{{ route('recipient.alerts.index') }}" class="btn btn-sm btn-dark">
                                    <i class="bi bi-check2-circle me-1"></i> Open
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-broadcast fs-5 d-block mb-1"></i>
                            No active published alerts.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Expired & Cancelled Alerts Archive --}}
<div class="card section-card dashboard-section" id="archiveSection">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-archive-fill text-secondary"></i>
            <span>Expired &amp; Cancelled Alerts Archive</span>
        </span>
        <a href="{{ auth()->user()->role === 'sender' ? route('sender.alerts.index', ['status' => 'closed']) : route('recipient.alerts.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 dashboard-table">
            <thead>
                <tr>
                    <th class="ps-4">Title</th>
                    <th>Area / Severity</th>
                    <th>Final Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($closedAlerts ?? [] as $alert)
                    <tr>
                        <td class="ps-4 fw-semibold text-secondary">{{ $alert->title }}</td>
                        <td>{{ $alert->target_area ?? $alert->severity ?? 'General' }}</td>
                        <td>
                            <span class="badge rounded-pill text-bg-secondary">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            @if(auth()->user()->role === 'sender')
                                <a href="{{ route('sender.alerts.edit', $alert) }}" class="btn btn-sm btn-outline-secondary">Details</a>
                            @else
                                <a href="{{ route('recipient.alerts.index') }}" class="btn btn-sm btn-outline-secondary">View</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-folder2-open fs-5 d-block mb-1"></i>
                            No expired or cancelled alerts archived yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('dashboardSearchInput');
        const jumpButtons = document.querySelectorAll('.filter-jump-btn');
        const sections = document.querySelectorAll('.dashboard-section');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase().trim();
                document.querySelectorAll('.dashboard-table tbody tr:not(.empty-row)').forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(term) ? '' : 'none';
                });
            });
        }

        jumpButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                jumpButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const target = this.getAttribute('data-target');

                sections.forEach(function (sec) {
                    if (target === 'all' || sec.id === target) {
                        sec.style.display = '';
                    } else {
                        sec.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection