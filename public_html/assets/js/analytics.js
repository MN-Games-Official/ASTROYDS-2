// analytics.js
document.addEventListener('DOMContentLoaded', () => {
    const cookieConsent = localStorage.getItem('astroyds_cookie_consent');

    if (!cookieConsent) {
        showCookieBanner();
    } else if (cookieConsent === 'accepted') {
        enableAnalytics();
    }
});

function showCookieBanner() {
    const banner = document.createElement('div');
    banner.id = 'cookie-consent-banner';
    banner.className = 'fixed bottom-4 left-4 right-4 md:left-auto md:right-4 md:w-96 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-black dark:text-white p-6 rounded-lg shadow-2xl z-50 flex flex-col gap-4';
    banner.innerHTML = `
        <h3 class="font-bold text-lg">Your Privacy</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">We use cookies and Microsoft Clarity to understand how you interact with our website. This helps us improve our services. By clicking "Accept", you consent to our use of these technologies.</p>
        <div class="flex gap-4 justify-end mt-2">
            <button id="decline-cookies" class="text-gray-500 hover:text-black dark:text-gray-400 dark:hover:text-white px-4 py-2 text-sm transition">Decline</button>
            <button id="accept-cookies" class="bg-black text-white dark:bg-white dark:text-black px-6 py-2 rounded font-semibold text-sm hover:bg-gray-800 dark:hover:bg-gray-200 transition">Accept</button>
        </div>
    `;

    document.body.appendChild(banner);

    document.getElementById('accept-cookies').addEventListener('click', () => {
        localStorage.setItem('astroyds_cookie_consent', 'accepted');
        banner.remove();
        enableAnalytics();
    });

    document.getElementById('decline-cookies').addEventListener('click', () => {
        localStorage.setItem('astroyds_cookie_consent', 'declined');
        banner.remove();
    });
}

function enableAnalytics() {
    // Inject Microsoft Clarity script if CLARITY_ID is set
    if (window.CLARITY_ID) {
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", window.CLARITY_ID);
    }
}
