<div id="chatbot-root" class="fixed bottom-6 right-3 md:right-6 z-50 flex md:w-[30rem] w-[calc(100%-1.5rem)] md:h-[585px] h-[78vh] max-h-[calc(100vh-5.5rem)] flex-col bg-white rounded-2xl shadow-2xl border border-gray-100 transition-all duration-300 opacity-0 scale-95 pointer-events-none overflow-hidden" style="box-shadow: 0 10px 40px rgba(0,0,0,0.15);">

  <!-- Header -->
  <div class="bg-[#10a37f] p-3 rounded-t-2xl flex items-center justify-between">
    <div class="flex items-center gap-2">
      <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#10a37f">
          <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"/>
          <path d="M8 12C8 10.9 8.9 10 10 10C11.1 10 12 10.9 12 12C12 13.1 11.1 14 10 14C8.9 14 8 13.1 8 12Z" fill="white"/>
          <path d="M14 10C14 8.9 14.9 8 16 8C17.1 8 18 8.9 18 10C18 11.1 17.1 12 16 12C14.9 12 14 11.1 14 10Z" fill="white"/>
          <path d="M16 14C14.9 14 14 14.9 14 16C14 17.1 14.9 18 16 18C17.1 18 18 17.1 18 16C18 14.9 17.1 14 16 14Z" fill="white"/>
          <path d="M10 14C8.9 14 8 14.9 8 16C8 17.1 8.9 18 10 18C11.1 18 12 17.1 12 16C12 14.9 11.1 14 10 14Z" fill="white"/>
        </svg>
      </div>
      <div>
        <div class="font-semibold text-sm text-white">VERTEX AI</div>
        <div class="text-xs text-white/80">AI Assistant</div>
      </div>
    </div>
    <button id="chatbot-close-btn" class="p-1.5 hover:bg-white/20 rounded-lg transition-all">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
        <path d="M18 6L6 18M6 6l12 12"/>
      </svg>
    </button>
  </div>

  <!-- Messages -->
  <div id="chatbot-messages" class="min-h-0 flex-1 p-4 overflow-y-auto space-y-3 bg-gray-50">
    <div class="flex gap-2">
      <div class="w-6 h-6 bg-[#10a37f] rounded-full flex items-center justify-center shrink-0 mt-0.5">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="white">
          <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"/>
        </svg>
      </div>
      <div class="bg-white border border-gray-200 p-2.5 rounded-xl rounded-bl-sm text-xs text-gray-700 shadow-sm max-w-[90%]">
        Hi! I'm VERTEX AI Assistant 🤖<br>
        Ask me about our machines, prices, warranty or anything!
      </div>
    </div>
  </div>

  <!-- Input -->
  <div class="shrink-0 p-3 border-t bg-white rounded-b-2xl">
    <div class="flex gap-2 items-end">
      <textarea id="chat-input" rows="1" placeholder="Type your message..." 
        class="flex-1 p-2.5 border border-gray-200 rounded-xl text-xs resize-none focus:outline-none focus:border-[#10a37f] bg-gray-50"
        style="max-height: 60px;"></textarea>
      <button id="chat-send-btn" class="w-9 h-9 bg-[#10a37f] hover:bg-[#0d8a6d] text-white rounded-xl transition-all flex items-center justify-center shrink-0">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
        </svg>
      </button>
    </div>
  </div>
</div>

<!-- Floating Toggle Button -->
<button id="chat-toggle" class="fixed bottom-6 right-6 z-[60] w-16 h-16 bg-gradient-to-br from-[#10a37f] to-[#0d8a6d] shadow-2xl border-4 border-white rounded-full flex items-center justify-center text-white transition-all duration-300 hover:scale-110 hover:shadow-xl animate-bounce" style="box-shadow: 0 4px 20px rgba(16,163,127,0.4);">
  <svg id="chat-icon" width="32" height="32" viewBox="0 0 24 24" fill="none">
    <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z" fill="white"/>
    <path d="M8 12C8 10.9 8.9 10 10 10C11.1 10 12 10.9 12 12C12 13.1 11.1 14 10 14C8.9 14 8 13.1 8 12Z" fill="#10a37f"/>
    <path d="M14 10C14 8.9 14.9 8 16 8C17.1 8 18 8.9 18 10C18 11.1 17.1 12 16 12C14.9 12 14 11.1 14 10Z" fill="#10a37f"/>
    <path d="M16 14C14.9 14 14 14.9 14 16C14 17.1 14.9 18 16 18C17.1 18 18 17.1 18 16C18 14.9 17.1 14 16 14Z" fill="#10a37f"/>
    <path d="M10 14C8.9 14 8 14.9 8 16C8 17.1 8.9 18 10 18C11.1 18 12 17.1 12 16C12 14.9 11.1 14 10 14Z" fill="#10a37f"/>
  </svg>
</button>

<script>
(() => {
  'use strict';

  const root = document.getElementById('chatbot-root');
  const toggle = document.getElementById('chat-toggle');
  const icon = document.getElementById('chat-icon');
  const closeBtn = document.getElementById('chatbot-close-btn');
  const input = document.getElementById('chat-input');
  const sendBtn = document.getElementById('chat-send-btn');
  const messages = document.getElementById('chatbot-messages');

  let isOpen = false;

  const scrollMessagesToBottom = (behavior = 'auto') => {
    messages.scrollTo({
      top: messages.scrollHeight,
      behavior
    });
  };

  const resetInputHeight = () => {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 60) + 'px';
  };

  toggle.addEventListener('click', () => {
    isOpen = !isOpen;
    if (isOpen) {
      root.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
      root.classList.add('opacity-100', 'scale-100');
      toggle.classList.remove('animate-bounce');
      setTimeout(() => {
        input.focus();
        scrollMessagesToBottom();
      }, 300);
    } else {
      root.classList.remove('opacity-100', 'scale-100');
      root.classList.add('opacity-0', 'scale-95');
      toggle.classList.add('animate-bounce');
    }
  });

  closeBtn.addEventListener('click', () => {
    isOpen = false;
    root.classList.remove('opacity-100', 'scale-100');
    root.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
    toggle.classList.add('animate-bounce');
  });

  const getResponse = (msg) => {
    const responses = {
      // Greetings
      'hello': "👋 Hey there! How can I help you today?",
      'hi': "👋 Hi! What would you like to know?",
      'hey': "👋 Hey! Ask me anything about VERTEX machines!",
      'good morning': "🌞 Good morning! Ready to help you!",
      'good afternoon': "☀️ Good afternoon! How can I assist?",
      'good evening': "🌙 Good evening! What do you need?",
      
      // Products - Roti
      'roti': "🍞 <b>Roti Machines:</b><br>• RM300: 300 Roti/hr - ₹2.5L<br>• RM900: 900 Roti/hr - ₹4.8L<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>View →</a>",
      'chapati': "🍞 <b>Chapati/Roti Machine:</b><br>RM300: 300/hr, RM900: 900/hr<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>Details →</a>",
      'rm300': "🍞 RM300: 300 Roti/hr<br>Price: ₹2.5 Lakh",
      'rm900': "🍞 RM900: 900 Roti/hr<br>Price: ₹4.8 Lakh",
      'automatic roti': "🍞 Automatic Roti Machine<br>RM900 - 900/hr @ ₹4.8L",
      
      // Products - Khakhra
      'khakhra': "🥙 <b>Khakhra Machines:</b><br>• KM-01: 500 kg/hr - ₹3.2L<br>• KB-01: 400 kg/hr - ₹3.5L<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>View →</a>",
      'khakra': "🥙 Same as Khakhra! KM-01 & KB-01 available",
      'km-01': "🥙 KM-01: 500 kg/hr<br>Price: ₹3.2 Lakh",
      'kb-01': "🥙 KB-01: 400 kg/hr<br>Price: ₹3.5 Lakh",
      'bhakhri': "🥙 KB-01 makes Bhakhri too!",
      
      // Products - Dough
      'dough': "🥣 <b>Dough Machines:</b><br>• Flour Kneader FK-01<br>• Dough Divider DD-01<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>View →</a>",
      'kneader': "🥣 Flour Kneader - FK-01<br>Uniform dough, saves labor",
      'flour kneader': "🥣 FK-01 Flour Kneader<br>Heavy duty motor",
      'dough divider': "🥣 DD-01 Dough Divider<br>Precise portions",
      'fk-01': "🥣 FK-01: Flour Kneader<br>Price: ₹1.8 Lakh",
      'dd-01': "🥣 DD-01: Dough Divider<br>Price: ₹2.2 Lakh",
      
      // Price
      'price': "💰 <b>Price List:</b><br>• RM300: ₹2.5L | RM900: ₹4.8L<br>• KM-01: ₹3.2L | KB-01: ₹3.5L<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Get Quote →</a>",
      'cost': "💰 Prices range from ₹1.8L to ₹4.8L<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Contact for exact →</a>",
      'rate': "💰 Price starts ₹1.8L to ₹4.8L<br>Depends on model!",
      'discount': "💰 Contact us for best discounts! 😄",
      'offer': "💰 Check our latest offers!<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Contact →</a>",
      'quote': "💰 Get free quote!<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Request →</a>",
      
      // Company
      'about': "🏢 <b>VERTEX Enterprise</b><br>Since 2010 | 500+ Machines<br><a href='{{ route('about') }}' class='text-[#10a37f] underline'>More →</a>",
      'company': "🏢 VERTEX Enterprise<br>Food machinery mfg since 2010",
      'vertex': "🏢 VERTEX Enterprise<br>Premium Food Machinery!",
      'who are you': "🤖 I'm VERTEX AI Assistant! 🤖",
      'your name': "🤖 I'm VERTEX AI! 🤖",
      'since': "🏢 Manufacturing since 2010!<br>12+ years of experience",
      
      // Contact
      'contact': "📞 <b>Contact Us:</b><br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Click Here →</a>",
      'phone': "📞 Contact us for phone number<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>Get Details →</a>",
      'email': "📧 <a href='https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com' target='_blank' class='text-[#10a37f] underline'>hello.vertexenterprise@gmail.com</a>",
      'address': "📍 Check contact page<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>View →</a>",
      'location': "📍 Check contact page<br><a href='{{ route('contact') }}' class='text-[#10a37f] underline'>View →</a>",
      
      // Support
      'warranty': "🛠️ 1-Year Warranty<br>Dedicated service team!",
      'service': "🛠️ We provide service support!<br>24/7 assistance available",
      'maintenance': "🛠️ Low maintenance machines!<br>Easy to clean & operate",
      'support': "🛠️ We're here to help!<br>Contact for support",
      
      // Products List
      'products': "🔥 <b>Our Products:</b><br>• Roti Machines<br>• Khakhra Machines<br>• Dough Processors<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>View All →</a>",
      'machine': "🔥 We have roti, khakhra & dough machines!<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>See All →</a>",
      'machines': "🔥 Roti, Khakhra & Dough machines<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>View →</a>",
      'catalog': "🔥 See our full product range!<br><a href='{{ route('products') }}' class='text-[#10a37f] underline'>Catalog →</a>",
      
      // Gallery
      'gallery': "🖼️ Check our gallery!<br><a href='{{ route('gallery') }}' class='text-[#10a37f] underline'>View →</a>",
      'photo': "🖼️ We have lots of photos!<br><a href='{{ route('gallery') }}' class='text-[#10a37f] underline'>See →</a>",
      'video': "🎬 Watch machine videos!<br><a href='{{ route('video') }}' class='text-[#10a37f] underline'>Watch →</a>",
      
      // Shipping & Delivery
      'delivery': "🚚 Delivery across India!<br>Also export worldwide",
      'shipping': "🚚 We ship everywhere!<br>Safe packing guaranteed",
      'install': "🔧 Installation support available!<br>1 day setup",
      
      // Features
      'feature': "✨ Features: Automatic, SS304, Low power, Easy operation",
      'quality': "✨ 100% Quality Assured!<nSS304 grade steel",
      'material': "✨ SS304 Food Grade<br>Stainless steel quality",
      'capacity': "📊 Various capacities: 300 to 900 roti/hr, 400-500 kg/hr khakhra",
      
      // General Questions
      'help': "🤖 Ask me: roti, khakhra, price, warranty, products, contact, gallery",
      'what': "🤖 I can tell you about our machines, prices, warranty & more!",
      'ok': "😊 Sure! What else you want to know?",
      'okay': "😊 Sure! Anything else?",
      'thanks': "😊 You're welcome! 😊",
      'thank': "😊 Welcome! 😄",
      'thx': "😊 Thanks! 😄",
      
      // Fun
      'mark': "⭐⭐⭐⭐⭐ 100/100! 😂<br>Okay you win! 🎉",
      'marks': "⭐⭐⭐⭐⭐ 100/100! 😂<br>Okay you win! 🎉",
      'rating': "⭐⭐⭐⭐⭐ 5/5! 😄<br>Can I rate you too?",
      'good': "😊 Thanks! You're awesome! 😄",
      'bad': "😢 Oh no! Try asking about our machines? 🤔",
      'joke': "😂 Why did the roti go to school?<br>To become a SMART roti! 🤪",
      'funny': "🤣 You're funny! 😂",
      'lol': "😂 LMAO! 😂",
      'haha': "🤣 Hahaha! 😄",
      
      // Other
      'bye': "👋 Bye! Come back soon! 😊",
      'tata': "👋 Tata! Visit again! 😄",
      'sleep': "😴 I'm always awake! 24/7 at your service!",
      'busy': "😄 Never busy for you! Ask away!",
      'available': "✅ Always available! 24/7!",
      'working': "🔧 All machines working great!",
      'demo': "🎯 Demo available!<br>Contact for live demonstration",
      'training': "🎓 Free training provided!<br>Easy to operate"
    };

    for (const [key, value] of Object.entries(responses)) {
      if (msg.includes(key)) return value;
    }
    
    return "🤖 I didn't understand that. Try: roti, khakhra, price, warranty, products, contact, gallery, about, or ask for help!";
  };

  const addMessage = (text, isUser) => {
    const div = document.createElement('div');
    div.className = `flex gap-2 ${isUser ? 'justify-end' : ''}`;
    
    if (isUser) {
      div.innerHTML = `<div class="bg-[#10a37f] text-white p-2 rounded-xl rounded-br-sm text-xs max-w-[85%] shadow-sm">${text}</div>`;
    } else {
      div.innerHTML = `<div class="w-6 h-6 bg-[#10a37f] rounded-full flex items-center justify-center shrink-0 mt-0.5"><svg width="10" height="10" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"/></svg></div><div class="bg-white border border-gray-200 p-2.5 rounded-xl rounded-bl-sm text-xs text-gray-700 shadow-sm max-w-[85%]">${text}</div>`;
    }
    
    messages.appendChild(div);
    scrollMessagesToBottom('smooth');
  };

  const sendMessage = () => {
    const text = input.value.trim();
    if (!text) return;

    addMessage(text, true);
    input.value = '';
    resetInputHeight();
    
    const typing = document.createElement('div');
    typing.className = 'flex gap-2';
    typing.innerHTML = `<div class="w-6 h-6 bg-[#10a37f] rounded-full flex items-center justify-center shrink-0 mt-0.5"><svg width="10" height="10" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"/></svg></div><div class="bg-white border border-gray-200 p-2 rounded-xl text-xs text-gray-400">typing...</div>`;
    messages.appendChild(typing);
    scrollMessagesToBottom('smooth');

    setTimeout(() => {
      messages.removeChild(typing);
      addMessage(getResponse(text.toLowerCase()), false);
    }, 400 + Math.random() * 400);
  };

  sendBtn.addEventListener('click', sendMessage);
  input.addEventListener('keypress', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });

  input.addEventListener('input', () => {
    resetInputHeight();
  });

  resetInputHeight();

})();
</script>
