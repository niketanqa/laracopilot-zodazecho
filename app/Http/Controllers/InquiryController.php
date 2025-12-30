<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function showForm()
    {
        return view('inquiry.form');
    }

    public function submit(Request $request)
    {
        $validatedData = $request->validate([
            'brand_name' => 'required|string|max:255',
            'brand_email' => 'required|email|max:255',
            'brand_contact' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'services' => 'required|array|min:1',
            'description' => 'nullable|string',
        ]);

        // Store inquiry in session for demo purposes
        $inquiry = [
            'id' => uniqid(),
            'brand_name' => $validatedData['brand_name'],
            'brand_email' => $validatedData['brand_email'],
            'brand_contact' => $validatedData['brand_contact'],
            'country' => $validatedData['country'],
            'state' => $validatedData['state'],
            'city' => $validatedData['city'],
            'address' => $validatedData['address'],
            'services' => $validatedData['services'],
            'description' => $validatedData['description'] ?? '',
            'status' => 'Pending',
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        // Add to inquiries in session
        $inquiries = session('inquiries', []);
        array_unshift($inquiries, $inquiry);
        session(['inquiries' => $inquiries]);

        // Send email notification to admin
        $this->sendAdminNotification($inquiry);

        return redirect()->route('inquiry.form')->with('success', 'Your inquiry has been submitted successfully!');
    }

    protected function sendAdminNotification($inquiry)
    {
        // In a real application, you would use Mail::send() to send an email
        // For this demo, we'll just log the notification

        $notificationEmail = session('settings.notification_email', 'admin@business.com');

        // Simulate email sending
        \Log::info("New inquiry notification sent to: {$notificationEmail}", [
            'inquiry' => $inquiry,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}