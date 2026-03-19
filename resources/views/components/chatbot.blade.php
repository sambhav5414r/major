<div id="chatbot-root" class="fixed bottom-6 right-6 z-50 md:w-96 w-80 h-[520px] bg-white rounded-3xl shadow-2xl border border-gray-200 hidden transform transition-all duration-300" style="box-shadow: 0 20px 60px rgba(0,0,0,0.3);">

  <!-- Header -->
  <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-5 rounded-t-3xl text-white relative">
    <div class="flex items-center justify-between">
      <div>
        <div class="font-bold text-xl">VERTEX Support</div>
        <div class="text-sm opacity-90 mt-1">Ask about our machines</div>
      </div>
      <button id="chatbot-close-btn" class="p-2 hover:bg-white/20 rounded-xl transition-all">
        <i class="fas fa-times text-lg"></i>
      </button>
    </div>
  </div>

  <!-- Messages Scroll Area -->
  <div id="chatbot-messages" class="h-[360px] p-5 overflow-y-auto space-y-3 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-transparent flex flex-col-reverse">
    <div class="bot-message bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-2xl rounded-br-md max-w-[90%] self-start">
      <div class="font-semibold">Hello! 👋</div>
      <div class="text-sm mt-1 leading-relaxed">Today is <strong id="chat-date"></strong><br><br>I'm here to help with:
        <br>• Roti Making Machines
        <br>• Khakhra Machines
        <br>• Dough Processors
        <br>• Flour Kneaders</div>
    </div>
  </div>

  <!-- Input Box -->
  <div class="p-5 pt-0 border-t bg-gray-50/50 rounded-b-3xl">
    <div class="flex gap-3">
      <input id="chat-input" type="text" placeholder="Ask about roti machine capacity, khakhra specs..."
        class="flex-1 p-4 pr-14 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none bg-white shadow-sm" maxlength="300">
      <button id="chat-send-btn" class="w-12 h-12 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center shrink-0">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>
    <div class="text-xs text-gray-500 mt-2 text-center cursor-pointer hover:text-blue-600 transition-colors" id="chat-clear">Clear chat</div>
  </div>
</div>

<!-- Floating Toggle Button -->
<button id="chat-toggle" class="fixed bottom-6 right-6 z-[60] w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 shadow-2xl border-4 border-white/50 hover:border-white/80 rounded-full flex items-center justify-center text-white text-xl animate-pulse hover:animate-none hover:scale-110 transition-all duration-300" title="Ask VERTEX Assistant">
  <i class="fas fa-comments"></i>
</button>

<script>
(() => {
  'use strict';

  const root = document.getElementById('chatbot-root');
  const toggle = document.getElementById('chat-toggle');
  const closeBtn = document.getElementById('chatbot-close-btn');
  const input = document.getElementById('chat-input');
  const sendBtn = document.getElementById('chat-send-btn');
  const messages = document.getElementById('chatbot-messages');
  const clearBtn = document.getElementById('chat-clear');
  const chatDate = document.getElementById('chat-date');

  // Set current date
  chatDate.textContent = new Date().toLocaleDateString('en-IN', {
    weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
  });

  let messagesData = [];

  // Toggle visibility
  toggle.addEventListener('click', () => {
    root.classList.toggle('hidden');
    if (!root.classList.contains('hidden')) {
      setTimeout(() => input.focus(), 200);
    }
  });

  closeBtn.addEventListener('click', () => root.classList.add('hidden'));

  // Send message
  const sendMessage = () => {
    const text = input.value.trim();
    if (!text) return;

    // Add user message
    addMessage(text, 'user');
    input.value = '';

    // Bot response
    setTimeout(() => {
      const response = getResponse(text.toLowerCase());
      addMessage(response, 'bot');
    }, Math.random() * 800 + 400);
  };

  sendBtn.addEventListener('click', sendMessage);
  input.addEventListener('keypress', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });

  clearBtn.addEventListener('click', () => {
    messages.innerHTML = `<div class="bot-message bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-2xl rounded-br-md max-w-[90%] self-start">
      <div class="font-semibold">Chat cleared!</div>
      <div class="text-sm mt-1">Ask anything about our date: ${chatDate.textContent}</div>
    </div>`;
    messagesData = [];
  });

  function addMessage(text, sender) {
    messagesData.push({text, sender});

    const div = document.createElement('div');
    div.className = `message-${sender === 'user' ? 'self-end' : 'self-start'} max-w-[90%] ${sender === 'user' ? 'bg-gradient-to-r from-orange-500 to-orange-600' : 'bg-gradient-to-r from-blue-500 to-blue-600'} text-white p-4 rounded-2xl ${sender === 'user' ? 'rounded-bl-md' : 'rounded-br-md'}`;

    div.innerHTML = text.replace(/\n/g, '<br>');
    messages.insertAdjacentElement('afterbegin', div);

    // Scroll to bottom
    messages.scrollTop = 0;
  }

  function getResponse(msg) {
    const today = new Date().toLocaleDateString('en-IN');

    if (msg.includes('roti') || msg.includes('chapati')) {
      return `🍞 <strong>Roti Machines - Available Today: ${today}</strong><br><br>• 300 Roti/hr (RM300): ₹2.5L<br>• 900 Roti/hr (RM900): ₹4.8L<br>• 360° baking tech<br>• SS304 food grade<br><br>Installation: 1 day<br>Warranty: 1 year<br><br>Want quote?`;
    } else if (msg.includes('khakhra')) {
      return `🥙 <strong>Khakhra Machines - Stock Ready: ${today}</strong><br><br>• Stainless Steel Auto<br>• 400-500kg/hr capacity<br>• Perfect crisp texture<br>• Easy clean design<br><br>Perfect for commercial production!`;
    } else if (msg.includes('dough') || msg.includes('knead')) {
      return `🥣 <strong>Dough Machines - Dispatch ${today}</strong><br><br>• Flour Kneader (50kg batch)<br>• Dough Divider (30 portions/min)<br>• Heavy duty motor<br>• Low maintenance<br><br>Saves 80% labor!`;
    } else if (msg.includes('price') || msg.includes('cost')) {
      return `💰 <strong>Latest Prices (${today})</strong><br><br>Roti 300: ₹2.5L<br>Roti 900: ₹4.8L<br>Khakhra: ₹3.2L<br>Dough Kneader: ₹1.8L<br><br><strong>Fill form → Instant quote!</strong>`;
    } else if (msg.includes('today') || msg.includes('date')) {
      return `📅 <strong>Today's Date:</strong> ${today}<br><br>Factory operating 24/7<br>Sales team available<br>Demo machines running<br><br>Ready to serve you!`;
    } else {
      return `🤖 <strong>Quick Help (${today})</strong><br><br>Popular queries:<br><strong>"roti"</strong> → Roti specs<br><strong>"khakhra"</strong> → Khakhra details<br><strong>"price"</strong> → Current pricing<br><strong>"today"</strong> → Date info<br><br>Or visit <a href="{{ route('products') }}" class="font-bold underline">Products</a>`;
    }
  }

  // Close on outside click
  document.addEventListener('click', e => {
    if (!root.contains(e.target) && !toggle.contains(e.target)) {
      root.classList.add('hidden');
    }
  });

})();
</script>
