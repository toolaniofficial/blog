@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Terms and Conditions</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). By accessing or using this Site, you agree to comply with and be bound by the following terms and conditions (“Terms”). Please read them carefully.</p>

        <p><b>1. Use of the Site</b></p>
        <p>You may use this Site for personal, non-commercial purposes only. You agree not to:</p>
        <ul>
            <li>Use the Site in any way that violates applicable laws or regulations.</li>
            <li>Engage in conduct that could damage, disable, or impair the Site.</li>
            <li>Attempt to gain unauthorized access to any part of the Site or its systems.</li>
        </ul>

        <p><b>2. Intellectual Property</b></p>
        <p>All content on this Site, including text, graphics, logos, images, and code, is the intellectual property of Toolani or its licensors. You may not reproduce, distribute, or create derivative works without prior written permission.</p>

        <p><b>3. User-Generated Content</b></p>
        <p>If you submit comments or other content, you grant Toolani a non-exclusive, royalty-free, worldwide license to use, display, and modify your content for purposes related to the Site. You represent and warrant that your content does not infringe on third-party rights and complies with applicable laws.</p>

        <p><b>4. External Links</b></p>
        <p>This Site may contain links to third-party websites. I am not responsible for the content or privacy practices of these sites. Accessing these links is at your own risk.</p>

        <p><b>5. Disclaimer of Warranties</b></p>
        <p>The Site is provided "as is" and "as available" without warranties of any kind, either express or implied. Toolani does not guarantee the accuracy, completeness, or reliability of any content.</p>

        <p><b>6. Limitation of Liability</b></p>
        <p>To the maximum extent permitted by law, Toolani shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of the Site, including loss of data, profits, or goodwill.</p>

        <p><b>7. Indemnification</b></p>
        <p>You agree to indemnify and hold harmless Toolani and its affiliates from any claims, damages, or expenses arising out of your violation of these Terms or your use of the Site.</p>

        <p><b>8. Governing Law</b></p>
        <p>These Terms are governed by and construed in accordance with the laws of the country in which Toolani operates, without regard to its conflict of law provisions. If you access the Site from another jurisdiction, you agree to comply with local laws.</p>

        <p><b>9. Changes to Terms</b></p>
        <p>I may update these Terms from time to time. The "Effective Date" at the top reflects the latest version. Your continued use of the Site constitutes acceptance of the updated Terms.</p>

        <p><b>10. Contact</b></p>
        <p>If you have any questions or concerns about these Terms, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: support@toolani.com</li>
            <li>Contact: <a class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>
    </div>
</div>
@endsection
