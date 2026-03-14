// support-chat-ui.js
document.addEventListener('DOMContentLoaded', () => {
    // Basic Chatbot UI skeleton
    const chatContainer = document.createElement('div');
    chatContainer.id = 'support-chat-widget';
    chatContainer.className = 'fixed bottom-4 right-4 z-40 hidden md:block'; // Hidden on mobile for now

    chatContainer.innerHTML = `
        <button id="chat-toggle" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-transform hover:scale-105" aria-label="Open support chat">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.068.157 2.148.279 3.238.364.466.037.893.281 1.153.671L12 21l2.652-3.978c.26-.39.687-.634 1.153-.67 1.09-.086 2.17-.208 3.238-.365 1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
            </svg>
        </button>

        <div id="chat-window" class="hidden absolute bottom-20 right-0 w-80 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-lg shadow-xl overflow-hidden flex flex-col h-96">
            <div class="bg-blue-600 text-white p-4 flex justify-between items-center">
                <span class="font-semibold">Astroyds Support</span>
                <button id="chat-close" class="hover:text-gray-200">&times;</button>
            </div>
            <div id="chat-messages" class="flex-1 p-4 overflow-y-auto bg-gray-50 dark:bg-gray-800 text-sm">
                <div class="bg-gray-200 dark:bg-gray-700 text-black dark:text-white p-3 rounded-lg rounded-tl-none max-w-[80%] mb-4">
                    Hello! How can we help you move forward today?
                </div>
            </div>
            <form id="chat-form" class="p-3 border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 flex">
                <input type="text" id="chat-input" placeholder="Type a message..." class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-l-md focus:outline-none focus:ring-1 focus:ring-blue-500 dark:bg-gray-800 dark:text-white" required>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">Send</button>
            </form>
        </div>
    `;

    document.body.appendChild(chatContainer);

    const toggleBtn = document.getElementById('chat-toggle');
    const closeBtn = document.getElementById('chat-close');
    const chatWindow = document.getElementById('chat-window');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');

    // Local storage key for simple chat history
    const chatHistoryKey = 'astroyds_chat_history';

    // Load history
    const history = JSON.parse(localStorage.getItem(chatHistoryKey) || '[]');
    history.forEach(msg => appendMessage(msg.text, msg.sender));

    function appendMessage(text, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.className = sender === 'user'
            ? 'bg-blue-600 text-white p-3 rounded-lg rounded-tr-none max-w-[80%] mb-4 ml-auto'
            : 'bg-gray-200 dark:bg-gray-700 text-black dark:text-white p-3 rounded-lg rounded-tl-none max-w-[80%] mb-4';
        msgDiv.textContent = text;
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function saveMessage(text, sender) {
        const history = JSON.parse(localStorage.getItem(chatHistoryKey) || '[]');
        history.push({ text, sender });
        localStorage.setItem(chatHistoryKey, JSON.stringify(history));
    }

    toggleBtn.addEventListener('click', () => {
        chatWindow.classList.toggle('hidden');
        if (!chatWindow.classList.contains('hidden')) {
            chatInput.focus();
        }
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.add('hidden');
    });

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = chatInput.value.trim();
        if (text) {
            appendMessage(text, 'user');
            saveMessage(text, 'user');
            chatInput.value = '';

            // Simulate bot response
            setTimeout(() => {
                const responseText = "Thank you for reaching out. A human representative will review your message shortly.";
                appendMessage(responseText, 'bot');
                saveMessage(responseText, 'bot');
            }, 1000);
        }
    });
});
