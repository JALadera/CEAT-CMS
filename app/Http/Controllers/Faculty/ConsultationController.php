<?php

declare(strict_types=1);

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Services\ConsultationService;
use Carbon\Carbon;

class ConsultationController extends Controller
{
    public function __construct(
        protected ConsultationService $consultationService
    ) {}
    /**
     * Show all consultations for the faculty member.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        
        // Query consultations where the advisor_id matches the current user's ID
        $query = Consultation::where('advisor_id', $user->id);

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $consultations = $query->with(['student'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Get statistics
        $stats = [
            'total' => Consultation::where('advisor_id', $user->id)->count(),
            'pending' => Consultation::where('advisor_id', $user->id)->where('status', 'pending')->count(),
            'approved' => Consultation::where('advisor_id', $user->id)->where('status', 'approved')->count(),
            'scheduled' => Consultation::where('advisor_id', $user->id)->where('status', 'scheduled')->count(),
            'completed' => Consultation::where('advisor_id', $user->id)->where('status', 'completed')->count(),
            'rejected' => Consultation::where('advisor_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('faculty.consultations.index', [
            'consultations' => $consultations,
            'stats' => $stats,
        ]);
    }

    /**
     * Show a specific consultation.
     */
    public function show(Consultation $consultation): View
    {
        $user = auth()->user();

        // Check if this consultation belongs to the faculty member
        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $consultation->load(['student', 'advisor', 'rejectedBy']);

        return view('faculty.consultations.show', [
            'consultation' => $consultation,
        ]);
    }

    /**
     * Show the form to reject a consultation.
     */
    public function rejectForm(Consultation $consultation): View
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('faculty.consultations.reject', [
            'consultation' => $consultation,
        ]);
    }

    /**
     * Reject a consultation.
     */
    public function reject(Consultation $consultation, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ]);

        try {
            $this->consultationService->rejectConsultation(
                $consultation->id,
                $user->id,
                $validated['rejection_reason']
            );

            return redirect()
                ->route('faculty.consultations.show', $consultation->id)
                ->with('success', 'Consultation rejected successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to approve a consultation.
     */
    public function approveForm(Consultation $consultation): View
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('faculty.consultations.approve', [
            'consultation' => $consultation,
        ]);
    }

    /**
     * Approve a consultation.
     */
    public function approve(Consultation $consultation, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        try {
            $this->consultationService->approveConsultation($consultation->id, $user->id);

            return redirect()
                ->route('faculty.consultations.show', $consultation->id)
                ->with('success', 'Consultation approved. You can now schedule a date and time.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to schedule a consultation.
     */
    public function scheduleForm(Consultation $consultation): View
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('faculty.consultations.schedule', [
            'consultation' => $consultation,
        ]);
    }

    /**
     * Schedule a consultation.
     */
    public function schedule(Consultation $consultation, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'scheduled_date' => 'required|date|after_or_equal:today',
            'scheduled_time' => 'required|date_format:H:i',
            'location' => 'required|string|min:3|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $scheduledAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['scheduled_date'] . ' ' . $validated['scheduled_time']
        );

        try {
            // Find a slot that matches the date and time, or create one if none exists?
            // Actually, the Faculty controller doesn't use the Slot system as strictly as the Advisor one.
            // But I should try to find a slot to keep it consistent.
            
            $this->consultationService->scheduleConsultationDirectly(
                $consultation->id,
                $user->id,
                $scheduledAt,
                $validated['location']
            );

            return redirect()
                ->route('faculty.consultations.show', $consultation->id)
                ->with('success', 'Consultation scheduled successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to reschedule a consultation.
     */
    public function rescheduleForm(Consultation $consultation): View
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('faculty.consultations.reschedule', [
            'consultation' => $consultation,
        ]);
    }

    /**
     * Reschedule a consultation.
     */
    public function reschedule(Consultation $consultation, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'scheduled_date' => 'required|date|after_or_equal:today',
            'scheduled_time' => 'required|date_format:H:i',
            'location' => 'required|string|min:3|max:255',
            'reschedule_reason' => 'nullable|string|max:500',
        ]);

        $scheduledAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['scheduled_date'] . ' ' . $validated['scheduled_time']
        );

        try {
            $this->consultationService->scheduleConsultationDirectly(
                $consultation->id,
                $user->id,
                $scheduledAt,
                $validated['location']
            );

            return redirect()
                ->route('faculty.consultations.show', $consultation->id)
                ->with('success', 'Consultation rescheduled successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark a consultation as completed.
     */
    public function complete(Consultation $consultation, Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        try {
            $this->consultationService->completeConsultation($consultation->id, $user->id);

            return redirect()
                ->route('faculty.consultations.show', $consultation->id)
                ->with('success', 'Consultation marked as completed.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel a consultation.
     */
    public function cancel(Consultation $consultation): RedirectResponse
    {
        $user = auth()->user();

        if ($consultation->advisor_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $consultation->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('faculty.consultations.index')
            ->with('success', 'Consultation cancelled.');
    }
}
