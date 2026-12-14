<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\AlertEvent;
use App\Models\Acknowledgment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    public function index(): View
    {
        $this->expireDueAlerts();

        $user = Auth::user();

        $summary = null;
        $recipientSummary = null;

        if ($user->role === 'authorized_sender') {

            $senderAlerts = Alert::where('sender_id', $user->id);

            $summary = [
                'total' => (clone $senderAlerts)->count(),
                'draft' => (clone $senderAlerts)->where('status', 'draft')->count(),
                'published' => (clone $senderAlerts)->where('status', 'published')->count(),
                'expired' => (clone $senderAlerts)->where('status', 'expired')->count(),
                'cancelled' => (clone $senderAlerts)->where('status', 'cancelled')->count(),
            ];

            $alerts = Alert::where('sender_id', $user->id)
                ->latest()
                ->paginate(10);

        } else {

            $availableAlerts = Alert::where('status', 'published')
                ->where('target_audience', 'all')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                });

            $availableCount = (clone $availableAlerts)->count();

            $acknowledgedCount = (clone $availableAlerts)
                ->whereHas('acknowledgments', function ($query) use ($user) {
                    $query->where('recipient_id', $user->id);
                })
                ->count();

            $historyCount = Acknowledgment::where(
                'recipient_id',
                $user->id
            )->count();

            $recipientSummary = [
                'available' => $availableCount,
                'acknowledged' => $acknowledgedCount,
                'unacknowledged' => max(0, $availableCount - $acknowledgedCount),
                'history' => $historyCount,
            ];

            $alerts = (clone $availableAlerts)
                ->latest('published_at')
                ->paginate(10);
        }

        return view('alerts.index', compact(
            'alerts',
            'summary',
            'recipientSummary'
        ));
    }

    public function create(): View
    {
        return view('alerts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'alert_type' => [
                'required',
                'in:weather,flood,fire,earthquake,health,general'
            ],
            'target_audience' => ['required', 'in:all'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $data['sender_id'] = Auth::id();
        $data['status'] = 'draft';

        $alert = Alert::create($data);

        $this->recordEvent(
            $alert,
            'created',
            null,
            'draft',
            'Emergency alert draft created.'
        );

        return redirect()->route('alerts.index')
            ->with('success', 'Alert draft created successfully.');
    }

    public function show(Alert $alert): View
    {
        $this->expireDueAlerts();

        $alert->refresh();

        $this->authorizeAlertAccess($alert);

        $alert->load([
            'sender',
            'acknowledgments.recipient',
            'events.user'
        ]);

        $userAcknowledgment = null;

        if (Auth::user()->role === 'recipient') {
            $userAcknowledgment = Acknowledgment::where('alert_id', $alert->id)
                ->where('recipient_id', Auth::id())
                ->first();
        }

        return view('alerts.show', compact(
            'alert',
            'userAcknowledgment'
        ));
    }

    public function edit(Alert $alert): View
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless($alert->status === 'draft', 403);

        return view('alerts.edit', compact('alert'));
    }

    public function update(Request $request, Alert $alert): RedirectResponse
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless($alert->status === 'draft', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'alert_type' => [
                'required',
                'in:weather,flood,fire,earthquake,health,general'
            ],
            'target_audience' => ['required', 'in:all'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $alert->update($data);

        $this->recordEvent(
            $alert,
            'updated',
            'draft',
            'draft',
            'Emergency alert draft updated.'
        );

        return redirect()->route('alerts.show', $alert)
            ->with('success', 'Alert updated successfully.');
    }

    public function review(Alert $alert): RedirectResponse
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless($alert->status === 'draft', 403);

        $alert->update([
            'status' => 'reviewed'
        ]);

        $this->recordEvent(
            $alert,
            'reviewed',
            'draft',
            'reviewed',
            'Emergency alert marked as reviewed.'
        );

        return back()->with('success', 'Alert marked as reviewed.');
    }

    public function publish(Alert $alert): RedirectResponse
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless(
            in_array($alert->status, ['draft', 'reviewed']),
            403
        );

        if ($alert->expires_at && $alert->expires_at->isPast()) {
            return back()->with(
                'error',
                'This alert cannot be published because its expiration date has passed.'
            );
        }

        $previousStatus = $alert->status;

        $alert->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->recordEvent(
            $alert,
            'published',
            $previousStatus,
            'published',
            'Emergency alert published in the local system.'
        );

        return back()->with('success', 'Alert published successfully.');
    }

    public function cancel(Alert $alert): RedirectResponse
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless($alert->status === 'published', 403);

        $alert->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        $this->recordEvent(
            $alert,
            'cancelled',
            'published',
            'cancelled',
            'Emergency alert cancelled.'
        );

        return back()->with('success', 'Alert cancelled.');
    }

    public function acknowledge(Alert $alert): RedirectResponse
    {
        $this->expireDueAlerts();

        $alert->refresh();

        abort_unless(Auth::user()->role === 'recipient', 403);

        abort_unless(
            $alert->status === 'published'
            && $alert->target_audience === 'all'
            && (!$alert->expires_at || $alert->expires_at->isFuture()),
            403,
            'This alert is not available for acknowledgment.'
        );

        $acknowledgment = DB::transaction(function () use ($alert) {

            $acknowledgment = Acknowledgment::firstOrCreate(
                [
                    'alert_id' => $alert->id,
                    'recipient_id' => Auth::id(),
                ],
                [
                    'acknowledged_at' => now(),
                ]
            );

            if ($acknowledgment->wasRecentlyCreated) {
                $this->recordEvent(
                    $alert,
                    'acknowledged',
                    'published',
                    'published',
                    'Recipient acknowledged the emergency alert.'
                );
            }

            return $acknowledgment;
        });

        if ($acknowledgment->wasRecentlyCreated) {
            return back()->with(
                'success',
                'You have successfully acknowledged this alert.'
            );
        }

        return back()->with(
            'success',
            'You have already acknowledged this alert.'
        );
    }

    public function destroy(Alert $alert): RedirectResponse
    {
        abort_unless($alert->sender_id === Auth::id(), 403);
        abort_unless($alert->status === 'draft', 403);

        DB::transaction(function () use ($alert) {

            $this->recordEvent(
                $alert,
                'deleted',
                'draft',
                null,
                'Emergency alert draft was deleted by its sender.'
            );

            $alert->delete();
        });

        return redirect()->route('alerts.index')
            ->with('success', 'Draft alert deleted successfully.');
    }

    private function authorizeAlertAccess(Alert $alert): void
    {
        $user = Auth::user();

        if ($user->role === 'authorized_sender') {
            abort_unless($alert->sender_id === $user->id, 403);
            return;
        }

        abort_unless(
            $user->role === 'recipient'
            && $alert->status === 'published'
            && $alert->target_audience === 'all'
            && (!$alert->expires_at || $alert->expires_at->isFuture()),
            403
        );
    }

    private function expireDueAlerts(): void
    {
        $dueAlerts = Alert::where('status', 'published')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($dueAlerts as $alert) {

            $alert->update([
                'status' => 'expired'
            ]);

            $this->recordEvent(
                $alert,
                'expired',
                'published',
                'expired',
                'Emergency alert automatically expired.'
            );
        }
    }

    private function recordEvent(
        Alert $alert,
        string $eventType,
        ?string $previousStatus,
        ?string $newStatus,
        string $description
    ): void {
        AlertEvent::create([
            'alert_id' => $alert->id,
            'user_id' => Auth::id(),
            'event_type' => $eventType,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'description' => $description,
        ]);
    }
}
