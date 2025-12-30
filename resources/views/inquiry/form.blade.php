@extends('layouts.app')

@section('title', 'Inquiry Form')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-center mb-8">Business Inquiry Form</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('inquiry.submit') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-1">Brand Name</label>
                <input type="text" name="brand_name" id="brand_name" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label for="brand_email" class="block text-sm font-medium text-gray-700 mb-1">Brand Email</label>
                <input type="email" name="brand_email" id="brand_email" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label for="brand_contact" class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
                <input type="tel" name="brand_contact" id="brand_contact" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                    <select name="country" id="country" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                        <option value="">Select Country</option>
                        <option value="USA">United States</option>
                        <option value="Canada">Canada</option>
                        <option value="UK">United Kingdom</option>
                        <option value="Australia">Australia</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                        <option value="Japan">Japan</option>
                        <option value="India">India</option>
                    </select>
                </div>

                <div>
                    <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                    <input type="text" name="state" id="state" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                    <input type="text" name="city" id="city" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" id="address" rows="3" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Services Needed</label>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <input type="checkbox" name="services[]" id="online_ordering" value="Online Ordering"
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="online_ordering" class="ml-2 block text-sm text-gray-700">Online Ordering Platform</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="services[]" id="loyalty_management" value="Loyalty Management"
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="loyalty_management" class="ml-2 block text-sm text-gray-700">Loyalty Management</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="services[]" id="customer_feedback" value="Customer Feedback"
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="customer_feedback" class="ml-2 block text-sm text-gray-700">Customer Feedback Module</label>
                    </div>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Additional Details</label>
                <textarea name="description" id="description" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-medium py-3 px-8 rounded-lg text-lg transition duration-300">
                    Submit Inquiry
                </button>
            </div>
        </form>
    </div>
@endsection