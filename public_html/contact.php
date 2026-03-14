<?php
require_once __DIR__ . '/src/php/csrf.php';
$title = "Contact Us";
$description = "Get in touch with Astroyds.";
require 'partials/header.php';

$csrfToken = generateCsrfToken();
?>

<section class="py-24 px-6 md:px-12 bg-gray-50 dark:bg-[#0a0a0a]">
    <div class="max-w-3xl mx-auto">
        <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8 text-center">Let's Talk</h1>
        <p class="text-xl md:text-2xl text-center font-light text-gray-600 dark:text-gray-400 mb-16">
            We are always looking for visionary partners, collaborators, and minds ready to build the future.
        </p>

        <form id="contact-form" class="bg-white dark:bg-gray-900 p-8 md:p-12 rounded-xl shadow-xl border border-gray-100 dark:border-gray-800" action="/src/php/contact-endpoint.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div id="form-error" class="hidden bg-red-100 text-red-700 p-4 mb-6 rounded-md text-sm font-semibold"></div>
            <div id="form-success" class="hidden bg-green-100 text-green-700 p-4 mb-6 rounded-md text-sm font-semibold">Thank you. Your message has been received.</div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
                    <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-black dark:focus:ring-white focus:border-transparent dark:bg-gray-800 transition-colors">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email *</label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-black dark:focus:ring-white focus:border-transparent dark:bg-gray-800 transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Company</label>
                    <input type="text" id="company" name="company" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-black dark:focus:ring-white focus:border-transparent dark:bg-gray-800 transition-colors">
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                    <input type="text" id="role" name="role" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-black dark:focus:ring-white focus:border-transparent dark:bg-gray-800 transition-colors">
                </div>
            </div>

            <div class="mb-6">
                <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message *</label>
                <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-black dark:focus:ring-white focus:border-transparent dark:bg-gray-800 transition-colors"></textarea>
            </div>

            <div class="mb-8 flex items-start">
                <input type="checkbox" id="consent" name="consent" required class="mt-1 mr-3 h-4 w-4 text-black border-gray-300 rounded focus:ring-black">
                <label for="consent" class="text-sm text-gray-600 dark:text-gray-400">
                    I consent to the storage and processing of my data according to the <a href="/privacy.php" class="text-blue-600 hover:underline">Privacy Policy</a>. *
                </label>
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-black dark:bg-white text-white dark:text-black py-4 rounded-md font-bold text-lg hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors flex justify-center items-center">
                <span>Send Message</span>
                <svg id="submit-spinner" class="hidden animate-spin ml-3 h-5 w-5 text-white dark:text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>

        <div class="mt-16 text-center text-gray-600 dark:text-gray-400">
            <p>Or reach us directly at:</p>
            <p class="font-serif text-xl mt-2"><a href="mailto:letstalk@astroyds.com" class="hover:text-black dark:hover:text-white transition-colors">letstalk@astroyds.com</a></p>
        </div>
    </div>
</section>

<script>
    document.getElementById('contact-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const submitBtn = document.getElementById('submit-btn');
        const spinner = document.getElementById('submit-spinner');
        const errorDiv = document.getElementById('form-error');
        const successDiv = document.getElementById('form-success');

        // Reset state
        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');
        submitBtn.disabled = true;
        spinner.classList.remove('hidden');

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (response.ok) {
                successDiv.classList.remove('hidden');
                form.reset();
            } else {
                errorDiv.textContent = result.message || 'An error occurred. Please try again.';
                errorDiv.classList.remove('hidden');
            }
        } catch (error) {
            errorDiv.textContent = 'A network error occurred. Please try again later.';
            errorDiv.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            spinner.classList.add('hidden');
        }
    });
</script>

<?php require 'partials/footer.php'; ?>
