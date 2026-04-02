<x-guest-layout>
    <!-- Confetti Container -->
    <div id="confetti-container" class="fixed inset-0 pointer-events-none z-50 overflow-hidden"></div>
    
    <!-- Delivery Truck Animation -->
    <div id="truck-scene" class="fixed inset-0 pointer-events-none z-40" style="display: none;">
        <!-- Sky with gradient -->
        <div class="absolute inset-0 bg-gradient-to-b from-blue-500 via-blue-400 to-green-300"></div>
        
        <!-- Sun with glow -->
        <div class="absolute top-8 right-16">
            <div class="w-24 h-24 bg-gradient-to-br from-yellow-200 to-yellow-400 rounded-full" style="box-shadow: 0 0 100px rgba(253, 224, 71, 0.9), 0 0 200px rgba(253, 224, 71, 0.5);"></div>
        </div>
        
        <!-- Clouds -->
        <div class="absolute top-12 left-1/4 text-8xl animate-cloud" style="animation: cloudDrift 8s ease-in-out infinite; filter: drop-shadow(3px 5px 8px rgba(0,0,0,0.1));">☁️</div>
        <div class="absolute top-20 left-1/2 text-6xl animate-cloud" style="animation: cloudDrift 8s ease-in-out infinite 2s; filter: drop-shadow(3px 5px 8px rgba(0,0,0,0.1));">☁️</div>
        <div class="absolute top-16 left-3/4 text-5xl animate-cloud" style="animation: cloudDrift 8s ease-in-out infinite 1s; filter: drop-shadow(3px 5px 8px rgba(0,0,0,0.1));">☁️</div>
        
        <!-- Buildings in background (City) -->
        <div class="absolute bottom-40 w-full">
            <svg viewBox="0 0 1440 120" class="w-full">
                <!-- Far buildings -->
                <rect x="20" y="80" width="60" height="40" fill="#6b7280" rx="2"/>
                <rect x="90" y="60" width="80" height="60" fill="#9ca3af" rx="2"/>
                <rect x="180" y="70" width="50" height="50" fill="#6b7280" rx="2"/>
                <rect x="240" y="40" width="100" height="80" fill="#78716c" rx="2"/>
                <rect x="350" y="65" width="70" height="55" fill="#9ca3af" rx="2"/>
                <rect x="430" y="50" width="90" height="70" fill="#6b7280" rx="2"/>
                <rect x="530" y="75" width="60" height="45" fill="#78716c" rx="2"/>
                <rect x="600" y="35" width="110" height="85" fill="#9ca3af" rx="2"/>
                <rect x="720" y="60" width="75" height="60" fill="#6b7280" rx="2"/>
                <rect x="805" y="45" width="85" height="75" fill="#78716c" rx="2"/>
                <rect x="900" y="70" width="55" height="50" fill="#9ca3af" rx="2"/>
                <rect x="965" y="55" width="95" height="65" fill="#6b7280" rx="2"/>
                <rect x="1070" y="40" width="70" height="80" fill="#78716c" rx="2"/>
                <rect x="1150" y="65" width="80" height="55" fill="#9ca3af" rx="2"/>
                <rect x="1240" y="50" width="60" height="70" fill="#6b7280" rx="2"/>
                <rect x="1310" y="70" width="90" height="50" fill="#78716c" rx="2"/>
                <rect x="1410" y="55" width="50" height="65" fill="#9ca3af" rx="2"/>
                <!-- Windows -->
                <g fill="#fef08a" opacity="0.6">
                    <rect x="100" y="70" width="8" height="10"/><rect x="115" y="70" width="8" height="10"/><rect x="130" y="70" width="8" height="10"/>
                    <rect x="100" y="85" width="8" height="10"/><rect x="115" y="85" width="8" height="10"/><rect x="130" y="85" width="8" height="10"/>
                    <rect x="250" y="50" width="10" height="12"/><rect x="268" y="50" width="10" height="12"/><rect x="286" y="50" width="10" height="12"/>
                    <rect x="250" y="70" width="10" height="12"/><rect x="268" y="70" width="10" height="12"/><rect x="286" y="70" width="10" height="12"/>
                    <rect x="440" y="60" width="10" height="12"/><rect x="458" y="60" width="10" height="12"/>
                    <rect x="440" y="80" width="10" height="12"/><rect x="458" y="80" width="10" height="12"/>
                    <rect x="610" y="45" width="10" height="12"/><rect x="628" y="45" width="10" height="12"/><rect x="646" y="45" width="10" height="12"/>
                    <rect x="610" y="65" width="10" height="12"/><rect x="628" y="65" width="10" height="12"/><rect x="646" y="65" width="10" height="12"/>
                    <rect x="610" y="85" width="10" height="12"/><rect x="628" y="85" width="10" height="12"/><rect x="646" y="85" width="10" height="12"/>
                    <rect x="815" y="55" width="10" height="12"/><rect x="833" y="55" width="10" height="12"/>
                    <rect x="815" y="75" width="10" height="12"/><rect x="833" y="75" width="10" height="12"/>
                    <rect x="975" y="65" width="10" height="12"/><rect x="993" y="65" width="10" height="12"/>
                    <rect x="975" y="85" width="10" height="12"/><rect x="993" y="85" width="10" height="12"/>
                </g>
            </svg>
        </div>
        
        <!-- Mountains -->
        <div class="absolute bottom-36 w-full">
            <svg viewBox="0 0 1440 60" class="w-full">
                <path fill="#78716c" d="M0,60 L0,30 L150,10 L300,25 L450,5 L600,20 L750,8 L900,25 L1050,12 L1200,28 L1350,15 L1440,30 L1440,60 Z"/>
                <path fill="#a8a29e" d="M0,60 L0,40 L200,20 L400,35 L600,15 L800,30 L1000,18 L1200,38 L1440,40 L1440,60 Z"/>
            </svg>
        </div>
        
        <!-- Green Hills -->
        <div class="absolute bottom-32 w-full">
            <svg viewBox="0 0 1440 40" class="w-full">
                <path fill="#22c55e" d="M0,40 Q180,10 360,25 T720,15 T1080,28 T1440,20 L1440,40 Z"/>
                <path fill="#16a34a" d="M0,40 Q240,15 480,28 T960,18 T1440,32 L1440,40 Z"/>
            </svg>
        </div>
        
        <!-- Grass strip -->
        <div class="absolute bottom-28 w-full h-4 bg-gradient-to-b from-green-600 to-green-700"></div>
        
        <!-- Road -->
        <div class="absolute bottom-0 w-full h-28 bg-gradient-to-b from-gray-700 via-gray-800 to-gray-900">
            <!-- Road texture -->
            <div class="absolute inset-0 opacity-5" style="background-image: repeating-linear-gradient(90deg, transparent, transparent 3px, rgba(255,255,255,0.1) 3px, rgba(255,255,255,0.1) 6px);"></div>
            <!-- Top edge line -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gray-400"></div>
            <!-- Bottom edge line -->
            <div class="absolute bottom-0 left-0 right-0 h-3 bg-yellow-800"></div>
            <!-- Animated dashed center line -->
            <div class="absolute top-1/2 left-0 w-full transform -translate-y-1/2">
                <div class="flex w-[400%]" style="animation: roadMove 0.3s linear infinite;">
                    @for($i = 0; $i < 60; $i++)
                    <div class="flex-shrink-0 mx-5"><div class="w-16 h-3 bg-yellow-400 rounded shadow-lg"></div></div>
                    @endfor
                </div>
            </div>
        </div>
        

        <!-- REALISTIC BIG DELIVERY TRUCK -->
        <div id="delivery-truck" class="absolute bottom-4 -left-[900px]">
            <div class="truck-move" style="animation: truckDrive 4.5s ease-in-out forwards;">
                <svg width="750" height="260" viewBox="0 0 750 260">
                    <defs>
                        <!-- Box Gradient -->
                        <linearGradient id="boxGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#3b82f6"/>
                            <stop offset="50%" style="stop-color:#2563eb"/>
                            <stop offset="100%" style="stop-color:#1d4ed8"/>
                        </linearGradient>
                        <!-- Cab Gradient -->
                        <linearGradient id="cabBlueGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#60a5fa"/>
                            <stop offset="100%" style="stop-color:#3b82f6"/>
                        </linearGradient>
                        <!-- Glass Gradient -->
                        <linearGradient id="glassGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#93c5fd"/>
                            <stop offset="100%" style="stop-color:#60a5fa"/>
                        </linearGradient>
                        <!-- Wheel Gradient -->
                        <radialGradient id="wheelGrad" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" style="stop-color:#4b5563"/>
                            <stop offset="70%" style="stop-color:#1f2937"/>
                            <stop offset="100%" style="stop-color:#111827"/>
                        </radialGradient>
                    </defs>
                    
                    <!-- Truck Shadow -->
                    <ellipse cx="340" cy="248" rx="300" ry="14" fill="rgba(0,0,0,0.3)"/>
                    
                    <!-- === CARGO BOX === -->
                    <g id="cargo-box">
                        <!-- Main box body -->
                        <rect x="15" y="55" width="450" height="160" rx="12" fill="url(#boxGrad)"/>
                        
                        <!-- Top shine -->
                        <rect x="15" y="55" width="450" height="25" rx="12" fill="rgba(255,255,255,0.12)"/>
                        
                        <!-- Box texture lines -->
                        <rect x="20" y="90" width="440" height="3" fill="rgba(255,255,255,0.08)"/>
                        <rect x="20" y="125" width="440" height="3" fill="rgba(255,255,255,0.08)"/>
                        <rect x="20" y="160" width="440" height="3" fill="rgba(255,255,255,0.08)"/>
                        <rect x="20" y="195" width="440" height="3" fill="rgba(255,255,255,0.08)"/>
                        
                        <!-- Company Logo Area -->
                        <rect x="125" y="100" width="220" height="80" rx="10" fill="white"/>
                        <text x="235" y="155" text-anchor="middle" font-family="Arial Black, sans-serif" font-size="42" font-weight="900" fill="#1d4ed8">VERTEX</text>
                        
                        <!-- Delivery Icon -->
                        <circle cx="390" y="180" r="32" fill="rgba(255,255,255,0.2)"/>
                        <text x="390" y="192" text-anchor="middle" font-size="32">📦</text>
                        
                        <!-- Box bottom rail -->
                        <rect x="15" y="205" width="450" height="14" rx="5" fill="#1e40af"/>
                        
                        <!-- Rear lights -->
                        <rect x="18" y="70" width="10" height="40" rx="4" fill="#ef4444"/>
                        <rect x="18" y="120" width="10" height="40" rx="4" fill="#fbbf24"/>
                        <rect x="18" y="170" width="10" height="30" rx="4" fill="#ef4444"/>
                    </g>
                    
                    <!-- === TRUCK CAB === -->
                    <g id="truck-cab">
                        <!-- Cab body -->
                        <path d="M475,95 L475,220 L630,220 L630,160 Q630,95 555,95 Z" fill="url(#cabBlueGrad)"/>
                        
                        <!-- Cab roof with sunvisor -->
                        <rect x="475" y="75" width="60" height="28" rx="12" fill="#2563eb"/>
                        <!-- Sunvisor -->
                        <rect x="470" y="68" width="70" height="12" rx="6" fill="#1d4ed8"/>
                        
                        <!-- Air deflector -->
                        <path d="M465,68 Q495,45 525,68" stroke="#1d4ed8" stroke-width="8" fill="none" stroke-linecap="round"/>
                        
                        <!-- Windshield -->
                        <path d="M490,100 L490,155 L570,155 Q600,155 600,125 L600,100 Z" fill="url(#glassGrad)"/>
                        <!-- Windshield reflection -->
                        <path d="M495,105 L495,120 L540,120 L540,105 Z" fill="rgba(255,255,255,0.4)"/>
                        
                        <!-- Side window -->
                        <rect x="488" y="162" width="38" height="40" rx="5" fill="url(#glassGrad)"/>
                        
                        <!-- Door line -->
                        <line x1="530" y1="155" x2="530" y2="218" stroke="#1d4ed8" stroke-width="3"/>
                        
                        <!-- Door handle -->
                        <rect x="534" y="185" width="16" height="7" rx="3" fill="#e5e7eb"/>
                        
                        <!-- Engine hood -->
                        <rect x="590,95" width="40" height="125" rx="8" fill="#2563eb"/>
                        
                        <!-- Hood details -->
                        <rect x="597" y="105" width="26" height="4" rx="2" fill="#1e40af"/>
                        <rect x="597" y="115" width="26" height="4" rx="2" fill="#1e40af"/>
                        <rect x="597" y="125" width="26" height="4" rx="2" fill="#1e40af"/>
                        
                        <!-- Grille -->
                        <rect x="628" y="110" width="8" height="85" rx="2" fill="#1f2937"/>
                        <line x1="632" y1="118" x2="632" y2="130" stroke="#374151" stroke-width="3"/>
                        <line x1="632" y1="138" x2="632" y2="150" stroke="#374151" stroke-width="3"/>
                        <line x1="632" y1="158" x2="632" y2="170" stroke="#374151" stroke-width="3"/>
                        <line x1="632" y1="178" x2="632" y2="190" stroke="#374151" stroke-width="3"/>
                        
                        <!-- Headlights -->
                        <ellipse cx="630" cy="200" rx="7" ry="10" fill="#fef08a" class="glow-light"/>
                        <ellipse cx="630" cy="200" rx="4" ry="6" fill="#fef9c3"/>
                        
                        <!-- Bumper -->
                        <rect x="590" y="215" width="45" height="10" rx="4" fill="#4b5563"/>
                        
                        <!-- Side mirror -->
                        <rect x="468" y="130" width="14" height="32" rx="4" fill="#1f2937"/>
                        <rect x="463" y="140" width="8" height="20" rx="3" fill="#374151"/>
                        
                        <!-- Step -->
                        <rect x="525" y="218" width="55" height="6" rx="2" fill="#6b7280"/>
                        
                        <!-- Marker lights -->
                        <circle cx="485" y="82" r="5" fill="#fef08a"/>
                        <circle cx="505" y="82" r="5" fill="#fef08a"/>
                        <circle x="525" y="82" r="5" fill="#fef08a"/>
                    </g>
                    
                    <!-- === WHEELS === -->
                    <g id="truck-wheels">
                        <!-- Rear dual wheels -->
                        <g style="animation: wheelSpin 0.08s linear infinite; transform-origin: 95px 235px;">
                            <circle cx="95" cy="235" r="35" fill="url(#wheelGrad)"/>
                            <circle cx="95" cy="235" r="28" fill="#374151"/>
                            <circle cx="95" cy="235" r="14" fill="#6b7280"/>
                            <circle cx="95" cy="235" r="6" fill="#9ca3af"/>
                        </g>
                        <g style="animation: wheelSpin 0.08s linear infinite; transform-origin: 165px 235px;">
                            <circle cx="165" cy="235" r="35" fill="url(#wheelGrad)"/>
                            <circle cx="165" cy="235" r="28" fill="#374151"/>
                            <circle cx="165" cy="235" r="14" fill="#6b7280"/>
                            <circle cx="165" cy="235" r="6" fill="#9ca3af"/>
                        </g>
                        
                        <!-- Middle wheel -->
                        <g style="animation: wheelSpin 0.08s linear infinite; transform-origin: 280px 235px;">
                            <circle cx="280" cy="235" r="35" fill="url(#wheelGrad)"/>
                            <circle cx="280" cy="235" r="28" fill="#374151"/>
                            <circle cx="280" cy="235" r="14" fill="#6b7280"/>
                            <circle cx="280" cy="235" r="6" fill="#9ca3af"/>
                        </g>
                        
                        <!-- Front wheel -->
                        <g style="animation: wheelSpin 0.08s linear infinite; transform-origin: 550px 235px;">
                            <circle cx="550" cy="235" r="35" fill="url(#wheelGrad)"/>
                            <circle cx="550" cy="235" r="28" fill="#374151"/>
                            <circle cx="550" cy="235" r="14" fill="#6b7280"/>
                            <circle cx="550" cy="235" r="6" fill="#9ca3af"/>
                        </g>
                    </g>
                    
                    <!-- Exhaust -->
                    <rect x="460" y="185" width="12" height="45" rx="5" fill="#6b7280"/>
                </svg>
                
                <!-- Exhaust smoke -->
                <div class="absolute" style="left: -15px; top: 160px;">
                    <div class="exhaust-puff"></div>
                    <div class="exhaust-puff" style="animation-delay: 0.25s;"></div>
                    <div class="exhaust-puff" style="animation-delay: 0.5s;"></div>
                    <div class="exhaust-puff" style="animation-delay: 0.75s;"></div>
                </div>
            </div>
        </div>
        
        <!-- Delivery Banner -->
        <div id="delivery-banner" class="absolute top-1/4 left-1/2 transform -translate-x-1/2" style="opacity: 0;">
            <div class="bg-gradient-to-r from-green-500 via-green-600 to-green-700 text-white px-14 py-10 rounded-3xl shadow-2xl border-5 border-yellow-400" style="border: 5px solid #fbbf24;">
                <div class="flex items-center gap-8">
                    <div class="text-8xl animate-bounce">🚚</div>
                    <div class="text-center">
                        <h2 class="text-4xl font-black tracking-wide">Your Order is On The Way!</h2>
                        <p class="text-green-100 font-semibold text-xl mt-2">Product will be delivered soon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="min-h-[60vh] flex items-center justify-center bg-gradient-to-br from-green-50 to-emerald-50 py-12">
        <div class="text-center max-w-2xl mx-auto px-4">
            <!-- Success Icon -->
            <div class="w-32 h-32 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                <i class="fas fa-check text-6xl text-green-600"></i>
            </div>
            
            <!-- Title -->
            <h1 class="text-4xl font-bold text-primary mb-4">Payment Successful!</h1>
            <p class="text-gray-600 text-lg mb-8">Thank you for your order. Your transaction has been completed successfully.</p>
            
            <!-- Order Details Card -->
            @if(isset($latestOrder) && $latestOrder)
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8 text-left">
                <div class="flex flex-col sm:flex-row items-center justify-between mb-6 pb-4 border-b border-gray-200 gap-4">
                    <div class="text-center sm:text-left">
                        <h3 class="text-lg font-bold text-gray-800">Order #{{ $latestOrder->id }}</h3>
                        <p class="text-sm text-gray-500">Placed on {{ $latestOrder->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                    <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                        <i class="fas fa-check-circle mr-1"></i> Confirmed
                    </span>
                </div>
                
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3 text-center">Products Ordered</h4>
                    @foreach($latestOrder->items as $item)
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-800">{{ $item->product->title ?? 'Product' }} x {{ $item->quantity }}</span>
                        <span class="font-semibold text-gray-800">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                    @endforeach
                </div>
                
                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <span class="text-lg font-bold text-gray-800">Total Amount</span>
                    <span class="text-2xl font-bold text-green-600">₹{{ number_format($latestOrder->total_amount, 2) }}</span>
                </div>
            </div>
            @endif
            
            <!-- Download Invoice Button -->
            @if(isset($latestOrder) && $latestOrder)
            <div class="bg-gradient-to-r from-[#173152] to-[#192F51] rounded-2xl p-6 mb-8">
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <div class="text-center sm:text-left">
                        <h3 class="text-white font-bold text-lg">Download Your Invoice</h3>
                        <p class="text-gray-300 text-sm">Get your invoice with GST, warranty details</p>
                    </div>
                    <a href="{{ route('invoice.download', $latestOrder->id) }}" 
                       class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-4 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center gap-3 whitespace-nowrap">
                        <i class="fas fa-file-pdf text-xl"></i>
                        <span>Download Invoice PDF</span>
                    </a>
                </div>
            </div>
            @endif
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-home mr-2"></i> Go to Home
                </a>
                <a href="{{ route('products') }}" class="bg-white hover:bg-gray-50 text-[#173152] border-2 border-[#173152] px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-box mr-2"></i> Browse Products
                </a>
            </div>
             
            <!-- Info Message -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <p class="text-blue-700 text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    You can also download your invoice anytime from your order history.
                </p>
            </div>
        </div>
    </section>

    <style>
        /* Confetti */
        .confetti-piece {
            position: fixed;
            width: 14px;
            height: 14px;
            top: -25px;
            z-index: 100;
            animation: confettiFall 3s ease-out forwards;
        }
        
        @keyframes confettiFall {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
        
        /* Ribbon */
        .success-ribbon {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0) rotate(-12deg);
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FFD700 100%);
            padding: 40px 70px;
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 35px 70px rgba(0,0,0,0.45);
            z-index: 200;
            animation: ribbonPop 1.8s ease-out forwards;
        }
        
        .success-ribbon::before,
        .success-ribbon::after {
            content: '';
            position: absolute;
            top: 100%;
            width: 55px;
            height: 90px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
        }
        
        .success-ribbon::before {
            left: 18px;
            clip-path: polygon(0 0, 100% 0, 50% 100%);
        }
        
        .success-ribbon::after {
            right: 18px;
            clip-path: polygon(0 0, 100% 0, 50% 100%);
        }
        
        @keyframes ribbonPop {
            0% { transform: translate(-50%, -50%) scale(0) rotate(-12deg); opacity: 0; }
            45% { transform: translate(-50%, -50%) scale(1.35) rotate(5deg); opacity: 1; }
            65% { transform: translate(-50%, -50%) scale(1) rotate(0deg); }
            80% { opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(1) rotate(0deg); opacity: 0; }
        }
        
        .ribbon-title {
            font-size: 2.8rem;
            font-weight: 900;
            color: white;
            text-shadow: 3px 3px 8px rgba(0,0,0,0.35);
            margin: 0;
        }
        
        .ribbon-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.95);
            margin-top: 10px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.25);
        }
        
        /* Cloud Animation */
        @keyframes cloudDrift {
            0%, 100% { transform: translateX(0) translateY(0); }
            50% { transform: translateX(40px) translateY(-8px); }
        }
        
        /* Road Animation */
        @keyframes roadMove {
            from { transform: translateX(0); }
            to { transform: translateX(-176px); }
        }
        
        /* Truck Animation */
        @keyframes truckDrive {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(100vw + 1000px)); }
        }
        

        /* Wheel Spin */
        @keyframes wheelSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Exhaust Puff */
        .exhaust-puff {
            position: absolute;
            width: 35px;
            height: 35px;
            background: radial-gradient(circle, rgba(140,140,140,0.7) 0%, transparent 70%);
            border-radius: 50%;
            animation: exhaustFloat 1s ease-out infinite;
        }
        
        @keyframes exhaustFloat {
            0% { transform: translate(0, 0) scale(0.4); opacity: 0.7; }
            100% { transform: translate(-100px, -60px) scale(3); opacity: 0; }
        }
        
        /* Headlight Glow */
        .glow-light {
            animation: headlightGlow 0.4s ease-in-out infinite alternate;
        }
        
        @keyframes headlightGlow {
            from { fill: #fef08a; filter: drop-shadow(0 0 8px #fef08a); }
            to { fill: #fef9c3; filter: drop-shadow(0 0 15px #fef9c3); }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Phase 1: Confetti
            createConfetti();
            
            // Phase 2: Ribbon (1 time)
            setTimeout(() => { showRibbon(); }, 200);
            
            // Phase 3: Truck Animation with Traffic
            setTimeout(() => { startTruckScene(); }, 2000);
        });
        
        function createConfetti() {
            const container = document.getElementById('confetti-container');
            const colors = ['#FFD700', '#FF6347', '#00CED1', '#FF1493', '#7CFC00', '#FFA500', '#F67325', '#173152', '#3b82f6', '#8b5cf6'];
            
            for (let i = 0; i < 100; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti-piece';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '3px';
                    confetti.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';
                    container.appendChild(confetti);
                    
                    setTimeout(() => confetti.remove(), 3000);
                }, i * 15);
            }
        }
        
        function showRibbon() {
            const ribbon = document.createElement('div');
            ribbon.className = 'success-ribbon';
            ribbon.innerHTML = '<p class="ribbon-title">🎉 Order Confirmed! 🎉</p><p class="ribbon-subtitle">Thank you for shopping with us!</p>';
            document.body.appendChild(ribbon);
            
            setTimeout(() => ribbon.remove(), 1800);
        }
        
        function startTruckScene() {
            const scene = document.getElementById('truck-scene');
            scene.style.display = 'block';
            
            // Show banner after delay
            setTimeout(() => {
                const banner = document.getElementById('delivery-banner');
                banner.style.opacity = '1';
                banner.style.animation = 'bannerBounce 3.5s ease-out forwards';
            }, 2200);
            
            // Hide scene after animation
            setTimeout(() => {
                scene.style.transition = 'opacity 1s ease-out';
                scene.style.opacity = '0';
                setTimeout(() => { scene.style.display = 'none'; }, 1000);
            }, 4500);
        }
    </script>
    
    <style>
        /* Banner Bounce Animation */
        @keyframes bannerBounce {
            0% { transform: translateX(-50%) translateY(-100px) scale(0.5); opacity: 0; }
            25% { transform: translateX(-50%) translateY(0) scale(1.15); opacity: 1; }
            35% { transform: translateX(-50%) translateY(-12px) scale(1); }
            100% { transform: translateX(-50%) translateY(0) scale(1); opacity: 1; }
        }
    </style>
</x-guest-layout>
