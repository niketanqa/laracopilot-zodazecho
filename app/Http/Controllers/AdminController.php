<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Get inquiries from session
        $inquiries = session('inquiries', []);

        // Calculate statistics
        $totalInquiries = count($inquiries);
        $pendingInquiries = count(array_filter($inquiries, function($inquiry) {
            return $inquiry['status'] === 'Pending';
        }));
        $inProgressInquiries = count(array_filter($inquiries, function($inquiry) {
            return $inquiry['status'] === 'In Progress';
        }));
        $completedInquiries = count(array_filter($inquiries, function($inquiry) {
            return $inquiry['status'] === 'Completed';
        }));

        // Get recent inquiries (last 5)
        $recentInquiries = array_slice($inquiries, 0, 5);

        return view('admin.dashboard', compact(
            'totalInquiries',
            'pendingInquiries',
            'inProgressInquiries',
            'completedInquiries',
            'recentInquiries'
        ));
    }

    public function inquiries()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $inquiries = session('inquiries', []);

        return view('admin.inquiries', compact('inquiries'));
    }

    public function updateInquiry(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $inquiries = session('inquiries', []);
        $updatedInquiries = array_map(function($inquiry) use ($id, $request) {
            if ($inquiry['id'] == $id) {
                $inquiry['status'] = $request->status;
            }
            return $inquiry;
        }, $inquiries);

        session(['inquiries' => $updatedInquiries]);

        return response()->json(['success' => true]);
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $settings = session('settings', [
            'admin_email' => 'admin@business.com',
            'notifications' => 'enabled',
            'notification_email' => 'notifications@business.com',
            'inquiry_threshold' => 5,
        ]);

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $validatedData = $request->validate([
            'admin_email' => 'required|email',
            'notifications' => 'required|in:enabled,disabled',
            'notification_email' => 'required|email',
            'inquiry_threshold' => 'required|integer|min:1|max:100',
        ]);

        session(['settings' => $validatedData]);

        return back()->with('success', 'Settings updated successfully!');
    }
}