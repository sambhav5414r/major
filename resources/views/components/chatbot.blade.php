<div id="chatbot-root" class="fixed bottom-6 right-6 z-50 md:w-96 w-80 h-[520px] bg-white rounded-3xl shadow-2xl border border-gray-200 hidden transform transition-all duration-300" style="box-shadow: 0 20px 60px rgba(0,0,0,0.3);">

  <!-- Header -->
  <div class="bg-gradient-to-r from-[#173152] via-blue-800 to-[#173152] p-5 rounded-t-3xl text-white relative">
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
    <div class="bg-gradient-to-r from-[#F67325] via-orange-500 to-[#F67325] text-white p-4 rounded-2xl rounded-br-md max-w-[90%] self-start">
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
        class="flex-1 p-4 pr-14 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#F67325] focus:border-transparent resize-none bg-white shadow-sm" maxlength="300">
      <button id="chat-send-btn" class="w-12 h-12 bg-gradient-to-r from-[#F67325] via-orange-500 to-[#F67325] hover:from-orange-600 hover:to-orange-700 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center shrink-0">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>
    <div class="text-xs text-gray-500 mt-2 text-center cursor-pointer hover:text-[#F67325] transition-colors" id="chat-clear">Clear chat</div>
  </div>
</div>

<!-- Floating Toggle Button -->
<button id="chat-toggle" class="fixed bottom-6 right-6 z-[60] w-16 h-16 bg-gradient-to-br from-[#F67325] via-orange-500 to-[#F67325] hover:from-orange-500 hover:to-orange-600 shadow-2xl border-4 border-white/50 hover:border-white/80 rounded-full flex items-center justify-center text-white text-xl animate-pulse hover:animate-none hover:scale-110 transition-all duration-300" title="Ask VERTEX Assistant">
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
    messages.innerHTML = `<div class="bg-gradient-to-r from-[#F67325] via-orange-500 to-[#F67325] text-white p-4 rounded-2xl rounded-br-md max-w-[90%] self-start">
      <div class="font-semibold">Chat cleared!</div>
      <div class="text-sm mt-1">Ask anything about our date: ${chatDate.textContent}</div>
    </div>`;
    messagesData = [];
  });

  function addMessage(text, sender) {
    messagesData.push({text, sender});

    const div = document.createElement('div');
    div.className = `message-${sender === 'user' ? 'self-end' : 'self-start'} max-w-[90%] ${sender === 'user' ? 'bg-gradient-to-r from-[#173152] via-blue-800 to-[#173152]' : 'bg-gradient-to-r from-[#F67325] via-orange-500 to-[#F67325]'} text-white p-4 rounded-2xl ${sender === 'user' ? 'rounded-bl-md' : 'rounded-br-md'}`;

    div.innerHTML = text.replace(/\n/g, '<br>');
    messages.insertAdjacentElement('afterbegin', div);

    // Scroll to bottom
    messages.scrollTop = 0;
  }

function getResponse(msg) {
    const today = new Date().toLocaleDateString('en-IN');

    if (msg.includes('roti') || msg.includes('chapati') || msg.includes('rm300') || msg.includes('rm900')) {
      return `🍞 <strong>Roti Machines - Available Today: ${today}</strong><br><br>• <strong>RM300:</strong> 300 Roti/hr<br>• <strong>RM900:</strong> 900 Roti/hr (Stainless Steel Automatic)<br>• 360° baking tech<br>• SS304 food grade<br><br>Installation: 1 day | Warranty: 1 year<br><br><a href="{{ route('products') }}" class="font-bold underline">View All →</a>`;
    } else if (msg.includes('khakhra') || msg.includes('km-01') || msg.includes('kb-01')) {
      return `🥙 <strong>Khakhra Machines - Stock Ready: ${today}</strong><br><br>• <strong>KM-01:</strong> 500 kg/hr (SS Automatic)<br>• <strong>KB-01:</strong> 400 kg/hr (Khakhra & Bhakhri)<br>• Hygienic process, Fast production<br>• Easy to operate & clean<br><br>Perfect for commercial! <a href="{{ route('products') }}" class="font-bold underline">Details →</a>`;
    } else if (msg.includes('dough') || msg.includes('knead') || msg.includes('dd-01') || msg.includes('fk-01')) {
      return `🥣 <strong>Dough Machines - Dispatch ${today}</strong><br><br>• <strong>DD-01:</strong> Dough Divider (Precise portions)<br>• <strong>FK-01:</strong> Flour Kneader (Uniform dough)<br>• Heavy duty motor<br>• Low maintenance, Saves 80% labor<br><br><a href="{{ route('products') }}" class="font-bold underline">Explore →</a>`;
    } else if (msg.includes('price') || msg.includes('cost') || msg.includes('₹')) {
      return `💰 <strong>Latest Prices (${today})</strong><br><br>• Roti RM300: ₹2.5L | RM900: ₹4.8L<br>• Khakhra KM-01: ₹3.2L | KB-01: ₹3.5L<br>• Dough Kneader FK-01: ₹1.8L | Divider DD-01: ₹2.2L<br><br><strong>Get Instant Quote →</strong> <a href="{{ route('contact') }}" class="font-bold underline">Contact</a>`;
    } else if (msg.includes('today') || msg.includes('date')) {
      return `📅 <strong>Today's Date:</strong> ${today}<br><br>✅ Factory: 24/7<br>✅ Sales team: Available<br>✅ Demo machines: Running<br>✅ 500+ Machines Installed Globally<br><br>Ready to serve you!`;
    } else if (msg.includes('contact') || msg.includes('reach') || msg.includes('email') || msg.includes('phone')) {
      return `📞 <strong>Contact Us (${today})</strong><br><br>Visit: <a href="{{ route('contact') }}" class="font-bold underline">Contact Page</a><br><br>Or check Menu → Contact Us<br>Factory operating 24/7<br><strong>Quick response guaranteed!</strong>`;
    } else if (msg.includes('warranty') || msg.includes('service')) {
      return `🛠️ <strong>Support & Warranty</strong><br><br>• 1-Year Standard Warranty<br>• Dedicated Service Team<br>• Visit Menu → Support (Service | Warranty)<br><br>Menu → Support dropdown`;
    } else if (msg.includes('gallery') || msg.includes('images') || msg.includes('photos')) {
      return `🖼️ <strong>Machine Gallery</strong><br><br>View 100+ installation photos<br><a href="{{ route('gallery') }}" class="font-bold underline">Gallery Page →</a><br><br>Menu → Gallery`;
    } else if (msg.includes('about') || msg.includes('company') || msg.includes('since')) {
      return `🏢 <strong>About VERTEX (${today})</strong><br><br>• Manufacturing since <strong>2010</strong><br>• Premium Food Machinery<br>• 500+ Machines Installed Worldwide<br>• Innovation For Life<br><br><a href="{{ route('about') }}" class="font-bold underline">About Us →</a>`;
    } else if (msg.includes('products') || msg.includes('machines') || msg.includes('list')) {
      return `🔥 <strong>Our Product Range</strong><br><br>6 Premium Machines:<br>• Khakhra Making (KM-01, KB-01)<br>• Roti Machines (RM300, RM900)<br>• Dough Processing (DD-01, FK-01)<br><br><a href="{{ route('products') }}" class="font-bold underline">Full Products →</a>`;
    } else {
      return `🤖 <strong>VERTEX Assistant (${today})</strong><br><br><strong>Try asking:</strong><br>• "roti machine" → Roti details<br>• "khakhra" → Khakhra specs<br>• "dough divider" → Dough machines<br>• "price" → Latest pricing<br>• "warranty" → Support info<br>• "gallery" → Photos<br>• "about" → Company info<br>• "contact" → Reach us<br><br><a href="{{ route('products') }}" class="font-bold underline">Products</a>`;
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
