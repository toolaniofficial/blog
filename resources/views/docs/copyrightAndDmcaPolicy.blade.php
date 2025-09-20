@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Copyright & DMCA Policy</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). This Copyright & DMCA Policy explains how copyright infringement is handled on this Site.</p>

        <p><b>1. Copyright Ownership</b></p>
        <p>All content on this Site, including text, images, graphics, code, and other materials, is the intellectual property of Toolani or licensed to Toolani. Unauthorized use, reproduction, or distribution of this content is prohibited.</p>

        <p><b>2. Respecting Others’ Copyright</b></p>
        <p>I respect the intellectual property rights of others. If you believe that your copyrighted material has been used on this Site in a way that constitutes copyright infringement, please contact me immediately.</p>

        <p><b>3. DMCA Notice</b></p>
        <p>In accordance with the Digital Millennium Copyright Act (DMCA), I will respond to notices of alleged copyright infringement and take appropriate action, including removing or disabling access to infringing content.</p>

        <p><b>4. How to File a DMCA Notice</b></p>
        <p>If you believe your copyrighted work has been infringed, please provide the following information in writing:</p>
        <ul class="list-disc pl-5 mb-4">
            <li>A physical or electronic signature of the copyright owner or authorized agent.</li>
            <li>A description of the copyrighted work you claim has been infringed.</li>
            <li>A description of where the infringing material is located on the Site.</li>
            <li>Your contact information (address, phone number, email).</li>
            <li>A statement that you have a good faith belief that the use of the material is not authorized by the copyright owner.</li>
            <li>A statement that the information in your notice is accurate, and under penalty of perjury, that you are authorized to act on behalf of the copyright owner.</li>
        </ul>
        <p>Send DMCA notices to: <a class="text-blue-500" href="mailto:support@toolani.com">support@toolani.com</a></p>

        <p><b>5. Counter-Notification</b></p>
        <p>If you believe that your content was removed or disabled by mistake or misidentification, you may submit a counter-notification in writing including:</p>
        <ul class="list-disc pl-5 mb-4">
            <li>Your physical or electronic signature.</li>
            <li>Identification of the content that was removed and its location before removal.</li>
            <li>A statement under penalty of perjury that you have a good faith belief that the content was removed as a result of mistake or misidentification.</li>
            <li>Your name, address, phone number, and consent to jurisdiction of the federal district court for your location.</li>
        </ul>

        <p><b>6. Repeat Infringers</b></p>
        <p>I reserve the right to terminate the accounts or access of repeat infringers in appropriate circumstances.</p>

        <p><b>7. Contact</b></p>
        <p>For any copyright or DMCA-related concerns, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: <a class="text-blue-500" href="mailto:support@toolani.com">support@toolani.com</a></li>
            <li>Contact: <a class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>
    </div>
</div>
@endsection
