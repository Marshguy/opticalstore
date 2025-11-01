<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'service_type' => 'required|in:eye_exam,contact_lens_fitting,frame_selection,prescription_update,other',
            'message' => 'nullable|string|max:1000',
        ]);

        Appointment::create($request->all());

        return redirect(route('services') . '#booking-form')->with('success', 'Your appointment has been booked successfully! We will contact you soon to confirm the details.');
    }
}
