@extends('layouts.app')

@section('title', 'Complaint Submitted - Secure Lost & Found System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Success Message -->
        <div class="text-center">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check-circle text-green-600 text-4xl"></i>
            </div>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Complaint Submitted Successfully!</h1>
            <p class="text-lg text-gray-600 mb-8">Thank you for bringing this to our attention. We take all complaints seriously and will review your submission promptly.</p>
        </div>

        <!-- What Happens Next -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-clock text-blue-600 mr-2"></i>
                What Happens Next?
            </h2>
            
            <div class="space-y-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-semibold text-sm">1</span>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900">Review & Acknowledgment</h3>
                        <p class="text-gray-600 text-sm mt-1">Our team will review your complaint within 24 hours and acknowledge receipt.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-semibold text-sm">2</span>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900">Investigation</h3>
                        <p class="text-gray-600 text-sm mt-1">We'll investigate the matter thoroughly and may contact you for additional information.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-semibold text-sm">3</span>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900">Resolution</h3>
                        <p class="text-gray-600 text-sm mt-1">We'll work to resolve the issue and provide you with a detailed response within 48-72 hours.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Information -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <h3 class="font-medium text-yellow-900 mb-2 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Important Information
            </h3>
            <ul class="text-yellow-800 text-sm space-y-1">
                <li>• Your complaint has been assigned a unique ID for tracking</li>
                <li>• You will receive email updates on the status of your complaint</li>
                <li>• If you need to provide additional information, please contact us directly</li>
                <li>• All complaints are treated confidentially</li>
            </ul>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('complaints.user.history') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-history mr-2"></i>
                View My Complaints
            </a>
            <a href="{{ url('/') }}" 
               class="flex-1 flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-home mr-2"></i>
                Return to Homepage
            </a>
        </div>

        <!-- Contact Information -->
        <div class="mt-8 text-center">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="font-medium text-gray-900 mb-2">Need Immediate Assistance?</h3>
                <p class="text-gray-600 mb-4">For urgent matters, contact us directly:</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        <span class="text-gray-700">support@university.edu</span>
                    </div>
                    <div class="flex items-center justify-center">
                        <i class="fas fa-phone text-green-600 mr-2"></i>
                        <span class="text-gray-700">+1 (555) 123-4567</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection