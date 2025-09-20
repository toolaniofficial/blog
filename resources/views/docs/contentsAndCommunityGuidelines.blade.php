@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Contents & Community Guidelines Policy</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). These Contents & Community Guidelines (“Guidelines”) set out expectations for content and user behavior to ensure a safe, respectful, and constructive environment.</p>

        <p><b>1. Content Standards</b></p>
        <p>All content posted or shared on the Site, including comments and user submissions, must comply with the following standards:</p>
        <ul class="list-disc pl-5 mb-4">
            <li>Be respectful and civil toward other users.</li>
            <li>Not contain harassment, threats, hate speech, or discriminatory language.</li>
            <li>Not include illegal material or content that violates intellectual property rights.</li>
            <li>Be relevant to the topic or discussion at hand.</li>
            <li>Not contain spam, misleading information, or excessive self-promotion.</li>
        </ul>

        <p><b>2. User Responsibilities</b></p>
        <p>By using the Site, you agree to:</p>
        <ul class="list-disc pl-5 mb-4">
            <li>Provide accurate information when interacting with forms or submitting content.</li>
            <li>Respect the privacy and rights of other users.</li>
            <li>Report inappropriate content or behavior through the proper channels.</li>
        </ul>

        <p><b>3. Moderation</b></p>
        <p>I reserve the right to remove, edit, or restrict access to any content that violates these Guidelines or is deemed inappropriate at my discretion. This includes comments, submissions, or links to external resources.</p>

        <p><b>4. No Liability</b></p>
        <p>While I strive to maintain a safe and respectful environment, I cannot guarantee the accuracy, legality, or appropriateness of user-generated content. You use the Site at your own risk.</p>

        <p><b>5. Reporting Violations</b></p>
        <p>If you encounter content or behavior that violates these Guidelines, please contact me immediately at <a class="text-blue-500" href="mailto:support@toolani.com">support@toolani.com</a> or use the <a class="text-blue-500" href="{{ route('contact.index') }}">contact form</a>.</p>

        <p><b>6. Changes to Guidelines</b></p>
        <p>I may update these Guidelines from time to time. The “Effective Date” at the top reflects the latest version. Continued use of the Site constitutes acceptance of any updates.</p>

        <p><b>7. Contact</b></p>
        <p>For questions or concerns regarding these Guidelines, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: <a class="text-blue-500" href="mailto:support@toolani.com">support@toolani.com</a></li>
            <li>Contact: <a class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>
    </div>
</div>
@endsection
