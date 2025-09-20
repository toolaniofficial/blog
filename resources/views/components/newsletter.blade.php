<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-semibold mb-4 text-center">Subscribe to our Newsletter</h2>

    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-2">
        @csrf
        <input type="email" name="email" placeholder="Enter your email"
               class="flex-1 border px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
               required>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            Subscribe
        </button>
    </form>
</div>

{{-- Success Modal --}}
@if(session('success'))
    <div id="successModal" class="fixed inset-0 flex items-center justify-center z-50">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="bg-green-100 text-green-800 px-6 py-4 rounded-lg shadow-lg relative max-w-sm w-full mx-4 animate-fade-in-down">
            <button onclick="document.getElementById('successModal').remove()" class="absolute top-2 right-2 text-green-700">&times;</button>
            <p class="text-center font-medium">{{ session('success') }}</p>
        </div>
    </div>
@endif

{{-- Error Modal --}}
@if($errors->any())
    <div id="errorModal" class="fixed inset-0 flex items-center justify-center z-50">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="bg-red-100 text-red-700 px-6 py-4 rounded-lg shadow-lg relative max-w-sm w-full mx-4 animate-fade-in-down">
            <button onclick="document.getElementById('errorModal').remove()" class="absolute top-2 right-2 text-red-700">&times;</button>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<style>
@keyframes fade-in-down {
    0% {
        opacity: 0;
        transform: translateY(-30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in-down {
    animation: fade-in-down 0.3s ease-out;
}
</style>
