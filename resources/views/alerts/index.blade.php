@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Emergency Alerts')

@section('action')
    @if(auth()->user()->role === 'authorized_sender')
        <a href="{{ route('alerts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Create New Alert
        </a>
    @endif
@endsection

@section('content')

<style>
    .welcome-banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        overflow: hidden;
        padding: 30px 28px;
        border-radius: 14px;
        color: #fff;
        background: linear-gradient(115deg, #173d83, #2867e3);
        box-shadow: 0 7px 18px rgba(30, 83, 170, .13);
    }

    .welcome-banner h2 { color: #fff; }

    .welcome-icon {
        font-size: 65px;
        color: rgba(255,255,255,.23);
        padding-right: 10px;
    }

    .summary-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 116px;
        padding: 20px;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(30, 55, 90, .045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(30, 55, 90, .09);
    }

    .summary-label {
        margin-bottom: 7px;
        color: #718096;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .summary-number {
        margin: 0;
        color: #24364b;
        font-size: 29px;
        font-weight: 750;
        line-height: 1.1;
    }

    .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        font-size: 23px;
    }

    .summary-total { border-left: 4px solid #2563eb; }
    .summary-total .summary-icon { background: #e8f0ff; color: #2563eb; }

    .summary-draft { border-left: 4px solid #718096; }
    .summary-draft .summary-icon { background: #edf0f4; color: #64748b; }

    .summary-published { border-left: 4px solid #16a36a; }
    .summary-published .summary-icon { background: #e3f7ed; color: #16a36a; }

    .summary-expired { border-left: 4px solid #e5a000; }
    .summary-expired .summary-icon { background: #fff4d8; color: #d99500; }

    .summary-cancelled { border-left: 4px solid #dc3545; }
    .summary-cancelled .summary-icon { background: #fde8eb; color: #dc3545; }

    .summary-acknowledged { border-left: 4px solid #16a36a; }
    .summary-acknowledged .summary-icon { background: #e3f7ed; color: #16a36a; }

    .summary-unacknowledged { border-left: 4px solid #e5a000; }
    .summary-unacknowledged .summary-icon { background: #fff4d8; color: #d99500; }

    .summary-history { border-left: 4px solid #7c3aed; }
    .summary-history .summary-icon { background: #f1eaff; color: #7c3aed; }

    .content-card {
        border: 1px solid #e8edf3;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(30, 55, 90, .045);
    }

    .content-card .card-header {
        padding: 16px;
        background: #fff;
        border-bottom: 1px solid #edf0f4;
    }

    .content-card thead th {
        padding: 14px 18px;
        color: #718096;
        background: #f7f9fc;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .content-card tbody td { padding: 15px 18px; }

    .chart-container {
        position: relative;
        width: 100%;
        height: 300px;
    }

    @media (max-width: 575px) {
        .welcome-banner { padding: 23px 19px; }
        .welcome-icon { font-size: 42px; }
        .chart-container { height: 250px; }
    }
</style>

@php
    $isSender = auth()->user()->role === 'authorized_sender';
    $isRecipient = auth()->user()->role === 'recipient';
@endphp

<!-- WELCOME BANNER -->
<div class="welcome-banner mb-4">
    <div>
        <div class="small text-white-50 mb-2">
            Emergency Alert Management System
        </div>

        <h2 class="h4 fw-bold mb-2">
            Welcome, {{ auth()->user()->name }}!
        </h2>

        <p class="mb-0 opacity-75">
            @if($isSender)
                Create, manage, and publish simulated emergency advisories.
            @else
                View published emergency advisories and manage your acknowledgments.
            @endif
        </p>
    </div>

    <div class="welcome-icon">
        <i class="bi bi-broadcast"></i>
    </div>
</div>


<!-- AUTHORIZED SENDER SUMMARY -->
@if($isSender && $summary)

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-3 mb-4">

        <div class="col">
            <div class="summary-card summary-total h-100">
                <div>
                    <div class="summary-label">Total Alerts</div>
                    <h3 class="summary-number">{{ $summary['total'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="summary-card summary-draft h-100">
                <div>
                    <div class="summary-label">Draft</div>
                    <h3 class="summary-number">{{ $summary['draft'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="summary-card summary-published h-100">
                <div>
                    <div class="summary-label">Published</div>
                    <h3 class="summary-number">{{ $summary['published'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="summary-card summary-expired h-100">
                <div>
                    <div class="summary-label">Expired</div>
                    <h3 class="summary-number">{{ $summary['expired'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="summary-card summary-cancelled h-100">
                <div>
                    <div class="summary-label">Cancelled</div>
                    <h3 class="summary-number">{{ $summary['cancelled'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>

    </div>


    <!-- EMERGENCY ALERT STATISTICS -->
    <div class="card content-card mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-pie-chart-fill text-primary me-2"></i>
                Emergency Alert Statistics
            </h3>

            <span class="badge bg-light text-primary border">
                Status Distribution
            </span>
        </div>

        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-7">
                    <div class="chart-container">
                        <canvas id="alertStatisticsChart"></canvas>
                    </div>
                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <h6 class="fw-bold mb-3">Alert Status Breakdown</h6>

                    @php
                        $statistics = [
                            ['label' => 'Draft', 'count' => $summary['draft'], 'color' => '#64748b'],
                            ['label' => 'Published', 'count' => $summary['published'], 'color' => '#16a36a'],
                            ['label' => 'Expired', 'count' => $summary['expired'], 'color' => '#e5a000'],
                            ['label' => 'Cancelled', 'count' => $summary['cancelled'], 'color' => '#dc3545'],
                        ];
                    @endphp

                    @foreach($statistics as $item)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span style="width:12px;height:12px;border-radius:50%;background:{{ $item['color'] }};display:inline-block;"></span>
                                <span class="text-secondary">{{ $item['label'] }}</span>
                            </div>
                            <strong>{{ $item['count'] }}</strong>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Total Alerts</span>
                        <span class="fw-bold text-primary fs-5">{{ $summary['total'] }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endif


<!-- RECIPIENT SUMMARY -->
@if($isRecipient && $recipientSummary)

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">

        <!-- AVAILABLE ALERTS -->
        <div class="col">
            <div class="summary-card summary-total h-100">
                <div>
                    <div class="summary-label">Available Alerts</div>
                    <h3 class="summary-number">{{ $recipientSummary['available'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
        </div>

        <!-- ACKNOWLEDGED -->
        <div class="col">
            <div class="summary-card summary-acknowledged h-100">
                <div>
                    <div class="summary-label">Acknowledged</div>
                    <h3 class="summary-number">{{ $recipientSummary['acknowledged'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>

        <!-- NOT YET ACKNOWLEDGED -->
        <div class="col">
            <div class="summary-card summary-unacknowledged h-100">
                <div>
                    <div class="summary-label">Not Yet Acknowledged</div>
                    <h3 class="summary-number">{{ $recipientSummary['unacknowledged'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
            </div>
        </div>

        <!-- ACKNOWLEDGMENT HISTORY -->
        <div class="col">
            <div class="summary-card summary-history h-100">
                <div>
                    <div class="summary-label">Acknowledgment History</div>
                    <h3 class="summary-number">{{ $recipientSummary['history'] }}</h3>
                </div>
                <div class="summary-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- RECIPIENT INFORMATION -->
    <div class="alert alert-primary border-0 mb-4" style="border-radius:12px;">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-info-circle-fill fs-4"></i>
            <div>
                <strong>Stay informed. Stay safe.</strong>
                <div class="small mt-1">
                    Please review every published emergency advisory and acknowledge it
                    once you have read and understood its contents.
                </div>
            </div>
        </div>
    </div>

@endif


<!-- ALERT TABLE -->
<div class="card content-card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title fw-semibold mb-0">
            {{ $isSender ? 'My Emergency Alerts' : 'Published Advisories' }}
        </h3>

        <span class="badge bg-primary">
            {{ $alerts->total() }} Records
        </span>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Alert Title</th>
                        <th>Type</th>

                        @if($isSender)
                            <th>Status</th>
                        @else
                            <th>Acknowledgment</th>
                        @endif

                        <th>Date Created</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($alerts as $alert)

                        <tr>

                            <td>
                                <div class="fw-semibold">{{ $alert->title }}</div>
                                <small class="text-secondary">
                                    Alert #{{ str_pad($alert->id, 4, '0', STR_PAD_LEFT) }}
                                </small>
                            </td>

                            <td>{{ ucfirst($alert->alert_type) }}</td>

                            @if($isSender)

                                <td>
                                    @php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'reviewed' => 'info',
                                            'published' => 'success',
                                            'expired' => 'warning',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$alert->status] ?? 'secondary' }}">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </td>

                            @else

                                <td>
                                    @if($alert->acknowledgments->where('recipient_id', auth()->id())->isNotEmpty())
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Acknowledged
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock me-1"></i>
                                            Not Yet Acknowledged
                                        </span>
                                    @endif
                                </td>

                            @endif

                            <td>{{ $alert->created_at->format('M d, Y') }}</td>

                            <td class="text-end">
                                <a href="{{ route('alerts.show', $alert) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
                                No emergency alerts available yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    @if($alerts->hasPages())
        <div class="card-footer">
            {{ $alerts->links() }}
        </div>
    @endif

</div>


<!-- CHART.JS -->
@if($isSender && $summary)

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const canvas = document.getElementById('alertStatisticsChart');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const alertData = {
                labels: ['Draft', 'Published', 'Expired', 'Cancelled'],

                datasets: [{
                    data: [
                        {{ $summary['draft'] }},
                        {{ $summary['published'] }},
                        {{ $summary['expired'] }},
                        {{ $summary['cancelled'] }}
                    ],

                    backgroundColor: [
                        '#64748b',
                        '#16a36a',
                        '#e5a000',
                        '#dc3545'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            };

            new Chart(canvas, {
                type: 'doughnut',
                data: alertData,

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.raw;
                                }
                            }
                        }
                    }
                }
            });

        });
    </script>

@endif

@endsection
