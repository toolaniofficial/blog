@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-indigo-600 mb-6">Privacy Policy Statement</h1>

    <div class="space-y-2">
        <p><b>Effective Date</b>: December 10th 2025</p>
        <p>Toolani (“I,” “me,” “my”) operates www.toolani.com (the “Site”). This Privacy Policy explains how I collect, use, and protect information from visitors (“you,” “your”) when you interact with my personal portfolio, blog, and web development projects.</p>
        <p><b>1. Information I Collect</b></p>
        <p>I may collect the following types of information:</p>
        <p><b>a. Personal Information:</b></p>
        <p>Name, email address, or other information you voluntarily provide when contacting me via forms or subscribing to updates.</p>
        <p><b>b. Non-Personal Information:</b></p>
        <p>IP addresses, browser type, device type, operating system, referring URLs, and other analytics data collected automatically through tools like Google Analytics.</p>
        <p><b>c. Third-Party Content:</b></p>
        <p>When you visit links to external websites (e.g., web development projects hosted elsewhere), these sites may collect your information independently. I am not responsible for the privacy practices of these third-party websites.</p>
        <p><b>2. How I Use Your Information</b></p>
        <p>I use the collected information for the following purposes:</p>
        <ul>
            <li>To respond to your inquiries or requests.</li>
            <li>To improve the Site’s content and user experience.</li>
            <li>To send occasional updates about new posts or projects (if you subscribe).</li>
            <li>To analyze usage patterns to better understand how the Site is accessed and used.</li>
        </ul>
        <p><b>3. Sharing Your Information</b></p>
        <p>I do not sell, trade, or rent your personal information to third parties. I may share information with:</p>
        <ul>
            <li>Service providers who assist in operating the Site (e.g., hosting, analytics) under strict confidentiality.</li>
            <li>Law enforcement or government authorities if required by law or to protect my rights.</li>
        </ul>
        <p><b>4. Cookies and Tracking</b></p>
        <p>The Site may use cookies and similar technologies to enhance your experience and collect analytics. You can disable cookies in your browser settings, though some features may not function properly.</p>
        <p><b>5. Your Privacy Rights</b></p>
        <p>Depending on your location, you may have the following rights:</p>
        <ul>
            <li>Access, correct, or delete personal data I hold about you.</li>
            <li>Object to or restrict processing of your personal data.</li>
            <li>Withdraw consent at any time for communications.</li>
        </ul>
        <p>To exercise these rights, please contact me at support@toolani.com.</p>
        <p><b>6. Data Retention</b></p>
        <p>I retain personal information only as long as necessary for the purposes outlined in this Privacy Policy or as required by law.</p>
        <p><b>7. Security</b></p>
        <p>I implement reasonable technical and organizational measures to protect your personal information. However, no method of transmission over the Internet or electronic storage is 100% secure.</p>
        <p><b>8. International Users</b></p>
        <p>If you access this Site from outside your country, please note that your information may be transferred to and processed in a country with different privacy laws. By using the Site, you consent to this transfer.</p>
        <p><b>9. Updates to This Policy</b></p>
        <p>I may update this Privacy Policy from time to time. The “Effective Date” at the top indicates when it was last updated. Please review it periodically.</p>
        <p><b>10. Contact Me</b></p>
        <p>For questions or concerns regarding this Privacy Policy, please contact:</p>
        <ul>
            <li>Toolani</li>
            <li>Email: support@toolani.com</li>
            <li>Contact: <a  class="text-blue-500" href="{{ route('contact.index') }}">Send Direct Message</a></li>
        </ul>

    </div>

</div>
@endsection
