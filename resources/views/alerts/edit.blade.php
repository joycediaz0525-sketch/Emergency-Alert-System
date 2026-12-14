@extends('layouts.app')

@section('title', 'Edit Emergency Alert')
@section('heading', 'Edit Emergency Alert')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card content-card">
            <div class="card-header">
                <h3 class="card-title fw-semibold mb-1">
                    <i class="bi bi-pencil-square me-2"></i>
                    Update Emergency Advisory
                </h3>
                <p class="text-secondary small mb-0">
                    Only draft alerts can be edited.
                </p>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('alerts.update', $alert) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Alert Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            value="{{ old('title', $alert->title) }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="alert_type" class="form-label fw-semibold">
                            Alert Type
                        </label>

                        <select name="alert_type" id="alert_type"
                                class="form-select" required>
                            @foreach([
                                'weather' => 'Weather Advisory',
                                'flood' => 'Flood Advisory',
                                'fire' => 'Fire Advisory',
                                'earthquake' => 'Earthquake Advisory',
                                'health' => 'Health Advisory',
                                'general' => 'General Advisory'
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(old('alert_type', $alert->alert_type) === $value)>
                                    {{ $label }}
                                </option>

                            @endforeach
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
                            required
                        >{{ old('message', $alert->message) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="target_audience" class="form-label fw-semibold">
                            Target Audience
                        </label>

                        <select name="target_audience"
                                id="target_audience"
                                class="form-select"
                                required>
                            <option value="all"
                                @selected(old('target_audience', $alert->target_audience) === 'all')>
                                All Recipients
                            </option>
                        </select>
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
                            value="{{ old('expires_at', $alert->expires_at?->format('Y-m-d\TH:i')) }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                        >

                        <small class="text-secondary">
                            Leave blank if the alert has no expiration.
                        </small>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="{{ route('alerts.show', $alert) }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection
