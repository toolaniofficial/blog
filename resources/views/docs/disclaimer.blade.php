@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Disclaimer Policy</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). By accessing or using this Site, you acknowledge and agree to the following disclaimers.</p>

        <p><b>1. General Information</b></p>
        <p>The content on this Site is for general informational purposes only. While I strive to provide accurate and up-to-date information, I make no warranties or representations of any kind regarding the completeness, accuracy, reliability, suitability, or availability of the content.</p>

        <p><b>2. Professional Advice</b></p>
        <p>Any content on this Site is not intended as legal, financial, medical, or other professional advice. You should consult a qualified professional for specific advice tailored to your situation. Relying on information provided here is at your own risk.</p>

        <p><b>3. External Links</b></p>
        <p>The Site may contain links to third-party websites or resources. These links are provided for convenience only. I do not control, endorse, or take responsibility for the content, privacy policies, or practices of these external sites.</p>

        <p><b>4. No Liability</b></p>
        <p>To the fullest extent permitted by law, Toolani shall not be liable for any loss, damage, or injury resulting from your use of or reliance on the Site, including any errors, omissions, or inaccuracies in the content.</p>

        <p><b>5. Testimonials and Personal Views</b></p>
        <p>Any opinions, comments, or testimonials expressed on this Site are solely my own or those of contributors. They do not reflect the views of any third parties, and results or experiences may vary.</p>

        <p><b>6. Changes to Disclaimer</b></p>
        <p>I may update this Disclaimer from time to time. The “Effective Date” at the top reflects the latest version. Continued use of the Site constitutes acceptance of any changes.</p>

        <p><b>7. Contact</b></p>
        <p>If you have any questions about this Disclaimer, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: support@toolani.com</li>
            <li>Contact: <a class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>
    </div>
</div>
@endsection
