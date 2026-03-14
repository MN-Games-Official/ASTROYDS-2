    </main>

    <footer class="w-full py-12 px-6 md:px-12 border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 mt-20">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <a href="/" class="flex items-center gap-2 mb-4">
                    <img src="/assets/svg/logo-mono.svg" alt="Astroyds Logo" class="h-8 w-auto">
                    <span class="font-serif font-bold text-xl tracking-wide">Astroyds</span>
                </a>
                <p class="text-sm text-gray-600 dark:text-gray-400 max-w-sm mb-4">
                    Moving humanity forward for a better future. Building the future, so you don't have to.
                </p>
                <div class="text-sm text-gray-500">
                    Maple Grove, Hennepin County, Minnesota 55311, USA<br>
                    <a href="mailto:letstalk@astroyds.com" class="hover:text-blue-600">letstalk@astroyds.com</a>
                </div>
            </div>

            <div>
                <h3 class="font-serif text-lg font-bold mb-4">Links</h3>
                <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                    <li><a href="/about.php" class="hover:text-blue-600 transition">About</a></li>
                    <li><a href="/companies/" class="hover:text-blue-600 transition">Companies</a></li>
                    <li><a href="/research/" class="hover:text-blue-600 transition">Research</a></li>
                    <li><a href="/blog/" class="hover:text-blue-600 transition">Blog</a></li>
                    <li><a href="/contact.php" class="hover:text-blue-600 transition">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-serif text-lg font-bold mb-4">Legal</h3>
                <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                    <li><a href="/safety.php" class="hover:text-blue-600 transition">Safety</a></li>
                    <li><a href="/privacy.php" class="hover:text-blue-600 transition">Privacy Policy</a></li>
                    <li><a href="/terms.php" class="hover:text-blue-600 transition">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800 text-center text-sm text-gray-500">
            &copy; <?= date('Y') ?> Astroyds. All rights reserved.
        </div>
    </footer>

    <!-- Scripts -->
    <script type="module" src="/assets/js/main.js"></script>
    <script type="module" src="/assets/js/support-chat-ui.js"></script>

    <!-- Deferred analytics/cookie banner -->
    <script type="module" src="/assets/js/analytics.js"></script>

</body>
</html>
