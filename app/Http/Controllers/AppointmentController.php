<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with('service')
                            ->latest()
                            ->get();
        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_number' => 'required|string|max:20',
            /* 
            Prevent past dates
            */
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            
        ]);

        $existingBooking = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->exists();

        if ($existingBooking) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' => 'This schedule is already booked.',
            
                ]);        
    }

    Appointment::create([
        'service_id' => $request->service_id,
        'customer_name' => $request->customer_name,
        'customer_number' => $request->customer_number,
        'appointment_date' => $request->appointment_date,
        'appointment_time' => $request->appointment_time,
        'status' => 'Pending',
    ]);

    return redirect()
        ->route('appointments.index')
        ->with('success', 'Appointment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        $appointment->load('service');
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        $services = Service::all();
        return view('appointments.edit', compact(
            'appointment',
            'services'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_number' => 'required|string|max:20',
            /* 
            Prevent past dates
            */
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'status' => 'required',
        ]);

        $existingBooking = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('id', '!=', $appointment->id) // Exclude current appointment
            ->exists();

        if ($existingBooking) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' => 'This schedule is already booked.',
                ]);
        }

        $appointment->update($request->all());
        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()
        ->route('appointments.index')
        ->with('success', 'Appointment deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Export Appointments to CSV
    |--------------------------------------------------------------------------
    */

    public function exportCSV()
    {
        $appointments = Appointment::with('service')->get();

        $fileName = 'appointments.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
        ];

        $callback = function () use ($appointments) {

            $file = fopen('php://output', 'w');

            /*
            |--------------------------------------------------------------------------
            | CSV Column Headers
            |--------------------------------------------------------------------------
            */

            fputcsv($file, [
                'Customer Name',
                'Service',
                'Date',
                'Time',
                'Status',
            ]);

            /*
            |--------------------------------------------------------------------------
            | CSV Rows
            |--------------------------------------------------------------------------
            */

            foreach ($appointments as $appointment) {

                fputcsv($file, [
                    $appointment->customer_name,
                    $appointment->service->service_name,
                    $appointment->appointment_date,
                    $appointment->appointment_time,
                    $appointment->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }    
    /*
    |--------------------------------------------------------------------------
    | Export Appointments to PDF
    |--------------------------------------------------------------------------
    */

    public function exportPDF()
    {
        $appointments = Appointment::with('service')->get();

        $pdf = Pdf::loadView(
            'appointments.pdf',
            compact('appointments')
        );

        return $pdf->download('appointments.pdf');
    }    
}
