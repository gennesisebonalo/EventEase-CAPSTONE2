<?php

namespace App\Http\Controllers;

use App\Models\Attendee;  // Assuming you have the Attendee model

class AttendeeController extends Controller
{
    public function index()
    {
        $attendees = Attendee::all();  // Fetch all attendees from the database
        return view('attendees.index', compact('attendees'));  // Pass data to the view
    }
}
