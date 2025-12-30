@extends('layouts.app')

@section('title', 'Home - Online Ordering Platform')

@section('content')
    <div class="bg-gradient-to-r from-primary to-accent text-white rounded-xl p-8 shadow-lg mb-12">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl font-bold mb-4">Revolutionize Your Online Ordering</h1>
            <p class="text-xl mb-8">Our platform connects brands with customers seamlessly, providing all the tools you need to grow your business.</p>
            <a href="{{ route('inquiry.form') }}" class="bg-white text-primary hover:bg-gray-100 font-medium py-3 px-6 rounded-lg text-lg transition duration-300">Get Started</a>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
            <div class="text-accent mb-4">
                <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Online Ordering</h3>
            <p class="text-gray-600">Our platform provides a seamless online ordering experience for your customers.</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
            <div class="text-accent mb-4">
                <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Loyalty Management</h3>
            <p class="text-gray-600">Reward your loyal customers with our comprehensive loyalty management system.</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
            <div class="text-accent mb-4">
                <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Customer Feedback</h3>
            <p class="text-gray-600">Collect and analyze customer feedback to improve your services continuously.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl p-8 shadow-lg mb-16">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-6">Why Choose Us?</h2>
            <div class="space-y-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-accent text-white rounded-full p-2 mr-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <h3 class="text-xl font-semibold mb-2">Easy Integration</h3>
                        <p class="text-gray-600">Our platform integrates seamlessly with your existing systems.</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-accent text-white rounded-full p-2 mr-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Our dedicated support team is available around the clock.</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-accent text-white rounded-full p-2 mr-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <h3 class="text-xl font-semibold mb-2">Scalable Solutions</h3>
                        <p class="text-gray-600">Grow your business with our scalable solutions tailored to your needs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <h2 class="text-3xl font-bold mb-8">Ready to Get Started?</h2>
        <a href="{{ route('inquiry.form') }}" class="bg-primary hover:bg-primary-dark text-white font-medium py-3 px-8 rounded-lg text-lg transition duration-300">Submit Inquiry</a>
    </div>
@endsection