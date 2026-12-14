@extends('layouts.app')

@section('title', 'Create Emergency Alert')
@section('heading', 'Create Emergency Alert')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card content-card">

            <div class="card-header">
                <h3 class="card-title fw-semibold mb-1">
                    <i class="bi bi-broadcast-pin me-2"></i>
                    New Emergency Advisory
                </h3>
                <p class="text-secondary small mb-0">
                    Create a simulated local emergency advisory.
                    This system does not send real emergency messages.
                </p>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('alerts.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Alert Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            value="{{ old('title') }}"
                            placeholder="Enter emergency alert title"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="alert_type" class="form-label fw-semibold">
                            Alert Type
                        </label>

                        <select
                            name="alert_type"
                            id="alert_type"
                            class="form-select"
                            required
                        >
                            <option value="">Select alert type</option>

                            <option value="weather" @selected(old('alert_type') === 'weather')>
                                Weather Advisory
                            </option>

                            <option value="flood" @selected(old('alert_type') === 'flood')>
                                Flood Advisory
                            </option>

                            <option value="fire" @selected(old('alert_type') === 'fire')>
                                Fire Advisory
                            </option>

                            <option value="earthquake" @selected(old('alert_type') === 'earthquake')>
                                Earthquake Advisory
                            </option>

                            <option value="health" @selected(old('alert_type') === 'health')>
                                Health Advisory
                            </option>

                            <option value="general" @selected(old('alert_type') === 'general')>
                                General Advisory
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">
                            Alert Message
                        </label>

                        <textarea
                            name="message"
                            id="message"
                            rows="6"
                            class="form-control"
                            placeholder="Enter the advisory details..."
                            required
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="target_audience" class="form-label fw-semibold">
                            Target Audience
                        </label>

                        <select
                            name="target_audience"
                            id="target_audience"
                            class="form-select"
                            required
                        >
                            <option value="all" selected>
                                All Recipients
                            </option>
                        </select>

                        <small class="text-secondary">
                            This advisory will be visible to all recipient accounts.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="expires_at" class="form-label fw-semibold">
                            Expiration Date and Time
                        </label>

                        <input
                            type="datetime-local"
                            name="expires_at"
                            id="expires_at"
                            class="form-control"
                            value="{{ old('expires_at') }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                        >

                        <small class="text-secondary">
                            Optional. Set when this advisory should expire.
                        </small>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Your alert will initially be saved as a
                        <strong>Draft</strong>. It will not be visible
                        to recipients until it is published.
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="{{ route('alerts.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Save as Draft
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
