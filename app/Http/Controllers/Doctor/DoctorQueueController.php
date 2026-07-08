<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\QueueService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DoctorQueueController extends Controller
{
    protected $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    public function index()
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();
        if (!$doctor->is_available) {
            return redirect()->route('doctor.dashboard')->with('error', 'You are unavailable. Mark yourself available before opening the queue.');
        }

        $today  = Carbon::today()->toDateString();
        $queue  = $this->queueService->getDoctorQueue($doctor->id, $today);

        $stats = [
            'total'     => $queue->count(),
            'completed' => $queue->where('status', 'completed')->count(),
            'no_show'   => $queue->where('status', 'no_show')->count(),
            'pending'   => $queue->whereIn('status', ['pending', 'confirmed', 'checked_in'])->count(),
        ];

        $nowServing = $queue->first(fn($appt) => in_array($appt->status, ['pending', 'confirmed', 'checked_in']));

        if ($nowServing && Schema::hasColumn('appointments', 'serving_started_at') && !$nowServing->serving_started_at) {
            $startedAt = now();
            Appointment::whereKey($nowServing->id)->update(['serving_started_at' => $startedAt]);
            $nowServing->serving_started_at = $startedAt;
            $nowServing->syncOriginalAttribute('serving_started_at');
        }

        return view('doctor.queue', compact('queue', 'stats', 'today', 'nowServing'));
    }

    // Mark patient as completed
    public function markDone($appointmentId)
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();
        if (!$doctor->is_available) {
            return back()->with('error', 'You are unavailable. Mark yourself available before completing appointments.');
        }

        $updates = ['status' => 'completed'];

        if (Schema::hasColumn('appointments', 'serving_ended_at')) {
            $updates['serving_ended_at'] = now();
        }

        $updated = Appointment::where('id', $appointmentId)
                              ->where('doctor_id', $doctor->id)
                              ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                              ->update($updates);

        return back()->with(
            $updated ? 'success' : 'error',
            $updated ? 'Patient marked as completed. The next patient is now ready.' : 'This appointment cannot be completed from its current status.'
        );
    }

    // Mark as no-show
    public function markNoShow($appointmentId)
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();
        if (!$doctor->is_available) {
            return back()->with('error', 'You are unavailable. Mark yourself available before marking no-show.');
        }

        $updates = ['status' => 'no_show'];

        if (Schema::hasColumn('appointments', 'serving_ended_at')) {
            $updates['serving_ended_at'] = now();
        }

        $updated = Appointment::where('id', $appointmentId)
                              ->where('doctor_id', $doctor->id)
                              ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                              ->update($updates);

        return back()->with(
            $updated ? 'success' : 'error',
            $updated ? 'Marked as no-show. The queue has moved forward.' : 'This appointment cannot be marked as no-show from its current status.'
        );
    }
}
