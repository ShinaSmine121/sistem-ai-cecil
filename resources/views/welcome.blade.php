<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Cecil - Intelligence v2.0</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                  primary: "#000000",
                  "surface-container-low": "#f3f3f4",
                  "outline-variant": "#c4c7c7",
              }
            }
          }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e5e5; border-radius: 10px; }
        
        @keyframes shake {
            0%, 100% { transform: translate(0,0); }
            10%, 30%, 50%, 70%, 90% { transform: translate(-8px, 0) rotate(-1deg); }
            20%, 40%, 60%, 80% { transform: translate(8px, 0) rotate(1deg); }
        }
        .shake-screen { animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both; }

        /* Tooltip Asisten (Tanpa Runcingan) */
        #cecil-tooltip {
            filter: drop-shadow(0 20px 25px rgba(0,0,0,0.15));
            transition: opacity 0.2s ease-out, transform 0.2s ease-out;
        }

        /* Styling Rantai & Gembok Hukuman Akhir */
        .chain-line {
            position: absolute;
            background: repeating-linear-gradient(45deg, #333, #333 10px, #111 10px, #111 20px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.8);
            border: 1px solid #000;
        }
        .chain-1 { width: 150%; height: 16px; transform: rotate(12deg); left: -20%; top: 40%; }
        .chain-2 { width: 150%; height: 16px; transform: rotate(-12deg); left: -20%; top: 40%; }
        
        /* FIX BUG 2: HAHAHAHA KELUAR BATAS */
        .break-all-words { word-break: break-all; overflow-wrap: anywhere; }
    </style>
</head>
<body id="main-body" class="bg-[#f9f9f9] text-[#1a1c1c] overflow-hidden h-screen transition-all duration-300">

    <audio id="cecil-laugh-audio" src="/laugh.mp3" preload="auto"></audio>

    <div id="cecil-overlay" class="hidden fixed inset-0 z-[200] bg-black/80 backdrop-blur-md flex-col items-center justify-center p-4">
        <div class="bg-white border-4 border-red-600 rounded-3xl p-8 max-w-2xl w-full text-center shadow-[0_0_80px_rgba(220,38,38,0.4)] transform scale-90 transition-transform duration-500" id="cecil-modal">
            <span class="material-symbols-outlined text-red-600 text-[80px] mb-4 animate-pulse" style="font-variation-settings: 'FILL' 1;">warning</span>
            <h2 id="cecil-overlay-title" class="text-3xl font-extrabold mb-4 tracking-tight">SYSTEM INTERRUPT!</h2>
            <p id="cecil-dialogue-full" class="text-lg text-gray-700 mb-8 min-h-[80px] leading-relaxed font-medium break-all-words"></p>
            <button id="btn-lanjut-tutorial" class="hidden px-8 py-4 bg-black text-white rounded-xl font-bold hover:bg-gray-800 transition-colors active:scale-[0.98]">
                Yaudah buruan ajarin 🙄
            </button>
        </div>
    </div>

    <div id="cecil-tooltip" class="hidden absolute z-[150] bg-white border border-gray-200 rounded-2xl p-5 w-80 flex-col gap-4">
        <div class="flex items-start gap-3">
            <div class="bg-black text-white p-2 rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 shadow-md">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
            </div>
            <p id="cecil-tooltip-text" class="text-sm leading-relaxed text-gray-800 font-medium"></p>
        </div>
        <button id="btn-cecil-paham" class="self-end px-4 py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-800 transition-colors active:scale-[0.98] shadow-sm">
            Oke, paham
        </button>
    </div>

    <button id="btn-debug-reset" class="fixed bottom-2 right-2 z-[300] opacity-10 hover:opacity-100 transition-opacity p-2 text-gray-400 hover:text-red-500 active:scale-[0.98]">
        <span class="material-symbols-outlined">restart_alt</span>
    </button>

    <div id="page-main" class="flex h-screen w-full">
        <aside class="w-[260px] border-r border-gray-200 bg-white flex flex-col z-50">
            <div class="flex flex-col h-full p-3 gap-2">
                <div id="feature-new-chat" class="flex items-center gap-2 p-3 hover:bg-gray-100 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                    <span class="material-symbols-outlined text-gray-700">add_box</span>
                    <span class="text-sm font-semibold">New Chat</span>
                </div>
                <nav class="flex-1 overflow-y-auto custom-scrollbar mt-4">
                    <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Today</p>
                    <div id="feature-history" class="px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg cursor-pointer truncate transition-colors active:scale-[0.98]">
                        Project Cecil Branding
                    </div>
                </nav>
                <div class="border-t pt-3 mt-auto">
                    <div class="flex items-center gap-3 px-3 py-2 rounded-xl text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors active:scale-[0.98]">
                        <span class="material-symbols-outlined">account_circle</span>
                        <span id="user-profile-name" class="text-sm font-bold flex-1">User Pemula</span>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col bg-white relative">
            <header class="h-14 flex items-center justify-between px-4 sticky top-0 bg-white/90 backdrop-blur-md z-40">
                <div class="relative">
                    <div id="feature-version" class="flex items-center gap-1 cursor-pointer hover:bg-gray-100 px-3 py-2 rounded-xl transition-colors active:scale-[0.98]">
                        <span class="font-bold text-lg text-gray-800">Cecil v2.0</span>
                        <span class="material-symbols-outlined text-gray-500">expand_more</span>
                    </div>
                    <div id="dropdown-version" class="hidden absolute top-12 left-0 w-72 bg-white border border-gray-200 rounded-2xl shadow-xl p-2 flex flex-col gap-1 z-50">
                        <div id="opt-version-free" class="p-3 hover:bg-gray-50 rounded-xl cursor-pointer flex items-center justify-between transition-colors active:scale-[0.98]">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">auto_awesome</span> Cecil Free
                                </span>
                                <span class="text-xs text-gray-500 mt-0.5">Great for everyday tasks</span>
                            </div>
                            <span class="material-symbols-outlined text-sm font-bold">check</span>
                        </div>
                        <div id="opt-version-pro" class="p-3 hover:bg-gray-50 rounded-xl cursor-pointer flex items-center justify-between transition-colors active:scale-[0.98]">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">diamond</span> Cecil Plus
                                </span>
                                <span class="text-xs text-gray-500 mt-0.5">Our smartest model & more</span>
                            </div>
                            <button class="px-3 py-1 border border-gray-300 hover:bg-gray-100 rounded-full text-xs font-bold transition-colors">Upgrade</button>
                        </div>
                    </div>
                </div>
            </header>

            <div id="chat-output-container" class="w-full max-w-3xl mx-auto px-4 pt-8 pb-4 flex flex-col gap-6 overflow-y-auto custom-scrollbar flex-1">
                <div id="initial-hero-view" class="flex-1 flex flex-col items-center justify-center pb-20">
                    <h1 class="text-3xl font-bold text-center mb-10 text-gray-800">Ready when you are.</h1>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
                        <div id="bento-trip" class="p-5 border border-gray-200 rounded-2xl hover:bg-gray-50 cursor-pointer transition-all hover:shadow-md active:scale-[0.98]">
                            <p class="text-sm font-bold text-gray-800 mb-1">Plan a trip</p>
                            <p class="text-sm text-gray-500">to see the northern lights in Norway</p>
                        </div>
                        <div id="bento-code" class="p-5 border border-gray-200 rounded-2xl hover:bg-gray-50 cursor-pointer transition-all hover:shadow-md active:scale-[0.98]">
                            <p class="text-sm font-bold text-gray-800 mb-1">Help me code</p>
                            <p class="text-sm text-gray-500">a simple react component</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pb-6 pt-2 px-4 bg-gradient-to-t from-white via-white to-transparent">
                <div class="max-w-3xl mx-auto w-full relative">
                    <div id="input-container-wrapper" class="relative bg-[#f3f3f4] border border-gray-300 rounded-3xl p-2 px-4 shadow-sm focus-within:ring-2 focus-within:ring-black focus-within:border-black transition-all">
                        <textarea id="prompt-input" class="w-full bg-transparent border-none focus:ring-0 resize-none py-3 text-base h-14 custom-scrollbar relative z-10" placeholder="Ask anything"></textarea>
                        
                        <div class="flex items-center justify-between py-1 relative z-10">
                            <div class="relative">
                                <button id="feature-plus" class="p-2 hover:bg-gray-300 rounded-full transition-colors active:scale-[0.95]">
                                    <span class="material-symbols-outlined text-xl text-gray-600">add</span>
                                </button>
                                <div id="dropup-plus" class="hidden absolute bottom-14 left-0 w-56 bg-white border border-gray-200 rounded-2xl shadow-[0_-10px_40px_rgba(0,0,0,0.1)] p-2 flex flex-col gap-1 z-[60]">
                                    <div id="opt-plus-files" class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-gray-600">attach_file</span>
                                        <span class="text-sm font-semibold">Add photos & files</span>
                                    </div>
                                    <div id="opt-plus-image" class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-gray-600">image</span>
                                        <span class="text-sm font-semibold">Create image</span>
                                    </div>
                                    <div id="opt-plus-thinking" class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-gray-600">lightbulb</span>
                                        <span class="text-sm font-semibold">Thinking</span>
                                    </div>
                                    <div id="opt-plus-deep" class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-gray-600">manage_search</span>
                                        <span class="text-sm font-semibold">Deep research</span>
                                    </div>
                                    <div id="opt-plus-search" class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-gray-600">language</span>
                                        <span class="text-sm font-semibold">Web search</span>
                                    </div>
                                </div>
                            </div>
                            <button id="send-button" class="flex items-center justify-center h-9 w-9 rounded-full bg-black text-white hover:bg-gray-800 transition-all active:scale-[0.90] shadow-md">
                                <span class="material-symbols-outlined text-xl">arrow_upward</span>
                            </button>
                        </div>

                        <div id="lock-overlay" class="hidden absolute inset-0 bg-red-900/20 backdrop-blur-[2px] z-20 flex items-center justify-center rounded-3xl overflow-hidden">
                            <div class="chain-line chain-1"></div>
                            <div class="chain-line chain-2"></div>
                            <div class="bg-black border-2 border-red-500 rounded-full w-14 h-14 flex items-center justify-center z-30 shadow-[0_0_20px_red]">
                                <span class="material-symbols-outlined text-red-500 text-2xl" style="font-variation-settings: 'FILL' 1;">lock</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button id="btn-dah-paham" class="hidden fixed bottom-[120px] right-8 z-[60] px-6 py-3 bg-red-600 text-white rounded-full shadow-lg font-bold text-sm transition-all opacity-50 border-2 border-white cursor-not-allowed hover:shadow-xl">
                Dah Paham Semua (0/3)
            </button>
        </main>
    </div>

    <div id="page-quiz" class="hidden fixed inset-0 z-[100] bg-gray-50 flex-col items-center justify-center p-4 overflow-y-auto transition-opacity duration-300">
        <div class="max-w-2xl w-full">
            <div id="quiz-progress-container" class="w-full bg-gray-200 rounded-full h-2 mb-6 overflow-hidden">
                <div id="quiz-progress-bar" class="bg-black h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>

            <div class="bg-white border border-gray-200 rounded-[2rem] p-8 md:p-10 shadow-[0_20px_60px_rgba(0,0,0,0.05)]">
                <div id="quiz-header" class="text-center mb-8">
                    <span class="material-symbols-outlined text-5xl mb-3 text-black">school</span>
                    <h2 class="text-3xl font-extrabold tracking-tight">Ujian Kecerdasan</h2>
                    <p class="text-gray-500 mt-2 font-medium">Buktikan lu merhatiin bacotan Cecil!</p>
                </div>

                <div id="question-container" class="mb-2">
                    <h3 id="question-text" class="text-xl font-bold mb-6 text-gray-800 leading-snug"></h3>
                    <div id="options-container" class="grid grid-cols-1 gap-3"></div>
                </div>

                <div id="feedback-container" class="hidden mt-6 p-5 rounded-2xl text-center font-bold text-lg shadow-inner"></div>
                
                <button id="btn-next-question" class="hidden w-full mt-6 py-4 bg-black text-white rounded-2xl font-bold text-lg hover:bg-gray-800 transition-colors shadow-lg active:scale-[0.98]">
                    Lanjut Soal Berikutnya
                </button>
            </div>
        </div>
    </div>

    <div id="page-exam-overlay" class="hidden fixed inset-0 z-[150] bg-black/90 backdrop-blur-sm flex-col items-center justify-center p-4 transition-opacity duration-500">
        <div class="bg-white rounded-[2rem] p-10 max-w-md w-full text-center shadow-2xl transform scale-100">
            <span class="material-symbols-outlined text-6xl mb-4 text-black" style="font-variation-settings: 'FILL' 1;">verified</span>
            <h2 class="text-2xl font-extrabold mb-4">Misi Selesai!</h2>
            <p id="cecil-final-dialogue" class="text-gray-700 mb-8 text-base font-medium leading-relaxed"></p>
            <div id="name-input-container" class="hidden flex-col gap-4">
                <input type="text" id="user-name-input" class="w-full p-4 bg-gray-50 border border-gray-300 rounded-2xl outline-none focus:ring-2 focus:ring-black font-medium text-center" placeholder="Ketik nama lu di sini...">
                <button id="btn-submit-name" class="w-full py-4 bg-black text-white rounded-2xl font-bold hover:bg-gray-800 transition-colors active:scale-[0.98] shadow-lg">Selesaikan</button>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements - Global
        const mainBody = document.getElementById('main-body');
        const promptInput = document.getElementById('prompt-input');
        const sendButton = document.getElementById('send-button');
        const audioLaugh = document.getElementById('cecil-laugh-audio');
        
        // Overlay Full Screen
        const cecilOverlay = document.getElementById('cecil-overlay');
        const cecilModal = document.getElementById('cecil-modal');
        const cecilOverlayTitle = document.getElementById('cecil-overlay-title');
        const cecilDialogueFull = document.getElementById('cecil-dialogue-full');
        
        // Tooltip Asisten
        const cecilTooltip = document.getElementById('cecil-tooltip');
        const cecilTooltipText = document.getElementById('cecil-tooltip-text');
        const btnCecilPaham = document.getElementById('btn-cecil-paham');
        
        // Tombol Dah Paham
        const btnDahPaham = document.getElementById('btn-dah-paham');
        
        // Fitur UI Elements
        const fNewChat = document.getElementById('feature-new-chat');
        const fHistory = document.getElementById('feature-history');
        const fVersion = document.getElementById('feature-version');
        const dVersion = document.getElementById('dropdown-version');
        const optVerFree = document.getElementById('opt-version-free');
        const optVerPro = document.getElementById('opt-version-pro');
        const fPlus = document.getElementById('feature-plus');
        const dPlus = document.getElementById('dropup-plus');
        
        const optPlusFiles = document.getElementById('opt-plus-files');
        const optPlusImage = document.getElementById('opt-plus-image');
        const optPlusThinking = document.getElementById('opt-plus-thinking');
        const optPlusDeep = document.getElementById('opt-plus-deep');
        const optPlusSearch = document.getElementById('opt-plus-search');
        
        const bentoTrip = document.getElementById('bento-trip');
        const bentoCode = document.getElementById('bento-code');
        const chatContainer = document.getElementById('chat-output-container');
        const initialHero = document.getElementById('initial-hero-view');
        const lockOverlay = document.getElementById('lock-overlay');

        // States
        let tutorialMode = false;
        let finalExamMode = false;
        let gameFinished = false;
        let isUiLocked = false; 
        let autoTutorialStep = 0; 
        let exploredFeatures = new Set();
        
        // Mekanik Hukuman
        let activeTooltipFeature = null; 
        let patienceStrikes = 0; 
        let tooltipShowTime = 0;
        let spamStrikes = 0; 
        let isTyping = false;
        let typeInterval = null;
        let postGamePromptCount = 0;

        const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

        async function typeMessage(element, text, speed = 30) {
            return new Promise((resolve) => {
                isTyping = true;
                element.innerHTML = '';
                let i = 0;
                clearInterval(typeInterval);
                typeInterval = setInterval(() => {
                    element.innerHTML += text.charAt(i);
                    i++;
                    if (i >= text.length) {
                        clearInterval(typeInterval);
                        isTyping = false;
                        resolve();
                    }
                }, speed);
            });
        }

        function appendChatBubble(role, text) {
            initialHero.style.display = 'none'; 
            const div = document.createElement('div');
            div.className = "flex w-full " + (role === 'user' ? "justify-end" : "justify-start");
            
            if (role === 'user') {
                div.innerHTML = `<div class="max-w-[80%] p-4 rounded-3xl bg-[#f3f3f4] text-black font-medium">${text}</div>`;
            } else {
                div.innerHTML = `
                <div class="max-w-[90%] flex gap-4">
                    <div class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center flex-shrink-0 bg-white">
                        <span class="material-symbols-outlined text-black text-sm">smart_toy</span>
                    </div>
                    <div class="pt-1 text-gray-800 leading-relaxed">${text}</div>
                </div>`;
            }
            chatContainer.appendChild(div);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        async function showFullScreenAngry(title, message, btnText, callbackAction) {
            cecilTooltip.classList.replace('flex', 'hidden');
            cecilOverlay.classList.remove('hidden');
            cecilOverlay.classList.add('flex');
            
            mainBody.classList.add('shake-screen');
            setTimeout(() => mainBody.classList.remove('shake-screen'), 500);

            cecilOverlayTitle.innerText = title;
            
            let currentBtn = document.getElementById('btn-lanjut-tutorial');
            currentBtn.classList.add('hidden');
            
            await typeMessage(cecilDialogueFull, message, 20);
            
            let freshBtn = currentBtn.cloneNode(true);
            currentBtn.parentNode.replaceChild(freshBtn, currentBtn);
            
            freshBtn.innerText = btnText;
            freshBtn.classList.remove('hidden');
            
            freshBtn.addEventListener('click', () => {
                cecilOverlay.classList.replace('flex', 'hidden');
                if (callbackAction) callbackAction();
            });
        }

        function resetTutorial() {
            exploredFeatures.clear();
            btnDahPaham.innerText = "Dah Paham Semua (0/3)";
            btnDahPaham.classList.remove('bg-green-600', 'hover:bg-green-700');
            btnDahPaham.classList.add('bg-red-600', 'opacity-50');
            
            isUiLocked = true;
            autoTutorialStep = 0; 
            btnCecilPaham.classList.remove('hidden');
            
            // Panggil ke tengah layar
            showFloatingYapping("Maap maap, bikin emosi aja, yaudah deh kita mulai dari awal lagi yaa, simak baik baik!!", 'center', "auto-0");
        }

        function triggerMainInput(e) {
            if (e) e.preventDefault();
            const textValue = promptInput.value.trim();
            if (textValue === '') return;

            if (gameFinished) {
                promptInput.value = "";
                appendChatBubble('user', textValue);
                
                postGamePromptCount++;
                if (postGamePromptCount === 1) {
                    setTimeout(() => appendChatBubble('cecil', "Ini bukan AI asli ya kocak. Kalo mau nge-prompt beneran, ke Gemini atau ChatGPT aja sana."), 500);
                } else if (postGamePromptCount === 2) {
                    setTimeout(() => appendChatBubble('cecil', "Kan udah gue bilang ini bukan AI asli dongo! Bisa baca ga sih lu?!"), 500);
                } else {
                    setTimeout(() => {
                        appendChatBubble('cecil', "Hadehh batu bat batu ya tolol! Nge-spam mulu. Dah, gue kunci aja fitur chatnya biar mampus lu!");
                        promptInput.disabled = true;
                        promptInput.placeholder = "ACCESS DENIED.";
                        lockOverlay.classList.remove('hidden');
                    }, 500);
                }
                return;
            }

            if (finalExamMode) {
                appendChatBubble('user', textValue);
                promptInput.value = "";
                validasiPromptUjian(textValue);
                return;
            }

            if (tutorialMode) {
                if(isUiLocked) return;
                showFloatingYapping("Ini tombol buat ngirim pesan kocak. Tapi kan lu lagi gue ajarin UI, mau ngirim ke mana lu? Dengerin gue dulu!", sendButton, 'send');
                return;
            }

            // Intro Scene Trigger
            promptInput.disabled = true;
            mainBody.classList.add('shake-screen');

            let currentText = promptInput.value;
            let deleteInterval = setInterval(() => {
                currentText = currentText.slice(0, -1);
                promptInput.value = currentText;

                if (currentText === '') {
                    clearInterval(deleteInterval);
                    setTimeout(() => mainBody.classList.remove('shake-screen'), 500);
                    showIntroCecil();
                }
            }, 40);
        }

        sendButton.addEventListener('click', triggerMainInput);
        promptInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) triggerMainInput(e);
        });

        async function showIntroCecil() {
            cecilOverlay.classList.remove('hidden');
            cecilOverlay.classList.add('flex');
            cecilOverlayTitle.innerText = "SYSTEM INTERRUPT!";
            
            const msg1 = "Eeeh eeeh eehh! 🛑 Wait a minute, ngapain lu pencet-pencet?!";
            const msg2 = "Jangan bilang lu barusan nyoba ngetik prompt? 🤨";
            const msg3 = "BWAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHAHA🤣";
            const msg4 = "*Ehem*. Sorry. Lu sok-sokan nge-prompt padahal basic UI-nya aja lu pasti belum paham. Sini gue ajarin dulu biar ga malu-maluin.";

            await sleep(500);
            await typeMessage(cecilDialogueFull, msg1, 30);
            await sleep(1500);
            await typeMessage(cecilDialogueFull, msg2, 30);
            
            audioLaugh.currentTime = 0;
            audioLaugh.play().catch(() => {});
            await sleep(1000); 
            
            await typeMessage(cecilDialogueFull, msg3, 45);
            await sleep(1500);
            await typeMessage(cecilDialogueFull, msg4, 30);

            let currentBtn = document.getElementById('btn-lanjut-tutorial');
            let freshBtn = currentBtn.cloneNode(true);
            currentBtn.parentNode.replaceChild(freshBtn, currentBtn);
            
            freshBtn.innerText = "Yaudah buruan ajarin 🙄";
            freshBtn.classList.remove('hidden');
            
            freshBtn.addEventListener('click', () => {
                cecilOverlay.classList.replace('flex', 'hidden');
                tutorialMode = true;
                btnDahPaham.classList.remove('hidden');
                promptInput.placeholder = "Dengerin penjelasan gue dulu...";
                
                isUiLocked = true;
                autoTutorialStep = 1;
                // REVISI: Taruh tooltip auto-1 di center layar
                showFloatingYapping("Pelajaran Pertama: AI itu pinter, tapi BUKAN DUKUN yang bisa baca pikiran lu. Lu harus ngasih konteks dan informasi yang jelas kalo nanya.", 'center', "auto-1");
            });
        }

        // ================= TOOLTIP =================
        function showFloatingYapping(pesan, targetElement, featureName = "general") {
            if (isUiLocked && !featureName.startsWith('auto-') && featureName !== 'transisi-kuis') return; 

            btnCecilPaham.classList.remove('hidden'); 

            if (!isUiLocked && activeTooltipFeature && activeTooltipFeature !== featureName) {
                patienceStrikes++;
                if (patienceStrikes >= 2) {
                    patienceStrikes = 0;
                    showFullScreenAngry("WOIIII!!! 🤬", "SATU-SATU KOCAK!! Lu pikir gua apaan hah pindah-pindah terus?! Baca dulu penjelasan gua sampe kelar baru klik yang lain!", "Iya iya maap", () => {
                        resetTutorial();
                    });
                    return;
                }
            } else {
                patienceStrikes = 0; 
            }

            activeTooltipFeature = featureName;
            
            // REVISI: Kalau targetElement 'center', taruh di tengah layar
            if (targetElement === 'center') {
                cecilTooltip.style.position = 'fixed';
                cecilTooltip.style.top = '50%';
                cecilTooltip.style.left = '50%';
                cecilTooltip.style.transform = 'translate(-50%, -50%)';
            } else {
                // Reset transform biar ga nyangkut efek center-nya
                cecilTooltip.style.transform = 'none';
                
                const rect = targetElement.getBoundingClientRect();
                cecilTooltip.style.position = 'fixed';
                let topPos = rect.top - 120;
                let leftPos = rect.left;
                
                if (topPos < 10) topPos = rect.bottom + 10; 
                if (leftPos > window.innerWidth - 300) leftPos = window.innerWidth - 330; 
                
                cecilTooltip.style.top = topPos + 'px';
                cecilTooltip.style.left = leftPos + 'px';
            }
            
            cecilTooltip.classList.remove('hidden');
            cecilTooltip.classList.add('flex');
            
            tooltipShowTime = Date.now();
            typeMessage(cecilTooltipText, pesan, 30);
        }

        btnCecilPaham.addEventListener('click', () => {
            if (autoTutorialStep === 0 && isUiLocked) {
                autoTutorialStep = 1;
                showFloatingYapping("Pelajaran Pertama: AI itu pinter, tapi BUKAN DUKUN yang bisa baca pikiran lu. Lu harus ngasih konteks dan informasi yang jelas kalo nanya.", 'center', "auto-1");
                return;
            } else if (autoTutorialStep === 1) {
                autoTutorialStep = 2;
                showFloatingYapping("Pelajaran Kedua: Kasih ROLE! Kalo lu nyuruh gue bikin kode, ketik 'Bertindaklah sebagai Senior Programmer'. Kalo nggak, gaya bahasa gue bakal acak-acakan.", 'center', "auto-2");
                return;
            } else if (autoTutorialStep === 2) {
                autoTutorialStep = 3;
                showFloatingYapping("Pelajaran Ketiga: Jangan males ngetik! Nah, sekarang coba lu klik fitur-fitur UI yang ada di layar ini biar lu paham fungsinya.", 'center', "auto-3");
                return;
            } else if (autoTutorialStep === 3) {
                autoTutorialStep = -1; 
                isUiLocked = false; 
                promptInput.placeholder = "Pencet tombol-tombol UI tuh!";
                cecilTooltip.classList.replace('flex', 'hidden');
                activeTooltipFeature = null;
                return;
            }

            const timeDiff = Date.now() - tooltipShowTime;
            if (timeDiff < 800 && isTyping) {
                spamStrikes++;
                if (spamStrikes >= 2) {
                    spamStrikes = 0;
                    showFullScreenAngry("KETAHUAN LU YA! 🤬", "SOK-SOKAN SPAM TOMBOL PAHAM PADAHAL GAK LU BACA KAN?! Gausah sok asik lu! Sini langsung masuk Kuis Dadakan, SALAH SEKALI LANGSUNG GAGAL!", "Masuki Kuis Dadakan 💀", () => {
                        masukFaseKuis(true); 
                    });
                    return;
                }
            } else {
                spamStrikes = 0; 
            }

            activeTooltipFeature = null;
            patienceStrikes = 0;
            clearInterval(typeInterval);
            cecilTooltip.classList.replace('flex', 'hidden');
        });

        function updateProgress(featureName) {
            exploredFeatures.add(featureName);
            const count = exploredFeatures.size;
            btnDahPaham.innerText = `Dah Paham Semua (${count}/3)`;
            if (count >= 3) {
                btnDahPaham.classList.remove('bg-red-600', 'opacity-50', 'cursor-not-allowed');
                btnDahPaham.classList.add('bg-green-600', 'hover:bg-green-700');
            }
        }

        // FIX BUG 1: Block feature clicks before tutorialMode begins
        function checkDummyFeature(targetEl) {
            if (!tutorialMode && !finalExamMode && !gameFinished) return true; // Belum jalan gamenya

            if (gameFinished) {
                showFloatingYapping("Dah selesai, ini cuma hiasan buat fase penjelasan tadi. Fiturnya udah gue matiin.", targetEl, 'dummy');
                btnCecilPaham.classList.add('hidden'); 
                return true;
            }
            if (finalExamMode) {
                showFloatingYapping("Fitur ini cuma hiasan, fokus ujian lu kocak! Ketik di bawah sana!", targetEl, 'dummy');
                btnCecilPaham.classList.add('hidden'); 
                return true;
            }
            if (isUiLocked && !activeTooltipFeature?.startsWith('auto-') && activeTooltipFeature !== 'transisi-kuis' && activeTooltipFeature !== 'auto-0') {
                return true;
            }
            return false;
        }

        bentoTrip.addEventListener('click', () => {
            if (checkDummyFeature(bentoTrip)) return;
            showFloatingYapping("Ini menu pemicu prompt cepat. Lu klik ini, otomatis keisi prompt soal jalan-jalan ke Norway. Gak kreatif banget lu ngandelin template.", bentoTrip, 'trip');
            updateProgress('trip');
        });
        bentoCode.addEventListener('click', () => {
            if (checkDummyFeature(bentoCode)) return;
            showFloatingYapping("Template coding. Buat lu yang pusing disuruh bikin React Component tapi otak stuck, tinggal pencet ini aja. Ngaku lu copas kan?", bentoCode, 'code');
            updateProgress('code');
        });

        fVersion.addEventListener('click', (e) => {
            if (checkDummyFeature(fVersion)) return;
            dVersion.classList.toggle('hidden');
            dPlus.classList.add('hidden');
        });
        optVerFree.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optVerFree)) return;
            showFloatingYapping("Nah ini versi Free. Hari gini lu masih pake gratisan? Emang dasar kaum mendang-mending. Pantes tugas lu ampas.", fVersion, 'ver-free');
            updateProgress('version');
            dVersion.classList.add('hidden');
        });
        optVerPro.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optVerPro)) return;
            showFloatingYapping("Ini versi Plus. Pinter, cepet, dewa. Tapi lu liat tuh ada tombol Upgrade? Mampu lu bayar? Kaga kan? Yaudah diem.", fVersion, 'ver-pro');
            updateProgress('version');
            dVersion.classList.add('hidden');
        });

        fPlus.addEventListener('click', (e) => {
            if (checkDummyFeature(fPlus)) return;
            dPlus.classList.toggle('hidden');
            dVersion.classList.add('hidden');
        });
        optPlusFiles.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optPlusFiles)) return;
            showFloatingYapping("Tombol upload dokumen. JANGAN UPLOAD FOTO SELFIE LU. Sistem gue bisa error baca muka lu yang abstrak itu.", fPlus, 'files');
            updateProgress('plus'); dPlus.classList.add('hidden');
        });
        optPlusImage.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optPlusImage)) return;
            showFloatingYapping("Buat generate gambar. Jangan nyuruh gue gambar aneh aneh yaa setan, gue bukan AI mesum!", fPlus, 'image');
            updateProgress('plus'); dPlus.classList.add('hidden');
        });
        optPlusThinking.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optPlusThinking)) return;
            showFloatingYapping("Mode Thinking. AI bakal mikir panjang dan logis sebelum jawab. Gak kayak lu yang ngomong dulu baru mikir.", fPlus, 'thinking');
            updateProgress('plus'); dPlus.classList.add('hidden');
        });
        optPlusDeep.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optPlusDeep)) return;
            showFloatingYapping("Deep Research. AI bakal nyelam ke internet nyari sumber jurnal valid. Cocok buat ngerjain skripsi lu yang mandek itu.", fPlus, 'deep');
            updateProgress('plus'); dPlus.classList.add('hidden');
        });
        optPlusSearch.addEventListener('click', (e) => {
            e.stopPropagation(); if (checkDummyFeature(optPlusSearch)) return;
            showFloatingYapping("Web Search biasa. Sama aja kayak lu browsing Google tapi gue yang nyariin. Dasar pemalas.", fPlus, 'search');
            updateProgress('plus'); dPlus.classList.add('hidden');
        });

        fNewChat.addEventListener('click', () => {
            if (checkDummyFeature(fNewChat)) return;
            showFloatingYapping("Tombol 'New Chat'. Kalo nanya lu udah malu-maluin banget, pencet ini biar dosa lu dihapus dari layar.", fNewChat, 'newchat');
            updateProgress('sidebar');
        });
        fHistory.addEventListener('click', () => {
            if (checkDummyFeature(fHistory)) return;
            showFloatingYapping("Menu History. Jejak digital kebodohan lu dan seluruh sisa sisa promting dongo lu tersimpan rapi di sini", fHistory, 'history');
            updateProgress('sidebar');
        });

        document.addEventListener('click', (e) => {
            if (!fVersion.contains(e.target) && !dVersion.contains(e.target)) dVersion.classList.add('hidden');
            if (!fPlus.contains(e.target) && !dPlus.contains(e.target)) dPlus.classList.add('hidden');
            
            if (gameFinished) {
                if (!cecilTooltip.contains(e.target) && !e.target.closest('.cursor-pointer') && !e.target.closest('button')) {
                    cecilTooltip.classList.replace('flex', 'hidden');
                }
            }
        });

        // ================= TRANSISI KUIS =================
        btnDahPaham.addEventListener('click', async () => {
            if (exploredFeatures.size < 3) {
                showFullScreenAngry("BELUM KELAR KOCAK! 🤬", "Paham paham apanya?! Belum 3 fitur udah lu pencet aja! Miris. PENCET MINIMAL 3 FITUR SANA!", "Iya iya maap", () => {
                    resetTutorial();
                });
            } else {
                cecilTooltip.classList.replace('flex', 'hidden');
                btnDahPaham.classList.add('hidden');
                
                showFloatingYapping("Serius lu udah paham?, coba buktiin jawab quiz ini", 'center', "transisi-kuis");
                btnCecilPaham.classList.add('hidden'); 
                
                setTimeout(() => {
                    const transitionDiv = document.createElement('div');
                    transitionDiv.className = "fixed inset-0 z-[250] bg-black transition-all duration-700 ease-in-out flex items-center justify-center opacity-0 pointer-events-none";
                    transitionDiv.innerHTML = `<h1 class="text-white text-4xl font-bold animate-pulse tracking-widest">MEMASUKI UJIAN...</h1>`;
                    document.body.appendChild(transitionDiv);
                    
                    setTimeout(() => {
                        transitionDiv.style.opacity = '1';
                        transitionDiv.style.pointerEvents = 'auto';
                    }, 10);

                    setTimeout(() => {
                        masukFaseKuis(false);
                        transitionDiv.style.opacity = '0';
                        setTimeout(() => transitionDiv.remove(), 700);
                        
                        btnCecilPaham.classList.remove('hidden'); 
                        // FIX BUG 2: Hapus Tooltip Cecil yang nangkring di Kuis
                        cecilTooltip.classList.replace('flex', 'hidden'); 
                    }, 2000);
                }, 4000); 
            }
        });

        // ================= FASE KUIS & SUDDEN DEATH =================
        const pageQuiz = document.getElementById('page-quiz');
        const qText = document.getElementById('question-text');
        const optContainer = document.getElementById('options-container');
        const feedbackContainer = document.getElementById('feedback-container');
        const btnNextQ = document.getElementById('btn-next-question');
        const progressBar = document.getElementById('quiz-progress-bar');
        let isSuddenDeath = false;

        const quizQuestions = [
        {
            q: "Apa yang dimaksud Cecil dengan 'AI bukan dukun'?",
            options: [
                "A. AI tidak bisa membaca pikiran, butuh instruksi jelas.",
                "B. AI bisa meramal masa depan.",
                "C. AI hanya bisa bekerja dengan mantra."
            ],
            correctIndex: 0,
            explanation: "A. Karena AI butuh konteks jelas, bukan nebak-nebak."
        },
        {
            q: "Apa fungsi tombol 'New Chat' menurut penjelasan Cecil:",
            options: [
                "A. Memulai obrolan dengan teman baru.",
                "B. Menghapus riwayat obrolan dan memulai percakapan bersih.",
                "C. Mengganti tema warna aplikasi."
            ],
            correctIndex: 1,
            explanation: "B. Buat reset obrolan biar gak malu sama chat lama lu."
        },
        {
            q: "Apa yang harus lo lakukan biar AI paham konteks dan gaya bahasa yang lo mau?",
            options: [
                "A. Cukup ketik singkat.",
                "B. Beri role/peran seperti 'Bertindak sebagai...'.",
                "C. Pakai emoticon banyak."
            ],
            correctIndex: 1,
            explanation: "B. Kasih role biar AI ngerti mau jawab dengan gaya apa."
        },
        {
            q: "Apa perbedaan utama Cecil Free dan Cecil Plus?",
            options: [
                "A. Free untuk pemula, Plus tidak bisa dipakai.",
                "B. Free lebih lambat dan terbatas, Plus lebih pintar dan cepat.",
                "C. Tidak ada perbedaan signifikan."
            ],
            correctIndex: 1,
            explanation: "B. Plus performanya lebih tinggi, bukan versi nanggung."
        },
        {
            q: "Apa fungsi tombol 'Thinking' pada menu Plus?",
            options: [
                "A. Mengganti bahasa AI.",
                "B. Membuat AI berpikir lebih dalam sebelum menjawab.",
                "C. Mempercepat loading halaman."
            ],
            correctIndex: 1,
            explanation: "B. Mode Thinking bikin AI mikir dulu, bukan asal jawab."
        },
        {
            q: "Mengapa disarankan memberikan konteks yang jelas saat bertanya?",
            options: [
                "A. Biar AI bisa jawab tepat sasaran.",
                "B. Karena AI suka tebak-tebakan.",
                "C. Supaya prompt terlihat panjang."
            ],
            correctIndex: 0,
            explanation: "A. Tanpa konteks, jawabannya bisa ngawur. Ini bukan sulap."
        },
        {
            q: "Apa fungsi fitur Deep Research pada menu Plus?",
            options: [
                "A. Mencari meme di internet.",
                "B. Menyelami sumber-sumber valid untuk riset mendalam.",
                "C. Menampilkan video YouTube."
            ],
            correctIndex: 1,
            explanation: "B. Buat riset serius, bukan buat cari hiburan doang."
        }
    ];

        let currentQIndex = 0; let quizScore = 0;

        function masukFaseKuis(suddenDeathFlag) {
            isSuddenDeath = suddenDeathFlag;
            document.getElementById('page-main').classList.replace('flex', 'hidden');
            pageQuiz.classList.replace('hidden', 'flex');
            
            setTimeout(() => pageQuiz.classList.add('opacity-100'), 50);
            
            currentQIndex = 0; quizScore = 0;
            
            if (isSuddenDeath) {
                document.getElementById('quiz-header').innerHTML = `<span class="material-symbols-outlined text-red-600 text-[60px] mb-3 animate-bounce">warning</span><h2 class="text-3xl font-extrabold text-red-600">SUDDEN DEATH!</h2><p class="text-red-500 font-bold mt-2 text-lg">SALAH 1 KALI LANGSUNG GAGAL!</p>`;
            } else {
                document.getElementById('quiz-header').innerHTML = `<span class="material-symbols-outlined text-[60px] mb-3 text-black">school</span><h2 class="text-3xl font-extrabold tracking-tight">Ujian Kecerdasan</h2><p class="text-gray-500 mt-2 font-medium text-lg">Syarat lulus: Salah maksimal 1.</p>`;
            }
            loadQuestion();
        }

        function loadQuestion() {
            const currentQ = quizQuestions[currentQIndex];
            qText.innerText = `Soal ${currentQIndex + 1} dari 7:\n${currentQ.q}`;
            
            const prog = ((currentQIndex) / quizQuestions.length) * 100;
            progressBar.style.width = prog + '%';
            
            optContainer.innerHTML = '';
            feedbackContainer.classList.add('hidden');
            btnNextQ.classList.add('hidden');
            
            if (currentQIndex === quizQuestions.length - 1) {
                btnNextQ.innerText = "Selesaikan Ujian";
            } else {
                btnNextQ.innerText = "Lanjut Soal Berikutnya";
            }

            currentQ.options.forEach((opt, index) => {
                const btn = document.createElement('button');
                btn.className = "w-full text-left p-5 border-2 border-gray-200 rounded-2xl hover:border-black hover:bg-gray-50 font-bold text-gray-700 transition-all active:scale-[0.98] shadow-sm";
                btn.innerText = opt;
                btn.onclick = () => checkAnswer(index, btn);
                optContainer.appendChild(btn);
            });
        }

        function checkAnswer(selectedIndex, selectedBtn) {
            optContainer.querySelectorAll('button').forEach(b => {
                b.disabled = true;
                b.classList.add('opacity-60');
            });
            selectedBtn.classList.remove('opacity-60');
            
            const currentQ = quizQuestions[currentQIndex];
            feedbackContainer.classList.remove('hidden');

            if (selectedIndex === currentQ.correctIndex) {
                quizScore++;
                selectedBtn.classList.replace('border-gray-200', 'border-green-500');
                selectedBtn.classList.replace('hover:border-black', 'border-green-500');
                selectedBtn.classList.add('bg-green-50', 'text-green-800');
                feedbackContainer.className = "mt-6 p-5 rounded-2xl text-center font-extrabold text-lg bg-green-100 text-green-800 border-2 border-green-200";
                feedbackContainer.innerText = "TEPAT SEKALI!";
            } else {
                selectedBtn.classList.replace('border-gray-200', 'border-red-500');
                selectedBtn.classList.replace('hover:border-black', 'border-red-500');
                selectedBtn.classList.add('bg-red-50', 'text-red-800');
                feedbackContainer.className = "mt-6 p-5 rounded-2xl text-center font-extrabold text-lg bg-red-100 text-red-800 border-2 border-red-200";
                feedbackContainer.innerText = `SALAH KOCAK! Jawaban: ${currentQ.explanation}`;
                
                if (isSuddenDeath) {
                    btnNextQ.classList.add('hidden');
                    setTimeout(() => evaluasiHasilKuis(true), 2000);
                    return;
                }
            }
            btnNextQ.classList.remove('hidden');
        }

        btnNextQ.addEventListener('click', () => {
            currentQIndex++;
            if (currentQIndex < quizQuestions.length) loadQuestion();
            else evaluasiHasilKuis(false);
        });

        function evaluasiHasilKuis(instantFail) {
            if (!instantFail && quizScore >= 6) {
                masukFaseFinal();
            } else {
                pageQuiz.classList.replace('flex', 'hidden');
                document.getElementById('page-main').classList.replace('hidden', 'flex');
                
                const alasan = instantFail 
                    ? "KANNN GITU AJA SALAH!!! 🤬 Sok sok-an spam paham paham apanya! BELAJAR ULANG SIMAK BAIK-BAIK!" 
                    : `LAH?! Skor lu cuma ${quizScore} dari 7?! 🤬 Katanya "udah paham", pas dites ampas! Belajar ulang sana!`;
                
                showFullScreenAngry("Ulang Dari Awal!", alasan, "Iya iya maap", () => {
                    resetTutorial();
                });
            }
        }

        // ================= FINAL EXAM =================
        function masukFaseFinal() {
            pageQuiz.classList.replace('flex', 'hidden');
            document.getElementById('page-main').classList.replace('hidden', 'flex');
            
            tutorialMode = false;
            finalExamMode = true; 
            btnDahPaham.classList.add('hidden'); 
            
            promptInput.disabled = false;
            promptInput.value = "";
            promptInput.placeholder = "Ketik prompt lu di sini... (Lalu klik tombol kirim)";

            showFloatingYapping(`Cie lulus. Oke ujian akhir!\n\nBuatin gue prompt minta "Jadwal liburan ke Jepang". Inget, harus detail (panjang), masukin konteks jadwalnya, dan pake ROLE (kata 'sebagai/bertindak'). Kalo ampas, gue caci maki lu. Kerjain!`, 'center', "exam");
        }

        function validasiPromptUjian(text) {
            const lowText = text.toLowerCase();
            const hasRole = lowText.includes('sebagai') || lowText.includes('bertindak') || lowText.includes('peran') || lowText.includes('jadilah');
            const hasKonteks = lowText.includes('jepang') || lowText.includes('jadwal') || lowText.includes('itinerary');
            const isLongEnough = text.length >= 40;

            if (!isLongEnough) {
                setTimeout(() => appendChatBubble('cecil', "Pendek amat kek umur nyamuk! Elaborasi dong, AI butuh detail! Coba ketik lagi yang bener!"), 500);
                return;
            }
            if (!hasRole) {
                setTimeout(() => appendChatBubble('cecil', "Role-nya manaaa?! 🤬 Kasih gue peran 'bertindak sebagai expert travel' kek! Emang gue dukun?! Ulang!"), 500);
                return;
            }
            if (!hasKonteks) {
                setTimeout(() => appendChatBubble('cecil', "Gak jelas! Tadi gue suruh bikin jadwal ke JEPANG! Sebutin destinasinya, jangan ambigu! Ketik ulang sana!"), 500);
                return;
            }

            setTimeout(() => {
                appendChatBubble('cecil', "Nah gitu dong, udah lumayan bener ada role dan konteksnya.");
                setTimeout(tamatGame, 2000); 
            }, 500);
        }

        const pageExamOverlay = document.getElementById('page-exam-overlay');
        const finalDialogue = document.getElementById('cecil-final-dialogue');
        const nameContainer = document.getElementById('name-input-container');

        function tamatGame() {
            gameFinished = true;
            finalExamMode = false;
            cecilTooltip.classList.replace('flex', 'hidden'); 

            pageExamOverlay.classList.remove('hidden');
            pageExamOverlay.classList.add('flex');

            const finalMsg = "Btw, gue dari tadi nyeramahin lu, tapi lupa. Nama lu siapa dah?";
            
            (async function() {
                await typeMessage(finalDialogue, finalMsg, 40);
                nameContainer.classList.remove('hidden');
                nameContainer.classList.add('flex');
            })();
        }

        document.getElementById('btn-submit-name').addEventListener('click', () => {
            const name = document.getElementById('user-name-input').value.trim();
            if(name === '') return;
            
            document.getElementById('user-profile-name').innerText = name;
            pageExamOverlay.classList.replace('flex', 'hidden');
            
            promptInput.disabled = false;
            promptInput.placeholder = "Tanya apa aja (Ini UI palsu, coba ketik deh)...";
        });

        // ================= DEBUGGING RESET =================
        document.getElementById('btn-debug-reset').addEventListener('click', () => {
            if(confirm("Developer Reset: Ulang website dari 0?")) location.reload();
        });
    </script>
</body>
</html>