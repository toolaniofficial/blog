@extends('layouts.app')

@section('content')
<section class="bg-gray-50 py-12 px-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">
            Get in Touch
        </h2>
        <p class="text-gray-600 text-center mb-8">
            Have anything in mind you want to say to us? Fill out the form below and I’ll get back to you.
        </p>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Your Name</label>
                <input type="text" name="name" id="name" required
                       class="mt-2 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 text-gray-800">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Your Email</label>
                <input type="email" name="email" id="email" required
                       class="mt-2 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 text-gray-800">
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                <textarea name="message" id="message" rows="4" required
                          class="mt-2 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 text-gray-800"></textarea>
            </div>

            <div class="text-center">
                <button type="submit"
                        class="w-full sm:w-auto bg-indigo-600 text-white font-medium px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Send Message
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
