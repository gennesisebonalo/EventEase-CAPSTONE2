<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Venue;
use App\Models\EventCategory;
use App\Models\User;
use App\Models\Notification;
use App\Events\NewEventCreated;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::with(['venue', 'category'])->get();
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $venues = Venue::all();
        $categories = EventCategory::all();
        $audienceLevels = config('audience.levels');
        $collegeCourses = config('audience.courses.college');

        return view('admin.events.create', compact('venues', 'categories', 'audienceLevels', 'collegeCourses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'venue_id' => 'required|exists:venues,id',
            'category_id' => 'required|exists:event_categories,id',
            'location' => 'required|string|max:255',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'target_audience' => 'required|in:elementary,high_school,college,senior_high',
            'course' => 'nullable|required_if:target_audience,college|in:bsit,bshm,bsentrep,education',
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'venue_id' => $request->venue_id,
            'category_id' => $request->category_id,
            'location' => $request->location,
            'status' => $request->status,
            'target_audience' => $request->target_audience,
            'course' => $request->target_audience === 'college' ? $request->course : null,
            'organizer_id' => auth()->id(), // ensure auth middleware is enabled
        ]);

        // Send targeted notifications based on invitation_type
        $this->sendTargetedNotifications($event);

        broadcast(new NewEventCreated($event))->toOthers();

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    /**
     * API: return events as JSON for mobile app
     */
    public function apiIndex(Request $request)
    {
        $eventsQuery = Event::with(['venue', 'category'])->orderBy('start_time', 'asc');

        // Optional: filter events for a specific user (by education level / course)
        if ($request->filled('user_id')) {
            $user = User::find($request->integer('user_id'));
            if ($user) {
                switch ($user->education_level) {
                    case 'Elementary':
                        $eventsQuery->where('target_audience', 'elementary');
                        break;
                    case 'High School':
                        $eventsQuery->where('target_audience', 'high_school');
                        break;
                    case 'Senior High School':
                        $eventsQuery->where('target_audience', 'senior_high');
                        break;
                    case 'College':
                        $dept = $user->department ? strtolower(trim($user->department)) : null;
                        $eventsQuery->where('target_audience', 'college')
                            ->where(function ($q) use ($dept) {
                                $q->whereNull('course');
                                if ($dept) {
                                    $q->orWhereRaw('LOWER(course) = ?', [$dept]);
                                }
                            });
                        break;
                }
            }
        }

        $events = $eventsQuery->get()
            ->map(function ($e) {
                return [
                    'id' => $e->id,
                    'title' => $e->title,
                    'description' => $e->description,
                    'start_time' => $e->start_time,
                    'end_time' => $e->end_time,
                    'location' => $e->location,
                    'status' => $e->status,
                    'target_audience' => $e->target_audience,
                    'course' => $e->course,
                    'venue' => optional($e->venue)->name,
                    'category' => optional($e->category)->name,
                ];
            });

        return response()->json(['data' => $events]);
    }

    /**
     * Send targeted notifications to users based on event target_audience/course
     */
    private function sendTargetedNotifications(Event $event)
    {
        $query = User::query();

        switch ($event->target_audience) {
            case 'elementary':
                $query->where('education_level', 'Elementary');
                break;
            case 'high_school':
                $query->where('education_level', 'High School');
                break;
            case 'senior_high':
                $query->where('education_level', 'Senior High School');
                break;
            case 'college':
                $query->where('education_level', 'College');
                if (!empty($event->course)) {
                    $query->where('department', strtoupper($event->course));
                }
                break;
        }

        $targetUsers = $query->get();

        foreach ($targetUsers as $user) {
            Notification::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'event_id' => $event->id,
                ],
                [
                    'title' => "New Event: {$event->title}",
                    'message' => $event->description,
                ]
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        try {
            // Delete related notifications first
            Notification::where('event_id', $event->id)->delete();
            
            // Delete the event
            $event->delete();
            
            // Check if this is an API request
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Event deleted successfully.'
                ]);
            }
            
            // For web requests, redirect with success message
            return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
            
        } catch (\Exception $e) {
            // Check if this is an API request
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete event: ' . $e->getMessage()
                ], 500);
            }
            
            // For web requests, redirect with error message
            return redirect()->route('events.index')->with('error', 'Failed to delete event: ' . $e->getMessage());
        }
    }

    /**
     * API: Delete event endpoint for mobile app
     */
    public function apiDestroy(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);
            
            // Delete related notifications first
            Notification::where('event_id', $event->id)->delete();
            
            // Delete the event
            $event->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete event: ' . $e->getMessage()
            ], 500);
        }
    }
}