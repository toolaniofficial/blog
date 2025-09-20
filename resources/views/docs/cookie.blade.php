@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Cookie Policy</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). This Cookie Policy explains how I use cookies and similar technologies when you visit or interact with the Site.</p>

        <p><b>1. What Are Cookies?</b></p>
        <p>Cookies are small text files placed on your device when you visit a website. They are widely used to make websites work more efficiently, provide information to site owners, and improve user experience.</p>

        <p><b>2. Types of Cookies Used</b></p>
        <ul class="list-disc pl-5 mb-4">
            <li><b>Essential Cookies:</b> Required for the Site to function properly, such as navigation and security features.</li>
            <li><b>Analytics Cookies:</b> Help me understand how visitors interact with the Site by collecting information about usage patterns (e.g., Google Analytics).</li>
            <li><b>Functional Cookies:</b> Remember your preferences or settings to improve your experience on the Site.</li>
        </ul>

        <p><b>3. How I Use Cookies</b></p>
        <p>I use cookies to:</p>
        <ul class="list-disc pl-5 mb-4">
            <li>Analyze traffic and usage patterns to improve the Site.</li>
            <li>Remember user preferences and improve site functionality.</li>
            <li>Ensure the Site operates efficiently and securely.</li>
        </ul>

        <p><b>4. Third-Party Cookies</b></p>
        <p>Some cookies may be set by third-party services, such as analytics providers. These third parties may use cookies independently to track usage and provide services. I am not responsible for these third-party practices.</p>

        <p><b>5. Managing Cookies</b></p>
        <p>You can manage or disable cookies through your browser settings. Please note that some features of the Site may not function properly if cookies are disabled.</p>

        <p><b>6. Changes to This Policy</b></p>
        <p>I may update this Cookie Policy from time to time. The “Effective Date” at the top reflects the latest version. Continued use of the Site constitutes acceptance of any changes.</p>

        <p><b>7. Contact</b></p>
        <p>If you have questions or concerns about cookies on this Site, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: <a class="text-blue-500" href="mailto:support@toolani.com">support@toolani.com</a></li>
            <li>Contact: <a class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>
    </div>
</div>
@endsection
