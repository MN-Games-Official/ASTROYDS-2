<?php
$title = "Privacy Policy";
$description = "Privacy Policy for Astroyds.";
require 'partials/header.php';
?>

<section class="py-24 px-6 md:px-12 bg-gray-50 dark:bg-[#0a0a0a]">
    <div class="max-w-4xl mx-auto prose dark:prose-invert prose-lg bg-white dark:bg-gray-900 p-8 md:p-16 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <h1 class="font-serif text-4xl md:text-5xl font-bold mb-8 text-black dark:text-white">Privacy Policy</h1>
        <p class="text-sm text-gray-500 mb-8">Effective Date: <?= date('F j, Y') ?></p>

        <p>Astroyds ("we," "our," or "us") respects your privacy and is committed to protecting your personal data. This privacy policy informs you about how we look after your personal data when you visit our website (astroyds.com) and tells you about your privacy rights.</p>

        <h2 class="font-serif text-2xl mt-8 mb-4 text-black dark:text-white">1. Information We Collect</h2>
        <p>We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>
        <ul class="list-disc pl-6 space-y-2">
            <li><strong>Identity Data:</strong> includes first name, last name, title.</li>
            <li><strong>Contact Data:</strong> includes email address and telephone numbers.</li>
            <li><strong>Technical Data:</strong> includes internet protocol (IP) address, your login data, browser type and version, time zone setting and location, browser plug-in types and versions, operating system and platform, and other technology on the devices you use to access this website.</li>
            <li><strong>Usage Data:</strong> includes information about how you use our website, products, and services. We use Microsoft Clarity to capture how you use and interact with our website through behavioral metrics, heatmaps, and session replay to improve and market our products/services. Usage data is captured using first and third-party cookies and other tracking technologies.</li>
            <li><strong>Marketing and Communications Data:</strong> includes your preferences in receiving marketing from us and your communication preferences.</li>
        </ul>

        <h2 class="font-serif text-2xl mt-8 mb-4 text-black dark:text-white">2. Contact Form and Data Storage</h2>
        <p>When you submit information via our contact form, we collect your name, email, company, role, and the content of your message. This data is securely stored on our servers in local storage (file or SQLite) and is used solely to respond to your inquiry or provide requested services. We implement strict rate-limiting and security measures to protect this information.</p>

        <h2 class="font-serif text-2xl mt-8 mb-4 text-black dark:text-white">3. Cookies and Analytics</h2>
        <p>Our website uses cookies to distinguish you from other users. This helps us provide you with a good experience when you browse our website and allows us to improve our site.</p>
        <p>We partner with Microsoft Clarity to understand how you use and interact with our website. Site usage data is captured using cookies and other tracking technologies to determine the popularity of products/services and online activity. Additionally, we use this information for site optimization, fraud/security purposes, and advertising. For more information about how Microsoft collects and uses your data, visit the Microsoft Privacy Statement.</p>
        <p>Analytics are gated behind our cookie consent banner and will only execute if you opt-in.</p>

        <h2 class="font-serif text-2xl mt-8 mb-4 text-black dark:text-white">4. Your GDPR Rights</h2>
        <p>If you are a resident of the European Economic Area (EEA), you have certain data protection rights, including:</p>
        <ul class="list-disc pl-6 space-y-2">
            <li>The right to access, update or to delete the information we have on you.</li>
            <li>The right of rectification.</li>
            <li>The right to object.</li>
            <li>The right of restriction.</li>
            <li>The right to data portability.</li>
            <li>The right to withdraw consent.</li>
        </ul>
        <p>To exercise these rights, please contact us at letstalk@astroyds.com.</p>

        <h2 class="font-serif text-2xl mt-8 mb-4 text-black dark:text-white">5. Contact Us</h2>
        <p>If you have any questions about this privacy policy or our privacy practices, please contact us:</p>
        <ul class="list-none space-y-2 font-semibold">
            <li>Astroyds</li>
            <li>Maple Grove, Hennepin County, Minnesota 55311, USA</li>
            <li>Email: letstalk@astroyds.com</li>
        </ul>
    </div>
</section>

<?php require 'partials/footer.php'; ?>
