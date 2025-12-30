@extends('layouts.admin')

@section('title', 'Admin Settings')

@section('page-title', 'Settings')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-6">Admin Settings</h2>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-1">Admin Email</label>
                    <input type="email" name="admin_email" id="admin_email" required
                           value="{{ $settings['admin_email'] ?? 'admin@business.com' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                </div>

                <div>
                    <label for="notifications" class="block text-sm font-medium text-gray-700 mb-1">Email Notifications</label>
                    <select name="notifications" id="notifications"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                        <option value="enabled" {{ ($settings['notifications'] ?? 'enabled') == 'enabled' ? 'selected' : '' }}>Enabled</option>
                        <option value="disabled" {{ ($settings['notifications'] ?? 'enabled') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>

                <div>
                    <label for="notification_email" class="block text-sm font-medium text-gray-700 mb-1">Notification Email</label>
                    <input type="email" name="notification_email" id="notification_email"
                           value="{{ $settings['notification_email'] ?? 'notifications@business.com' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                </div>

                <div>
                    <label for="inquiry_threshold" class="block text-sm font-medium text-gray-700 mb-1">Inquiry Alert Threshold</label>
                    <input type="number" name="inquiry_threshold" id="inquiry_threshold" min="1" max="100"
                           value="{{ $settings['inquiry_threshold'] ?? 5 }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                    <p class="mt-1 text-sm text-gray-500">Number of new inquiries before alert is triggered</p>
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection