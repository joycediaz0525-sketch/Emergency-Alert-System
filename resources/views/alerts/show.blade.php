@extends('layouts.app')

@section('title', 'Alert Details')
@section('heading', 'Alert Details')

@section('content')

@php
    $isSender = auth()->user()->role === 'authorized_sender';

    $statusColors = [
        'draft' => 'secondary',
        'reviewed' => 'info',
        'published' => 'success',
        'expired' => 'warning',
        'cancelled' => 'danger',
    ];
@endphp

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card content-card">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3 class="card-title fw-semibold mb-0">
                    {{ $alert->title }}
                </h3>

                <span class="badge bg-{{ $statusColors[$alert->status] ?? 'secondary' }}">
                    {{ ucfirst($alert->status) }}
                </span>
            </div>

            <div class="card-body">

                <div class="mb-4">
                    <span class="text-secondary small">Alert Reference</span>
                    <div class="fw-semibold">
                        ALT-{{ str_pad($alert->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <div class="mb-4">
                    <span class="text-secondary small">Alert Type</span>
                    <div class="fw-semibold">
                        {{ ucfirst($alert->alert_type) }}
                    </div>
                </div>

                <div class="mb-4">
                    <span class="text-secondary small">Target Audience</span>
                    <div class="fw-semibold">
                        {{ $alert->target_audience === 'all'
                            ? 'All Recipients'
                            : $alert->target_audience }}
                    </div>
                </div>

                <div class="mb-4">
                    <span class="text-secondary small">Alert Message</span>
                    <div class="mt-2 p-3 rounded border" style="white-space: pre-line;">{{ $alert->message }}</div>
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <span class="text-secondary small">Date Created</span>
                        <div class="fw-semibold">
                            {{ $alert->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="text-secondary small">Expiration</span>
                        <div class="fw-semibold">
                            {{ $alert->expires_at
                                ? $alert->expires_at->format('M d, Y h:i A')
                                : 'No expiration set' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="text-secondary small">Published At</span>
                        <div class="fw-semibold">
                            {{ $alert->published_at
                                ? $alert->published_at->format('M d, Y h:i A')
                                : 'Not yet published' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="text-secondary small">Created By</span>
                        <div class="fw-semibold">
                            {{ $alert->sender->name ?? 'Unknown' }}
                        </div>
                    </div>

                </div>

                @if(!$isSender && $alert->status === 'published')

                    <hr>

                    <div class="mb-4">

                        <h5 class="fw-semibold mb-3">
                            <i class="bi bi-check-circle me-2"></i>
                            Alert Acknowledgment
                        </h5>

                        @if($userAcknowledgment)

                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                You have acknowledged this alert.

                                <div class="small mt-2">
                                    Acknowledged on:
                                    {{ $userAcknowledgment->acknowledged_at->format('M d, Y h:i A') }}
                                </div>
                            </div>

                        @else

                            <p class="text-secondary">
                                Please confirm that you have read and understood this advisory.
                            </p>

                            <form action="{{ route('alerts.acknowledge', $alert) }}"
                                  method="POST"
                                  onsubmit="return confirm('Confirm that you have read this alert?')">

                                @csrf

                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Acknowledge Alert
                                </button>

                            </form>

                        @endif

                    </div>

                @endif

                <hr>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('alerts.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Alerts
                    </a>

                    @if($isSender && $alert->sender_id === auth()->id())

                        @if($alert->status === 'draft')

                            <a href="{{ route('alerts.edit', $alert) }}"
                               class="btn btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i>
                                Edit
                            </a>

                            <form action="{{ route('alerts.destroy', $alert) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this draft alert?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>
                                    Delete Draft
                                </button>

                            </form>

                            <form action="{{ route('alerts.review', $alert) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-info">
                                    Mark as Reviewed
                                </button>
                            </form>

                        @endif

                        @if(in_array($alert->status, ['draft', 'reviewed']))

                            <form action="{{ route('alerts.publish', $alert) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm('Publish this simulated advisory?')">
                                    <i class="bi bi-broadcast me-1"></i>
                                    Publish Alert
                                </button>
                            </form>

                        @endif

                        @if($alert->status === 'published')

                            <form action="{{ route('alerts.cancel', $alert) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Cancel this alert?')">
                                    Cancel Alert
                                </button>
                            </form>

                        @endif

                    @endif

                </div>

            </div>
        </div>

    </div>

    @if($isSender)

        <div class="col-lg-4">

            <div class="card content-card mb-4">

                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-people me-2"></i>
                        Recipient Acknowledgments
                    </h3>
                </div>

                <div class="card-body">

                    <h2 class="fw-bold mb-1">
                        {{ $alert->acknowledgments->count() }}
                    </h2>

                    <p class="text-secondary small">
                        Total recipients who acknowledged this alert
                    </p>

                    @forelse($alert->acknowledgments->sortByDesc('acknowledged_at') as $acknowledgment)

                        <div class="border-top py-3">
                            <div class="fw-semibold">
                                {{ $acknowledgment->recipient->name ?? 'Unknown Recipient' }}
                            </div>

                            <small class="text-secondary">
                                {{ $acknowledgment->acknowledged_at->format('M d, Y h:i A') }}
                            </small>
                        </div>

                    @empty

                        <p class="text-secondary mb-0">
                            No recipients have acknowledged this alert yet.
                        </p>

                    @endforelse

                </div>
            </div>

            <div class="card content-card">

                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Alert Activity History
                    </h3>
                </div>

                <div class="card-body">

                    @forelse($alert->events->sortByDesc('created_at') as $event)

                        <div class="mb-4">

                            <div class="fw-semibold">
                                {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                            </div>

                            <small class="text-secondary">
                                {{ $event->created_at->format('M d, Y h:i A') }}
                            </small>

                            <p class="small mb-1 mt-1">
                                {{ $event->description }}
                            </p>

                            @if($event->previous_status || $event->new_status)
                                <small class="text-secondary">
                                    {{ $event->previous_status ?? 'New' }}
                                    →
                                    {{ $event->new_status ?? 'N/A' }}
                                </small>
                            @endif

                            <div class="small text-secondary">
                                By: {{ $event->user->name ?? 'System' }}
                            </div>

                        </div>

                    @empty

                        <p class="text-secondary mb-0">
                            No activity history available.
                        </p>

                    @endforelse

                </div>
            </div>

        </div>

    @endif

</div>

@endsection
