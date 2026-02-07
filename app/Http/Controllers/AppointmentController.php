<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // Simple validation as requested
        $request->validate([
            'client_name' => 'required',
            'client_email' => 'required|email',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
        ]);

        // Simple database storage
        $date = $request->input('appointment_date');
        $time = $request->input('appointment_time');

        Appointment::create([
            'user_id' => Auth::id(),
            'client_name' => $request->input('client_name'),
            'client_email' => $request->input('client_email'),
            'appointment_date' => date('Y-m-d', strtotime($date)),
            'appointment_time' => date('H:i:s', strtotime($time))
            // 'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }

    // Fetch all appointments for current user
    public function getClientAppointments()
    {
        // Get logged-in user's ID
        $userId = Auth::id();

        // Fetch all appointments for this user
        $appointments = Appointment::where('user_id', $userId)
                                   ->orderBy('appointment_date', 'desc')
                                   ->get();

        // Return appointments to view
        return $appointments;
    }

    // Dashboard method - handles all user roles
    public function dashboard()
    {
        // Check if user is logged in
        if (Auth::id()) {
            // Get user role
            $userRole = Auth::user()->user_role;

            // CLIENT (role 0) - Show with appointments
            if ($userRole == '0') {
                // Get current user's appointments
                $appointments = $this->getClientAppointments();
                
                // Get ALL appointments from database for console display
                $allAppointments = Appointment::all();
                
                return view('client.index', [
                    'appointments' => $appointments,
                    'allAppointments' => $allAppointments
                ]);
            }
            // LAWYER (role 1)
            else if ($userRole == '1') {
                return view('Lawyer.index');
            }
            // ADMIN (role 2)
            else if ($userRole == '2') {
                return view('admin.index');
            }
            // Invalid role
            else {
                return redirect()->back();
            }
        }
    }
}
