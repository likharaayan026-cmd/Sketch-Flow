<?php
session_start();
$is_logged_in = (isset($_SESSION['phone']) && !empty($_SESSION['phone'])) ? 'true' : 'false';
$logged_phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sketch Flow - Professional Creative Workspace</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
            -webkit-tap-highlight-color: transparent;
            background-color: #ffffff;
        }

        #paintCanvas {
            touch-action: none;
            display: block;
            background-color: #ffffff;
            position: absolute;
            top: 0;
            left: 0;
        }
        
        .pan-mode #paintCanvas { cursor: grab; }
        .pan-mode #paintCanvas:active { cursor: grabbing; }
        
        .active-tool {
            background: #4f46e5 !important;
            color: white !important;
            transform: scale(1.05);
            box-shadow: 0 6px 12px -3px rgba(79, 70, 229, 0.35);
        }

        html, body {
            position: fixed;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .no-bounce {
            overscroll-behavior: none;
        }
    </style>
</head>
<body class="text-slate-800 no-bounce bg-white">

    <div id="splashScreen" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950 text-white transition-opacity duration-500">
        <div class="text-center">
            <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg">
                <i class="fa-solid fa-bezier-curve text-3xl text-white"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Sketch Flow</h1>
            <p class="text-indigo-400 text-[10px] font-bold tracking-widest uppercase">Aayan Industries</p>
        </div>
    </div>

    <div id="authScreen" class="hidden fixed inset-0 z-40 flex items-center justify-center p-4 bg-slate-50">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 border border-slate-200">
            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-md">
                    <i class="fa-solid fa-shield-halved text-xl text-white"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Workspace Login</h2>
                <p class="text-xs text-slate-500 mt-1">Aayan Industries Production Secure Gate</p>
            </div>

            <div id="authAlert" class="hidden mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl text-xs text-center font-medium"></div>

            <div id="phoneViewStep">
                <div class="mb-5">
                    <label class="block text-xs font-semibold uppercase tracking-wider mb-2 text-slate-400">Mobile Phone</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 font-medium">+91</span>
                        <input type="number" id="phoneInput" placeholder="Enter 10 digit number" class="w-full pl-14 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 text-base font-medium">
                    </div>
                </div>
                <button id="sendOtpBtn" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-md transition-all flex items-center justify-center">
                    <span>Send Verification Code</span>
                </button>
            </div>

            <div id="otpViewStep" class="hidden">
                <div class="mb-5 text-center">
                    <p class="text-xs text-slate-400">Code transmitted to: <strong id="displayTargetPhone" class="text-slate-800"></strong></p>
                    <input type="number" id="otpInput" placeholder="XXXX" class="w-full tracking-[0.5em] font-mono py-3 text-center bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 text-xl mt-3 font-bold">
                </div>
                <button id="verifyOtpBtn" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-md transition-all flex items-center justify-center">
                    <span>Confirm & Continue</span>
                </button>
                <button id="backToPhoneBtn" class="w-full mt-4 text-xs font-medium text-slate-400 hover:text-indigo-600 transition-all">Change Phone Number</button>
            </div>
        </div>
    </div>

    <header class="fixed top-0 left-0 right-0 h-20 bg-white border-b border-slate-100 px-4 md:px-8 flex items-center justify-between z-30">
        <div class="flex items-center space-x-3">
            <div class="w-11 h-11 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-xl shadow-md shadow-indigo-500/10">
                <i class="fa-solid fa-bezier-curve"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight leading-tight">Sketch Flow</h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Aayan Industries Production</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3 bg-white py-1.5 pl-4 pr-2 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-sm font-bold text-slate-700">+91 <span id="userDisplayPhone">9301499394</span></span>
            <button id="logoutBtn" class="w-8 h-8 bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white rounded-xl text-xs transition-all flex items-center justify-center">
                <i class="fa-solid fa-power-off"></i>
            </button>
        </div>
    </header>

    <div id="dashboardView" class="hidden fixed inset-x-0 top-20 bottom-0 z-20 bg-slate-50/50 flex flex-col p-4 md:p-8 overflow-y-auto">
        <div class="max-w-7xl w-full mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="p-5 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl text-white shadow-lg flex items-center justify-between">
                <div>
                    <span class="text-white/70 uppercase font-semibold text-[10px] tracking-wider block mb-0.5">Active Workspace Boards</span>
                    <h3 id="statTotalBoards" class="text-2xl font-bold">0</h3>
                </div>
                <i class="fa-solid fa-chalkboard text-3xl opacity-20"></i>
            </div>
            <div class="p-5 bg-white border border-slate-200 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <span class="text-slate-400 uppercase font-semibold text-[10px] tracking-wider block mb-0.5">Total Pages Count</span>
                    <h3 id="statTotalPages" class="text-2xl font-bold">0</h3>
                </div>
                <i class="fa-solid fa-layer-group text-3xl text-indigo-600 opacity-20"></i>
            </div>
            <div class="p-5 bg-white border border-slate-200 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <span class="text-slate-400 uppercase font-semibold text-[10px] tracking-wider block mb-0.5">Database Sync State</span>
                    <h3 class="text-xs font-semibold text-emerald-600 flex items-center mt-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-2"></span> Cloud Connected
                    </h3>
                </div>
                <i class="fa-solid fa-cloud-arrow-up text-3xl text-emerald-600 opacity-20"></i>
            </div>
        </div>

        <div class="max-w-7xl w-full mx-auto flex-1 flex flex-col">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
                <div class="relative flex-1 max-w-md">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" id="searchBoardsInput" placeholder="Search boards matching parameters..." class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none text-sm shadow-sm">
                </div>
                <button id="createNewBoardBtn" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md transition-all flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Create New Whiteboard</span>
                </button>
            </div>

            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Your Open Project Spaces</h4>
            <div id="boardsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8"></div>
        </div>
    </div>

    <div id="appContainer" class="hidden fixed inset-x-0 top-20 bottom-0 z-10 flex flex-col relative">
        <main id="canvasWrapper" class="flex-1 h-full w-full relative overflow-hidden bg-white">
            <canvas id="paintCanvas"></canvas>
            <div id="domElementsLayer" class="absolute inset-0 pointer-events-none z-20"></div>
        </main>

        <div class="absolute top-4 left-4 z-30 flex items-center space-x-2">
            <button id="returnDashboardBtn" class="h-10 px-4 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold rounded-xl shadow-md flex items-center space-x-2 text-xs transition-all">
                <i class="fa-solid fa-arrow-left text-indigo-600"></i>
                <span>Dashboard</span>
            </button>
        </div>

        <aside id="pageSidebar" class="absolute top-16 left-4 bottom-20 w-64 z-30 transform -translate-x-[120%] lg:translate-x-0 transition-transform duration-300 bg-white rounded-2xl border border-slate-200 shadow-xl flex flex-col overflow-hidden">
            <div class="p-3.5 border-b border-slate-100 flex items-center justify-between">
                <span class="font-bold text-xs text-slate-800 flex items-center"><i class="fa-solid fa-layer-group text-indigo-600 mr-1.5"></i> Pages Manager</span>
                <button id="addNewPageBtn" class="px-2 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg text-[10px] font-bold transition-all">
                    <i class="fa-solid fa-plus"></i> Add Page
                </button>
            </div>
            <div id="pagesListStack" class="flex-1 p-2 overflow-y-auto space-y-1.5"></div>
            <div class="p-2.5 bg-slate-50 text-[9px] text-slate-400 flex items-center justify-between border-t border-slate-100">
                <span id="boardTitleLabel" class="truncate font-medium max-w-[120px]">Board Workspace</span>
                <span id="cloudSavingIndicator" class="text-emerald-600"><i class="fa-solid fa-cloud"></i> Synced</span>
            </div>
        </aside>

        <div id="drawingToolbar" class="absolute top-4 right-4 z-30 bg-white border border-slate-200 rounded-2xl p-1.5 shadow-lg flex items-center gap-1">
            <button data-tool="pencil" class="tool-btn w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center active-tool" title="Pencil Tool"><i class="fa-solid fa-pencil text-xs"></i></button>
            <button data-tool="brush" class="tool-btn w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center" title="Brush Tool"><i class="fa-solid fa-paintbrush text-xs"></i></button>
            <button id="panToggleBtn" class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center" title="Pan Navigation Mode"><i class="fa-solid fa-hand text-xs"></i></button>
            <div class="h-5 w-[1px] bg-slate-200 mx-0.5"></div>
            <button id="undoActionBtn" class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-400 flex items-center justify-center" title="Undo"><i class="fa-solid fa-rotate-left text-xs"></i></button>
            <button id="redoActionBtn" class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-400 flex items-center justify-center" title="Redo"><i class="fa-solid fa-rotate-right text-xs"></i></button>
            <button id="clearWorkspaceBtn" class="w-9 h-9 rounded-xl hover:bg-rose-50 text-rose-500 flex items-center justify-center" title="Clear Canvas"><i class="fa-solid fa-trash-can text-xs"></i></button>
        </div>

        <div class="absolute bottom-16 right-4 z-30 bg-white border border-slate-200 rounded-xl p-3 shadow-md flex flex-col space-y-2.5 w-60">
            <div>
                <label class="block text-[9px] font-bold uppercase tracking-wider text-slate-400 mb-2">Color Swatches</label>
                <div class="flex items-center space-x-3" id="quickSwatchesContainer">
                    <button class="w-8 h-8 rounded-full bg-black ring-2 ring-indigo-500 shadow-md transition-all active:scale-95" data-color="#000000" id="btnColorBlack"></button>
                    <button class="w-8 h-8 rounded-full bg-red-600 ring-0 ring-offset-1 shadow-md transition-all active:scale-95" data-color="#ef4444" id="btnColorRed"></button>
                </div>
            </div>
            <div>
                <div class="flex justify-between items-center mb-0.5">
                    <label class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Stroke Thickness</label>
                    <span id="strokeSizeLabel" class="text-xs font-bold text-indigo-600">4px</span>
                </div>
                <input type="range" id="strokeWidthSlider" min="1" max="40" value="4" class="w-full h-1 bg-slate-100 rounded-lg appearance-none cursor-pointer accent-indigo-600">
            </div>
        </div>

        <div class="absolute bottom-3 right-4 left-4 md:left-auto z-30 bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 shadow-md flex items-center justify-between md:justify-start space-x-2.5 text-xs font-semibold">
            <div class="flex items-center space-x-1.5">
                <button id="zoomOutBtn" class="w-6 h-6 bg-slate-50 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-solid fa-minus text-[10px]"></i></button>
                <span id="zoomScaleLabel" class="w-10 text-center text-slate-600 text-xs">100%</span>
                <button id="zoomInBtn" class="w-6 h-6 bg-slate-50 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-solid fa-plus text-[10px]"></i></button>
            </div>
            <div class="h-3 w-[1px] bg-slate-200"></div>
            <div class="flex space-x-1.5">
                <button id="toggleFullscreenBtn" class="w-6 h-6 text-slate-400 hover:text-indigo-600 transition-all flex items-center justify-center"><i class="fa-solid fa-expand text-xs"></i></button>
                <button id="toggleMobileSidebarBtn" class="lg:hidden w-6 h-6 text-slate-400 hover:text-indigo-600 transition-all flex items-center justify-center"><i class="fa-solid fa-bars text-xs"></i></button>
            </div>
        </div>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getFirestore, doc, setDoc, onSnapshot } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

        const firebaseConfig = {
            apiKey: "AIzaSyBt3iYcR4SijEJqtrBlH8mNr292vakgJFQ",
            authDomain: "figo-movies.firebaseapp.com",
            databaseURL: "https://figo-movies-default-rtdb.firebaseio.com",
            projectId: "figo-movies",
            storageBucket: "figo-movies.firebasestorage.app",
            messagingSenderId: "425238806262"
        };

        const app = initializeApp(firebaseConfig);
        const db = getFirestore(app);

        let phpSessionActive = <?php echo $is_logged_in; ?>;
        let activeVerifiedPhoneNum = "<?php echo $logged_phone; ?>";
        let clientUserId = "CACHE_DECK_USER";

        let activeBoardId = "default-board";
        let activePageId = "page-1";
        let boardsRegistry = {};
        let canvasHistoryStack = {}; 
        let isCloudSyncing = false;

        let isDrawing = false;
        let currentDrawingTool = 'pencil';
        let drawStrokeColor = '#000000';
        let drawLineWidthSize = 4;
        let lastCoordinateX = 0; let lastCoordinateY = 0;

        let panOffsetX = 0; let panOffsetY = 0;
        let isCanvasPanningModeActive = false; let isCanvasDraggingNow = false;
        let startPanMouseX = 0; let startPanMouseY = 0;
        let zoomCanvasScaleFactor = 1.0;

        const splashScreen = document.getElementById('splashScreen');
        const authScreen = document.getElementById('authScreen');
        const appContainer = document.getElementById('appContainer');
        const dashboardView = document.getElementById('dashboardView');
        const paintCanvas = document.getElementById('paintCanvas');
        const ctx = paintCanvas.getContext('2d');

        window.addEventListener('DOMContentLoaded', () => {
            // Dismiss Splash sequence dynamically
            setTimeout(() => {
                splashScreen.classList.add('opacity-0');
                setTimeout(() => splashScreen.remove(), 400);
            }, 1000);

            evaluateSystemAuthenticationGateway();
            setupCanvasGlobalDimensions();
            registerDOMUIInteractionEvents();
        });

        function evaluateSystemAuthenticationGateway() {
            const persistentClientPhone = localStorage.getItem('sketchflow_autologin_phone_v5');
            if (activeVerifiedPhoneNum !== "" || persistentClientPhone) {
                const verifiedIdentity = activeVerifiedPhoneNum || persistentClientPhone;
                localStorage.setItem('sketchflow_autologin_phone_v5', verifiedIdentity);
                launchAuthenticatedWorkspaceSession(verifiedIdentity);
            } else {
                appContainer.classList.add('hidden');
                dashboardView.classList.add('hidden');
                authScreen.classList.remove('hidden');
            }
        }

        async function triggerBackgroundSmsOtpGeneration(targetNumber) {
            const formData = new FormData();
            formData.append('phone', targetNumber);
            try {
                await fetch('send-otp.php', { method: 'POST', body: formData });
                document.getElementById('authAlert').classList.add('hidden');
                document.getElementById('displayTargetPhone').innerText = "+91 " + targetNumber;
                document.getElementById('phoneViewStep').classList.add('hidden');
                document.getElementById('otpViewStep').classList.remove('hidden');
            } catch (err) {
                displayAuthNotificationError("API channel transmission error.");
            }
        }

        async function triggerBackgroundOtpCodeVerification(enteredOtp) {
            const formData = new FormData();
            formData.append('otp', enteredOtp);
            try {
                const response = await fetch('Verify-otp.php', { method: 'POST', body: formData });
                const textResponse = await response.text();

                if (textResponse.includes("Incorrect OTP Entered") || textResponse.includes("Incorrect")) {
                    displayAuthNotificationError("Invalid dynamic confirmation code.");
                } else {
                    const trackingPhoneNo = document.getElementById('phoneInput').value.trim();
                    localStorage.setItem('sketchflow_autologin_phone_v5', trackingPhoneNo);
                    location.reload();
                }
            } catch (e) {
                displayAuthNotificationError("Verification processing security barrier exception.");
            }
        }

        function displayAuthNotificationError(msg) {
            const el = document.getElementById('authAlert');
            el.innerText = msg;
            el.classList.remove('hidden');
        }

        function launchAuthenticatedWorkspaceSession(phoneString) {
            clientUserId = "USER_" + phoneString.replace(/[^0-9]/g, "");
            document.getElementById('userDisplayPhone').innerText = phoneString.slice(-10);
            authScreen.classList.add('hidden');
            
            appContainer.classList.add('hidden');
            dashboardView.classList.remove('hidden');

            synchronizeBoardsWorkspacePipeline();
        }

        async function synchronizeBoardsWorkspacePipeline() {
            const cachedMemory = localStorage.getItem(`sf_store_delta_${clientUserId}`);
            if (cachedMemory) {
                boardsRegistry = JSON.parse(cachedMemory);
                renderDashboardLayoutViews();
                renderPagesSidebarNavigation();
                loadActivePageCanvasHistory();
            }

            try {
                onSnapshot(doc(db, "users", clientUserId), (docSnapshot) => {
                    if (docSnapshot.exists()) {
                        boardsRegistry = docSnapshot.data().boards || {};
                        localStorage.setItem(`sf_store_delta_${clientUserId}`, JSON.stringify(boardsRegistry));
                        renderDashboardLayoutViews();
                        renderPagesSidebarNavigation();
                        loadActivePageCanvasHistory();
                    } else {
                        seedInitialWorkspaceArchitecture();
                    }
                });
            } catch (e) {
                console.warn("Storage snapshot operational channel anomaly.");
            }
        }

        function seedInitialWorkspaceArchitecture() {
            boardsRegistry = {
                "default-board": {
                    boardName: "My Realtime Sketch Flow Workspace",
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString(),
                    pages: {
                        "page-1": { pageName: "Canvas Page Layer 1", drawingData: "[]", timestamp: new Date().toISOString() }
                    }
                }
            };
            pushActiveStateToCloudServerDatastore();
        }

        async function pushActiveStateToCloudServerDatastore() {
            if (isCloudSyncing) return;
            isCloudSyncing = true;
            try {
                localStorage.setItem(`sf_store_delta_${clientUserId}`, JSON.stringify(boardsRegistry));
                await setDoc(doc(db, "users", clientUserId), { boards: boardsRegistry }, { merge: true });
                document.getElementById('cloudSavingIndicator').innerHTML = `<i class="fa-solid fa-cloud text-emerald-600"></i> Synced`;
            } catch (err) {
                document.getElementById('cloudSavingIndicator').innerHTML = `<i class="fa-solid fa-cloud-arrow-up text-amber-500"></i> Cached`;
            } finally {
                isCloudSyncing = false;
            }
        }

        function loadActivePageCanvasHistory() {
            if (boardsRegistry[activeBoardId] && boardsRegistry[activeBoardId].pages[activePageId]) {
                try {
                    canvasHistoryStack[activePageId] = JSON.parse(boardsRegistry[activeBoardId].pages[activePageId].drawingData || "[]");
                } catch(e) {
                    canvasHistoryStack[activePageId] = [];
                }
            } else {
                canvasHistoryStack[activePageId] = [];
            }
            redrawCanvasLayersFromHistoryDataStore();
        }

        function saveActiveCanvasStrokeToRegistry() {
            if (boardsRegistry[activeBoardId] && boardsRegistry[activeBoardId].pages[activePageId]) {
                boardsRegistry[activeBoardId].pages[activePageId].drawingData = JSON.stringify(canvasHistoryStack[activePageId] || []);
                boardsRegistry[activeBoardId].updatedAt = new Date().toISOString();
                pushActiveStateToCloudServerDatastore();
            }
        }

        setInterval(() => {
            if (boardsRegistry[activeBoardId] && boardsRegistry[activeBoardId].pages[activePageId]) {
                const matrixStringPayload = JSON.stringify(canvasHistoryStack[activePageId] || []);
                if (boardsRegistry[activeBoardId].pages[activePageId].drawingData !== matrixStringPayload) {
                    saveActiveCanvasStrokeToRegistry();
                }
            }
        }, 2000);

        function setupCanvasGlobalDimensions() {
            const wrapper = document.getElementById('canvasWrapper');
            if (wrapper) {
                paintCanvas.width = wrapper.clientWidth;
                paintCanvas.height = wrapper.clientHeight;
                redrawCanvasLayersFromHistoryDataStore();
            }
        }
        window.addEventListener('resize', setupCanvasGlobalDimensions);

        function getTransformedCanvasCoordinates(event) {
            const rect = paintCanvas.getBoundingClientRect();
            let clientX = 0;
            let clientY = 0;

            if (event.touches && event.touches.length > 0) {
                clientX = event.touches[0].clientX;
                clientY = event.touches[0].clientY;
            } else {
                clientX = event.clientX;
                clientY = event.clientY;
            }
            
            return {
                x: (clientX - rect.left - panOffsetX) / zoomCanvasScaleFactor,
                y: (clientY - rect.top - panOffsetY) / zoomCanvasScaleFactor
            };
        }

        function initiateDrawingSequence(e) {
            const targetCoords = getTransformedCanvasCoordinates(e);
            
            if (isCanvasPanningModeActive || e.button === 1) {
                isCanvasDraggingNow = true;
                const clientX = e.clientX || (e.touches ? e.touches[0].clientX : 0);
                const clientY = e.clientY || (e.touches ? e.touches[0].clientY : 0);
                startPanMouseX = clientX - panOffsetX;
                startPanMouseY = clientY - panOffsetY;
                return;
            }

            isDrawing = true;
            lastCoordinateX = targetCoords.x;
            lastCoordinateY = targetCoords.y;

            if (!canvasHistoryStack[activePageId]) canvasHistoryStack[activePageId] = [];
            window.redoBuffer = []; 
        }

        function executeDrawingMovement(e) {
            if (isCanvasDraggingNow) {
                const clientX = e.clientX || (e.touches ? e.touches[0].clientX : 0);
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                panOffsetX = clientX - startPanMouseX;
                panOffsetY = clientY - startPanMouseY;
                redrawCanvasLayersFromHistoryDataStore();
                return;
            }

            if (!isDrawing) return;
            const currentCoords = getTransformedCanvasCoordinates(e);

            let calculatedWidth = drawLineWidthSize;
            if (currentDrawingTool === 'brush') calculatedWidth = drawLineWidthSize * 2.5;

            canvasHistoryStack[activePageId].push({
                x1: lastCoordinateX,
                y1: lastCoordinateY,
                x2: currentCoords.x,
                y2: currentCoords.y,
                color: drawStrokeColor,
                size: calculatedWidth
            });

            ctx.save();
            ctx.strokeStyle = drawStrokeColor;
            ctx.lineWidth = calculatedWidth * zoomCanvasScaleFactor;
            ctx.lineCap = "round";
            ctx.lineJoin = "round";
            
            ctx.beginPath();
            ctx.moveTo(lastCoordinateX * zoomCanvasScaleFactor + panOffsetX, lastCoordinateY * zoomCanvasScaleFactor + panOffsetY);
            ctx.lineTo(currentCoords.x * zoomCanvasScaleFactor + panOffsetX, currentCoords.y * zoomCanvasScaleFactor + panOffsetY);
            ctx.stroke();
            ctx.restore();

            lastCoordinateX = currentCoords.x;
            lastCoordinateY = currentCoords.y;
        }

        function terminateDrawingSequence(e) {
            if (isCanvasDraggingNow) { isCanvasDraggingNow = false; return; }
            if (!isDrawing) return; 
            isDrawing = false;
            saveActiveCanvasStrokeToRegistry();
        }

        function redrawCanvasLayersFromHistoryDataStore() {
            ctx.clearRect(0, 0, paintCanvas.width, paintCanvas.height);
            const historyElements = canvasHistoryStack[activePageId] || [];
            
            ctx.save();
            ctx.lineCap = "round";
            ctx.lineJoin = "round";

            historyElements.forEach(track => {
                ctx.strokeStyle = track.color;
                ctx.lineWidth = track.size * zoomCanvasScaleFactor;
                ctx.beginPath();
                ctx.moveTo(track.x1 * zoomCanvasScaleFactor + panOffsetX, track.y1 * zoomCanvasScaleFactor + panOffsetY);
                ctx.lineTo(track.x2 * zoomCanvasScaleFactor + panOffsetX, track.y2 * zoomCanvasScaleFactor + panOffsetY);
                ctx.stroke();
            });
            ctx.restore();
        }

        function renderDashboardLayoutViews() {
            const wrapper = document.getElementById('boardsGrid');
            const criteria = document.getElementById('searchBoardsInput').value.toLowerCase();
            wrapper.innerHTML = "";
            let integratedBoardsCounter = 0; let netPagesAggregatedCount = 0;

            Object.keys(boardsRegistry).forEach(boardId => {
                const item = boardsRegistry[boardId]; integratedBoardsCounter++;
                const itemPagesKeys = Object.keys(item.pages || {}); netPagesAggregatedCount += itemPagesKeys.length;
                if (criteria && !item.boardName.toLowerCase().includes(criteria)) return;

                const cardBox = document.createElement('div');
                cardBox.className = "p-4 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between group";
                cardBox.innerHTML = `
                    <div>
                        <div class="flex items-start justify-between mb-2">
                            <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center"><i class="fa-solid fa-bezier-curve text-xs"></i></div>
                            <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="event.stopPropagation(); window.renameWorkspaceBoardInlinePrompt('${boardId}')" class="p-1 text-slate-400 hover:text-indigo-600 text-xs"><i class="fa-solid fa-pen"></i></button>
                                <button onclick="event.stopPropagation(); window.purgeWorkspaceBoardConfirmPrompt('${boardId}')" class="p-1 text-slate-400 hover:text-rose-600 text-xs"><i class="fa-solid fa-trash-can"></i></button>
                            </div>
                        </div>
                        <h5 class="font-bold text-sm truncate text-slate-800">${item.boardName}</h5>
                        <p class="text-[11px] text-slate-400 mt-0.5"><i class="fa-regular fa-clone mr-1"></i> ${itemPagesKeys.length} Workspace Pages</p>
                    </div>
                    <div class="mt-4 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span>Workspace Canvas</span>
                        <button onclick="window.launchSelectedBoardCanvasWorkspace('${boardId}')" class="px-2.5 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-lg font-bold text-xs transition-all">Launch Board</button>
                    </div>
                `;
                wrapper.appendChild(cardBox);
            });
            document.getElementById('statTotalBoards').innerText = integratedBoardsCounter;
            document.getElementById('statTotalPages').innerText = netPagesAggregatedCount;
        }

        window.launchSelectedBoardCanvasWorkspace = function(boardId) {
            activeBoardId = boardId;
            document.getElementById('boardTitleLabel').innerText = boardsRegistry[boardId].boardName;
            const keys = Object.keys(boardsRegistry[boardId].pages || {});
            activePageId = keys.length > 0 ? keys[0] : "page-1";
            
            dashboardView.classList.add('hidden');
            appContainer.classList.remove('hidden');
            
            setupCanvasGlobalDimensions();
            renderPagesSidebarNavigation(); 
            loadActivePageCanvasHistory();
        };

        function renderPagesSidebarNavigation() {
            const parentElement = document.getElementById('pagesListStack'); parentElement.innerHTML = "";
            if (!boardsRegistry[activeBoardId]) return;
            const pages = boardsRegistry[activeBoardId].pages || {};

            Object.keys(pages).forEach(pId => {
                const currentStatus = (pId === activePageId);
                const blockRow = document.createElement('div');
                blockRow.className = `p-2 rounded-xl flex items-center justify-between group cursor-pointer transition-all ${currentStatus ? 'bg-indigo-600 text-white shadow-md' : 'bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700'}`;
                blockRow.setAttribute('onclick', `window.switchActiveLayerCanvasPage('${pId}')`);
                blockRow.innerHTML = `
                    <span class="text-xs font-semibold truncate flex-1">${pages[pId].pageName}</span>
                    <div class="flex items-center space-x-0.5 opacity-0 group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation();">
                        <button onclick="window.duplicateActiveCanvasLayerPage('${pId}')" class="p-1 text-xs"><i class="fa-regular fa-copy"></i></button>
                        <button onclick="window.renameActiveCanvasLayerPage('${pId}')" class="p-1 text-xs"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button onclick="window.removeActiveCanvasLayerPage('${pId}')" class="p-1 text-xs"><i class="fa-solid fa-trash"></i></button>
                    </div>
                `;
                parentElement.appendChild(blockRow);
            });
        }

        window.switchActiveLayerCanvasPage = function(pageId) {
            activePageId = pageId; 
            renderPagesSidebarNavigation(); 
            loadActivePageCanvasHistory();
        };

        window.renameWorkspaceBoardInlinePrompt = function(bId) {
            const labelInput = prompt("Rename Workspace:", boardsRegistry[bId].boardName);
            if (labelInput?.trim()) { 
                boardsRegistry[bId].boardName = labelInput.trim(); 
                pushActiveStateToCloudServerDatastore(); 
                renderDashboardLayoutViews();
            }
        };

        window.purgeWorkspaceBoardConfirmPrompt = function(bId) {
            if (Object.keys(boardsRegistry).length <= 1) return alert("At least one project must remain active.");
            if (confirm("Delete this entire board architecture?")) { 
                delete boardsRegistry[bId]; 
                pushActiveStateToCloudServerDatastore(); 
                renderDashboardLayoutViews();
            }
        };

        window.renameActiveCanvasLayerPage = function(pId) {
            const text = prompt("Update layout page title:", boardsRegistry[activeBoardId].pages[pId].pageName);
            if(text?.trim()) { boardsRegistry[activeBoardId].pages[pId].pageName = text.trim(); pushActiveStateToCloudServerDatastore(); renderPagesSidebarNavigation(); }
        };

        window.duplicateActiveCanvasLayerPage = function(pId) {
            const uuid = "page-" + Date.now(); const sourceRef = boardsRegistry[activeBoardId].pages[pId];
            boardsRegistry[activeBoardId].pages[uuid] = { pageName: `${sourceRef.pageName} (Copy)`, drawingData: sourceRef.drawingData, timestamp: new Date().toISOString() };
            pushActiveStateToCloudServerDatastore(); renderPagesSidebarNavigation();
        };

        window.removeActiveCanvasLayerPage = function(pId) {
            if (Object.keys(boardsRegistry[activeBoardId].pages || {}).length <= 1) return alert("At least one page is mandatory.");
            if (confirm("Delete this page entirely?")) {
                delete boardsRegistry[activeBoardId].pages[pId]; delete canvasHistoryStack[pId];
                if (activePageId === pId) activePageId = Object.keys(boardsRegistry[activeBoardId].pages)[0];
                pushActiveStateToCloudServerDatastore(); renderPagesSidebarNavigation(); loadActivePageCanvasHistory();
            }
        };

        function registerDOMUIInteractionEvents() {
            document.getElementById('sendOtpBtn').addEventListener('click', () => {
                const targetNumber = document.getElementById('phoneInput').value.trim();
                if (targetNumber.length < 10) return alert("Please enter a valid 10-digit mobile number.");
                triggerBackgroundSmsOtpGeneration(targetNumber);
            });

            document.getElementById('verifyOtpBtn').addEventListener('click', () => {
                const enteredCode = document.getElementById('otpInput').value.trim();
                if (enteredCode === "") return alert("Please type the received OTP digits code.");
                triggerBackgroundOtpCodeVerification(enteredCode);
            });

            document.getElementById('backToPhoneBtn').addEventListener('click', () => {
                document.getElementById('otpViewStep').classList.add('hidden');
                document.getElementById('phoneViewStep').classList.remove('hidden');
            });

            document.getElementById('createNewBoardBtn').addEventListener('click', () => {
                const promptVal = prompt("Enter Custom Whiteboard Title:", "Conceptual Workspace");
                if (promptVal?.trim()) {
                    const trackingId = "board-" + Date.now();
                    boardsRegistry[trackingId] = { 
                        boardName: promptVal.trim(), 
                        createdAt: new Date().toISOString(), 
                        updatedAt: new Date().toISOString(), 
                        pages: { "page-1": { pageName: "Canvas Page 1", drawingData: "[]", timestamp: new Date().toISOString() } } 
                    };
                    pushActiveStateToCloudServerDatastore().then(() => {
                        window.launchSelectedBoardCanvasWorkspace(trackingId);
                    });
                }
            });

            document.getElementById('addNewPageBtn').addEventListener('click', () => {
                const id = "page-" + Date.now(); const count = Object.keys(boardsRegistry[activeBoardId].pages || {}).length + 1;
                boardsRegistry[activeBoardId].pages[id] = { pageName: `Canvas Page ${count}`, drawingData: "[]", timestamp: new Date().toISOString() };
                canvasHistoryStack[id] = []; 
                pushActiveStateToCloudServerDatastore(); 
                window.switchActiveLayerCanvasPage(id);
            });

            document.getElementById('returnDashboardBtn').addEventListener('click', () => {
                appContainer.classList.add('hidden');
                dashboardView.classList.remove('hidden');
                renderDashboardLayoutViews();
            });

            document.querySelectorAll('.tool-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    currentDrawingTool = btn.getAttribute('data-tool');
                    isCanvasPanningModeActive = false;
                    appContainer.classList.remove('pan-mode');
                    document.getElementById('panToggleBtn').classList.remove('bg-amber-500', 'text-white');
                    
                    document.querySelectorAll('.tool-btn').forEach(b => b.classList.remove('active-tool'));
                    btn.classList.add('active-tool');
                });
            });

            document.getElementById('panToggleBtn').addEventListener('click', () => {
                isCanvasPanningModeActive = !isCanvasPanningModeActive;
                document.querySelectorAll('.tool-btn').forEach(b => b.classList.remove('active-tool'));
                
                document.getElementById('panToggleBtn').classList.toggle('bg-amber-500', isCanvasPanningModeActive);
                document.getElementById('panToggleBtn').classList.toggle('text-white', isCanvasPanningModeActive);
                appContainer.classList.toggle('pan-mode', isCanvasPanningModeActive);
            });

            document.getElementById('logoutBtn').addEventListener('click', async () => {
                if(confirm("Confirm security session logout?")) {
                    localStorage.removeItem('sketchflow_autologin_phone_v5');
                    localStorage.removeItem(`sf_store_delta_${clientUserId}`);
                    location.href = 'index.php?logout_session=true';
                }
            });

            document.getElementById('strokeWidthSlider').addEventListener('input', (e) => {
                drawLineWidthSize = parseInt(e.target.value);
                document.getElementById('strokeSizeLabel').innerText = `${e.target.value}px`;
            });

            document.getElementById('btnColorBlack').addEventListener('click', () => {
                drawStrokeColor = '#000000';
                document.getElementById('btnColorBlack').classList.add('ring-2', 'ring-indigo-500');
                document.getElementById('btnColorRed').classList.remove('ring-2', 'ring-indigo-500');
            });

            document.getElementById('btnColorRed').addEventListener('click', () => {
                drawStrokeColor = '#ef4444';
                document.getElementById('btnColorRed').classList.add('ring-2', 'ring-indigo-500');
                document.getElementById('btnColorBlack').classList.remove('ring-2', 'ring-indigo-500');
            });

            document.getElementById('zoomInBtn').addEventListener('click', () => { zoomCanvasScaleFactor = Math.min(zoomCanvasScaleFactor + 0.1, 3.5); document.getElementById('zoomScaleLabel').innerText = `${Math.round(zoomCanvasScaleFactor * 100)}%`; redrawCanvasLayersFromHistoryDataStore(); });
            document.getElementById('zoomOutBtn').addEventListener('click', () => { zoomCanvasScaleFactor = Math.max(zoomCanvasScaleFactor - 0.1, 0.4); document.getElementById('zoomScaleLabel').innerText = `${Math.round(zoomCanvasScaleFactor * 100)}%`; redrawCanvasLayersFromHistoryDataStore(); });
            document.getElementById('toggleFullscreenBtn').addEventListener('click', () => { if(!document.fullscreenElement) document.documentElement.requestFullscreen(); else document.exitFullscreen(); });
            document.getElementById('toggleMobileSidebarBtn').addEventListener('click', () => document.getElementById('pageSidebar').classList.toggle('-translate-x-[120%]'));

            document.getElementById('undoActionBtn').addEventListener('click', () => { if(canvasHistoryStack[activePageId]?.length > 0) { if(!window.redoBuffer) window.redoBuffer = []; window.redoBuffer.push(canvasHistoryStack[activePageId].pop()); redrawCanvasLayersFromHistoryDataStore(); saveActiveCanvasStrokeToRegistry(); } });
            document.getElementById('redoActionBtn').addEventListener('click', () => { if(window.redoBuffer?.length > 0) { canvasHistoryStack[activePageId].push(window.redoBuffer.pop()); redrawCanvasLayersFromHistoryDataStore(); saveActiveCanvasStrokeToRegistry(); } });
            document.getElementById('clearWorkspaceBtn').addEventListener('click', () => { if(confirm("Clear current drawing canvas?")) { canvasHistoryStack[activePageId] = []; redrawCanvasLayersFromHistoryDataStore(); saveActiveCanvasStrokeToRegistry(); } });

            paintCanvas.addEventListener('mousedown', initiateDrawingSequence);
            paintCanvas.addEventListener('mousemove', executeDrawingMovement);
            paintCanvas.addEventListener('mouseup', terminateDrawingSequence);
            paintCanvas.addEventListener('mouseleave', terminateDrawingSequence);
            
            paintCanvas.addEventListener('touchstart', (e) => {
                initiateDrawingSequence(e);
            }, { passive: true });
            paintCanvas.addEventListener('touchmove', (e) => {
                executeDrawingMovement(e);
            }, { passive: true });
            paintCanvas.addEventListener('touchend', (e) => {
                terminateDrawingSequence(e);
            }, { passive: true });
        }
    </script>
</body>
</html>
<?php
if (isset($_GET['logout_session'])) {
    session_unset();
    session_destroy();
    echo "<script>window.location.href='index.php';</script>";
}
?>