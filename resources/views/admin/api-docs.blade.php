@extends('admin.layouts.app')

@section('title', 'Dokumentasi & Test API')
@section('page_title', 'Dokumentasi & Playground Test API')

@section('styles')
<style>
    .endpoint-badge {
        font-family: monospace;
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
    }
    .badge-get {
        background-color: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .badge-post {
        background-color: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    .badge-put {
        background-color: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    .badge-delete {
        background-color: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    .tab-active {
        background-color: rgba(99, 102, 241, 0.1);
        border-color: #6366f1;
        color: #ffffff;
    }
    pre::-webkit-scrollbar {
        height: 4px;
        width: 4px;
    }
</style>
@endsection

@section('content')
<div class="space-y-6 animate-fade-in duration-500">
    
    <!-- TOP CONTROL/TOKEN MANAGER CARD -->
    <div class="glass-panel rounded-2xl p-5 shadow-lg border border-slate-800/80">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="font-outfit text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-key text-indigo-400"></i>
                    Manajemen Bearer Token Otorisasi
                </h3>
                <p class="text-xs text-slate-400">Beberapa endpoint API memerlukan otorisasi Sanctum. Dapatkan token dengan menguji **Login/Register** di bawah, atau masukkan secara manual.</p>
            </div>
            
            <div class="w-full md:w-auto flex items-center gap-2">
                <div class="relative flex-1 md:w-80">
                    <input type="text" id="activeToken" 
                           placeholder="Belum ada token aktif (Masukkan token jika ada)"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 pl-9 text-xs text-emerald-400 font-mono focus:outline-none focus:border-indigo-500 transition duration-150">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-lock text-[10px]"></i>
                    </div>
                </div>
                <button onclick="clearActiveToken()" title="Hapus Token" 
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700/60 p-2.5 rounded-xl text-xs transition duration-150">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMN RESPONSIVE GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- LEFT COLUMN: ENDPOINT SELECTION & DOCUMENTATION (lg:col-span-7) -->
        <div class="lg:col-span-7 space-y-4">
            
            <!-- Endpoint Selector Tabs -->
            <div class="glass-panel rounded-2xl p-4 shadow-md">
                <span class="text-[10px] uppercase font-bold text-slate-500 tracking-widest block mb-3">Pilih Endpoint API</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" id="endpointsList">
                    <!-- Auth Group -->
                    <div class="space-y-1">
                        <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider block px-1">Autentikasi Publik</span>
                        
                        <button onclick="switchEndpoint('register')" id="btn-register"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">1. Registrasi Akun</span>
                            <span class="endpoint-badge badge-post">POST</span>
                        </button>
                        
                        <button onclick="switchEndpoint('login')" id="btn-login"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">2. Login Pengguna</span>
                            <span class="endpoint-badge badge-post">POST</span>
                        </button>
                        
                        <button onclick="switchEndpoint('logout')" id="btn-logout"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">3. Logout Otorisasi</span>
                            <span class="endpoint-badge badge-post">POST</span>
                        </button>
                    </div>

                    <!-- Prediction & User Group -->
                    <div class="space-y-1">
                        <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider block px-1">Riwayat & Prediksi</span>
                        
                        <button onclick="switchEndpoint('getUser')" id="btn-getUser"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">4. Data Diri Akun</span>
                            <span class="endpoint-badge badge-get">GET</span>
                        </button>
                        
                        <button onclick="switchEndpoint('getPredictions')" id="btn-getPredictions"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">5. Riwayat Prediksi</span>
                            <span class="endpoint-badge badge-get">GET</span>
                        </button>
                        
                        <button onclick="switchEndpoint('storePrediction')" id="btn-storePrediction"
                                class="w-full text-left p-2.5 rounded-xl border border-slate-800/80 bg-slate-900/20 hover:bg-slate-800/40 text-slate-300 text-xs flex items-center justify-between transition duration-150">
                            <span class="font-medium truncate mr-2">6. Kirim Uji Prediksi</span>
                            <span class="endpoint-badge badge-post">POST</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Endpoint Detail & Documentation Content -->
            <div class="glass-panel rounded-3xl p-6 shadow-xl relative overflow-hidden border border-slate-800/80">
                <div id="docContent">
                    <!-- Dynamic docs will be injected here by Javascript -->
                    <div class="py-12 text-center text-slate-500">
                        <i class="fa-solid fa-book-open text-4xl text-slate-700 mb-3 block animate-pulse"></i>
                        <span>Silakan pilih salah satu endpoint di atas untuk menampilkan dokumentasi teknis secara lengkap.</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: INTERACTIVE TEST CONSOLE (lg:col-span-5) -->
        <div class="lg:col-span-5 space-y-4">
            
            <div class="glass-panel rounded-3xl p-6 shadow-xl border border-slate-800/80 flex flex-col h-full">
                
                <!-- Console Header -->
                <div class="flex items-center justify-between border-b border-slate-800/60 pb-4 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                        <h3 class="font-outfit text-base font-bold text-white">Console Playground</h3>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-[10px] text-slate-500">Status:</span>
                        <span id="consoleStatus" class="text-[10px] text-slate-400 font-mono">Idle</span>
                    </div>
                </div>

                <!-- Endpoint URL Display -->
                <div class="bg-slate-950 rounded-xl p-3 border border-slate-850 flex items-center justify-between mb-4 font-mono text-[11px] overflow-hidden">
                    <div class="flex items-center gap-2 truncate">
                        <span id="consoleMethod" class="endpoint-badge badge-get">GET</span>
                        <span id="consoleUrl" class="text-slate-300 select-all truncate">/api/...</span>
                    </div>
                    <button onclick="copyToClipboard('consoleUrl')" title="Salin URL" class="text-slate-500 hover:text-white transition-colors ml-2 shrink-0">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>

                <!-- Input Body Form Parameters Container -->
                <div class="flex-1 space-y-4 overflow-y-auto max-h-[400px] pr-1 mb-6">
                    <h4 class="text-xs font-semibold text-slate-300 flex items-center justify-between">
                        <span>BODY PARAMETERS (JSON)</span>
                        <!-- Quick Fill Action (Only visible on health-prediction) -->
                        <button id="quickFillBtn" onclick="autoGeneratePredictionData()" 
                                class="hidden text-[10px] bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 font-bold border border-indigo-500/25 px-2.5 py-1 rounded-lg transition duration-150">
                            <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Generate Data Uji
                        </button>
                    </h4>
                    
                    <div id="testParamsForm" class="space-y-3 text-xs">
                        <!-- Dynamic fields will be injected here -->
                        <p class="text-slate-500 text-center py-6">Pilih endpoint untuk memuat form parameter uji.</p>
                    </div>
                </div>

                <!-- Actions Console -->
                <div class="border-t border-slate-800/60 pt-4 space-y-4">
                    <button onclick="sendTestRequest()" id="sendBtn" disabled
                            class="w-full bg-slate-800 text-slate-400 font-semibold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-2 transition duration-150 cursor-not-allowed">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Kirim Request</span>
                    </button>
                    
                    <!-- RESPONSE PANEL -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-400">HTTP RESPONSE</span>
                            <div class="flex items-center gap-3 text-[10px] font-mono text-slate-500">
                                <span id="respCode" class="text-slate-400">---</span>
                                <span id="respTime">--- ms</span>
                            </div>
                        </div>
                        
                        <div class="relative bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
                            <div class="absolute top-2 right-2 flex items-center gap-2">
                                <button onclick="copyToClipboard('jsonResponse')" title="Salin Respons" class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 text-slate-400 hover:text-white flex items-center justify-center transition-colors">
                                    <i class="fa-regular fa-copy text-xs"></i>
                                </button>
                            </div>
                            <pre class="p-4 text-[10px] font-mono text-emerald-400 overflow-auto max-h-[300px] select-all leading-relaxed whitespace-pre-wrap" id="jsonResponse">{
  "info": "Klik 'Kirim Request' di atas untuk memicu pemanggilan API dan melihat hasilnya di sini."
}</pre>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    // State management
    let currentEndpoint = '';
    const API_BASE = window.location.origin;
    
    // Core document specifications
    const apiSpecs = {
        register: {
            method: 'POST',
            path: '/api/register',
            title: 'Registrasi Pengguna Baru',
            desc: 'Digunakan untuk mendaftarkan akun pengguna baru ke database terpusat via API. Setelah sukses terdaftar, token Sanctum akan otomatis dibuat dan siap digunakan untuk otorisasi.',
            auth: false,
            params: [
                { name: 'name', type: 'string', req: true, desc: 'Nama lengkap calon pengguna.' },
                { name: 'email', type: 'string (email)', req: true, desc: 'Alamat email unik (belum terdaftar).' },
                { name: 'password', type: 'string', req: true, desc: 'Kata sandi minimal 8 karakter.' },
                { name: 'password_confirmation', type: 'string', req: true, desc: 'Konfirmasi kata sandi harus persis sama.' }
            ],
            sampleResponse: {
                "success": true,
                "message": "Registrasi user baru berhasil!",
                "data": {
                    "user": {
                        "name": "Budi Santoso",
                        "email": "budi@example.com",
                        "role": "user",
                        "updated_at": "2026-06-01T14:00:00.000000Z",
                        "created_at": "2026-06-01T14:00:00.000000Z",
                        "id": 15
                    },
                    "token_type": "Bearer",
                    "access_token": "3|qnK5aWbV4c8F..."
                }
            }
        },
        login: {
            method: 'POST',
            path: '/api/login',
            title: 'Login Pengguna',
            desc: 'Autentikasi akun pengguna untuk menghasilkan access token Sanctum baru. Token ini sangat vital untuk dikirimkan di header Authorization pada request endpoint privat.',
            auth: false,
            params: [
                { name: 'email', type: 'string (email)', req: true, desc: 'Alamat email akun terdaftar.' },
                { name: 'password', type: 'string', req: true, desc: 'Kata sandi akun.' }
            ],
            sampleResponse: {
                "success": true,
                "message": "Login berhasil!",
                "data": {
                    "user": {
                        "id": 12,
                        "name": "Jane Doe",
                        "email": "jane@example.com",
                        "role": "user",
                        "created_at": "2026-05-20T08:12:00.000000Z"
                    },
                    "token_type": "Bearer",
                    "access_token": "4|c5b8D90gWb..."
                }
            }
        },
        logout: {
            method: 'POST',
            path: '/api/logout',
            title: 'Logout Otorisasi',
            desc: 'Mencabut (menghapus) access token Sanctum yang sedang aktif digunakan untuk request ini dari sisi server.',
            auth: true,
            params: [],
            sampleResponse: {
                "success": true,
                "message": "Logout berhasil, token telah dicabut!"
            }
        },
        getUser: {
            method: 'GET',
            path: '/api/user',
            title: 'Dapatkan Profil Akun',
            desc: 'Mengambil data detail informasi profil user yang terasosiasi dengan Bearer Token yang dikirimkan.',
            auth: true,
            params: [],
            sampleResponse: {
                "id": 12,
                "name": "Jane Doe",
                "email": "jane@example.com",
                "role": "user",
                "created_at": "2026-05-20T08:12:00.000000Z",
                "updated_at": "2026-05-20T08:12:00.000000Z"
            }
        },
        getPredictions: {
            method: 'GET',
            path: '/api/health-predictions',
            title: 'Daftar Riwayat Prediksi Kesehatan',
            desc: 'Mengambil daftar riwayat hasil kalkulasi prediksi diabetes milik user yang terdaftar dalam session token yang bersangkutan (diurutkan dari yang terbaru).',
            auth: true,
            params: [],
            sampleResponse: {
                "success": true,
                "message": "Berhasil mengambil riwayat prediksi",
                "data": [
                    {
                        "id": 24,
                        "user_id": 12,
                        "bmi": 28.4,
                        "high_bp": 1,
                        "high_chol": 1,
                        "chol_check": 1,
                        "smoker": 0,
                        "stroke": 0,
                        "heart_disease": 0,
                        "phys_activity": 1,
                        "fruits": 1,
                        "veggies": 1,
                        "hvy_alcohol": 0,
                        "any_healthcare": 1,
                        "no_doc_cost": 0,
                        "gen_hlth": 3,
                        "ment_hlth": 2,
                        "phys_hlth": 4,
                        "diff_walk": 0,
                        "sex": "Laki-laki",
                        "age": 45,
                        "education": 5,
                        "income": 6,
                        "probability_percent": 34.6,
                        "prediction_label": "Risiko Sedang Diabetes",
                        "risk_level": "Sedang",
                        "recommendations": ["Batasi makanan tinggi garam & lemak", "Olahraga aerobik minimal 150 menit seminggu"],
                        "created_at": "2026-06-01T09:15:32.000000Z"
                    }
                ]
            }
        },
        storePrediction: {
            method: 'POST',
            path: '/api/health-predictions',
            title: 'Simpan Hasil Prediksi Baru',
            desc: 'Menyimpan riwayat prediksi diabetes baru ke server pusat. Biasanya dipanggil pasca algoritma mobile lokal menyelesaikan analisis atau dikirim untuk komputasi terpusat.',
            auth: true,
            params: [
                { name: 'bmi', type: 'numeric', req: true, desc: 'Body Mass Index pengguna (misal: 25.4)' },
                { name: 'high_bp', type: 'boolean (0/1)', req: true, desc: 'Hipertensi/Tekanan darah tinggi.' },
                { name: 'high_chol', type: 'boolean (0/1)', req: true, desc: 'Kolesterol tinggi.' },
                { name: 'chol_check', type: 'boolean (0/1)', req: true, desc: 'Pengecekan kolesterol dalam 5 tahun terakhir.' },
                { name: 'smoker', type: 'boolean (0/1)', req: true, desc: 'Status perokok aktif.' },
                { name: 'stroke', type: 'boolean (0/1)', req: true, desc: 'Pernah menderita stroke.' },
                { name: 'heart_disease', type: 'boolean (0/1)', req: true, desc: 'Penyakit Jantung Koroner.' },
                { name: 'phys_activity', type: 'boolean (0/1)', req: true, desc: 'Aktivitas fisik dalam 30 hari terakhir.' },
                { name: 'fruits', type: 'boolean (0/1)', req: true, desc: 'Konsumsi buah 1x atau lebih sehari.' },
                { name: 'veggies', type: 'boolean (0/1)', req: true, desc: 'Konsumsi sayur 1x atau lebih sehari.' },
                { name: 'hvy_alcohol', type: 'boolean (0/1)', req: true, desc: 'Konsumsi alkohol berat.' },
                { name: 'any_healthcare', type: 'boolean (0/1)', req: true, desc: 'Memiliki jaminan kesehatan.' },
                { name: 'no_doc_cost', type: 'boolean (0/1)', req: true, desc: 'Kesulitan biaya dokter dalam 12 bulan terakhir.' },
                { name: 'gen_hlth', type: 'integer (1-5)', req: true, desc: 'Kondisi kesehatan umum: 1=Excellent s/d 5=Poor.' },
                { name: 'ment_hlth', type: 'integer (0-30)', req: true, desc: 'Jumlah hari kesehatan mental buruk dalam 30 hari.' },
                { name: 'phys_hlth', type: 'integer (0-30)', req: true, desc: 'Jumlah hari kesehatan fisik buruk dalam 30 hari.' },
                { name: 'diff_walk', type: 'boolean (0/1)', req: true, desc: 'Kesulitan berjalan atau menaiki tangga.' },
                { name: 'sex', type: 'string', req: true, desc: 'Jenis kelamin: Laki-laki atau Perempuan.' },
                { name: 'age', type: 'integer (min 0)', req: true, desc: 'Kategori usia / Umur riil.' },
                { name: 'education', type: 'integer (1-6)', req: true, desc: 'Tingkat pendidikan.' },
                { name: 'income', type: 'integer (1-8)', req: true, desc: 'Tingkat pendapatan bulanan.' },
                { name: 'probability_percent', type: 'numeric (0-100)', req: true, desc: 'Hasil probabilitas diabetes (misal: 68.2).' },
                { name: 'prediction_label', type: 'string', req: true, desc: 'Label klasifikasi (misal: "Risiko Tinggi Diabetes").' },
                { name: 'risk_level', type: 'string', req: true, desc: 'Tingkat risiko: Rendah, Sedang, atau Tinggi.' },
                { name: 'recommendations', type: 'array [string]', req: false, desc: 'Rekomendasi tindakan medis preventif (array format).' }
            ],
            sampleResponse: {
                "success": true,
                "message": "Data prediksi kesehatan berhasil disimpan!",
                "data": {
                    "user_id": 12,
                    "bmi": 26.2,
                    "high_bp": 1,
                    "high_chol": 0,
                    "chol_check": 1,
                    "smoker": 0,
                    "stroke": 0,
                    "heart_disease": 0,
                    "phys_activity": 1,
                    "fruits": 1,
                    "veggies": 1,
                    "hvy_alcohol": 0,
                    "any_healthcare": 1,
                    "no_doc_cost": 0,
                    "gen_hlth": 2,
                    "ment_hlth": 0,
                    "phys_hlth": 2,
                    "diff_walk": 0,
                    "sex": "Perempuan",
                    "age": 32,
                    "education": 6,
                    "income": 7,
                    "probability_percent": 12.8,
                    "prediction_label": "Risiko Rendah Diabetes",
                    "risk_level": "Rendah",
                    "recommendations": ["Teruskan pola hidup aktif", "Pertahankan asupan buah & sayur harian"],
                    "updated_at": "2026-06-01T14:02:15.000000Z",
                    "created_at": "2026-06-01T14:02:15.000000Z",
                    "id": 25
                }
            }
        }
    };

    // Load active token from local storage on mount
    document.addEventListener("DOMContentLoaded", () => {
        const storedToken = localStorage.getItem("sanctum_bearer_token");
        if(storedToken) {
            document.getElementById("activeToken").value = storedToken;
        }
        
        // Auto select first endpoint: register
        switchEndpoint('register');
    });

    // Save token to localStorage whenever it changes manually
    document.getElementById("activeToken").addEventListener("input", (e) => {
        const token = e.target.value.trim();
        if(token) {
            localStorage.setItem("sanctum_bearer_token", token);
        } else {
            localStorage.removeItem("sanctum_bearer_token");
        }
    });

    function clearActiveToken() {
        document.getElementById("activeToken").value = '';
        localStorage.removeItem("sanctum_bearer_token");
        showToast("Success", "Token berhasil dihapus.");
    }

    function showToast(type, msg) {
        // Create custom simple notification banner or update dashboard status
        console.log(`[${type}] ${msg}`);
    }

    // Switch active endpoint and update Docs + Test Form
    function switchEndpoint(key) {
        currentEndpoint = key;
        const spec = apiSpecs[key];
        if(!spec) return;

        // Update active class on buttons
        const allButtons = document.querySelectorAll("#endpointsList button");
        allButtons.forEach(btn => {
            btn.classList.remove("tab-active", "border-indigo-500");
            btn.classList.add("border-slate-800/80");
        });
        
        const activeBtn = document.getElementById(`btn-${key}`);
        if(activeBtn) {
            activeBtn.classList.add("tab-active", "border-indigo-500");
            activeBtn.classList.remove("border-slate-800/80");
        }

        // Render Documentation Panel
        renderDocumentation(key, spec);

        // Render Test Form Panel
        renderTestForm(key, spec);
    }

    function renderDocumentation(key, spec) {
        const docDiv = document.getElementById("docContent");
        
        let paramRows = '';
        if(spec.params.length > 0) {
            paramRows = spec.params.map(p => `
                <tr class="border-b border-slate-800/50 hover:bg-slate-900/10">
                    <td class="py-2.5 px-3 font-mono text-[11px] text-white font-semibold">
                        ${p.name}
                        ${p.req ? '<span class="text-rose-500 font-sans ml-0.5">*</span>' : ''}
                    </td>
                    <td class="py-2.5 px-3 font-mono text-[10px] text-slate-400">${p.type}</td>
                    <td class="py-2.5 px-3 text-[11px] text-slate-300 leading-relaxed">${p.desc}</td>
                </tr>
            `).join('');
        } else {
            paramRows = `
                <tr>
                    <td colspan="3" class="py-4 text-center text-slate-500 text-xs italic">
                        Endpoint ini tidak memerlukan request parameters.
                    </td>
                </tr>
            `;
        }

        const curlCommand = `curl -X ${spec.method} "${API_BASE}${spec.path}" \\
  -H "Accept: application/json" \\
  -H "Content-Type: application/json" \\
  ${spec.auth ? '-H "Authorization: Bearer YOUR_TOKEN_HERE" \\\n  ' : ''}${spec.method === 'POST' && spec.params.length > 0 ? '-d \'{\n    ...JSON_DATA...\n  }\'' : ''}`;

        docDiv.innerHTML = `
            <div class="space-y-6">
                <!-- Title & Meta -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800/60 pb-4">
                    <div>
                        <h2 class="font-outfit text-xl font-bold text-white tracking-wide">${spec.title}</h2>
                        <div class="flex items-center gap-2 mt-1.5 font-mono text-xs text-slate-400">
                            <span class="endpoint-badge ${spec.method === 'GET' ? 'badge-get' : 'badge-post'}">${spec.method}</span>
                            <span class="select-all font-semibold text-slate-300">${spec.path}</span>
                        </div>
                    </div>
                    <div>
                        ${spec.auth ? `
                            <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-lock text-[9px]"></i> Protected API
                            </span>
                        ` : `
                            <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-unlock-keyhole text-[9px]"></i> Public API
                            </span>
                        `}
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Deskripsi</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">${spec.desc}</p>
                </div>

                <!-- Headers Required -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Request Headers</h3>
                    <div class="bg-slate-950 rounded-xl p-3 border border-slate-800 text-[10px] font-mono text-indigo-300 space-y-1">
                        <div>Accept: application/json</div>
                        <div>Content-Type: application/json</div>
                        ${spec.auth ? '<div class="text-emerald-400">Authorization: Bearer &lt;access_token_sanctum&gt;</div>' : ''}
                    </div>
                </div>

                <!-- Parameters Table -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Request Body Parameters</h3>
                    <div class="overflow-x-auto border border-slate-850 rounded-xl bg-slate-950/20">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800/80 bg-slate-900/40 text-slate-400 font-semibold font-outfit">
                                    <th class="py-2.5 px-3">Field</th>
                                    <th class="py-2.5 px-3">Type</th>
                                    <th class="py-2.5 px-3">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/30">
                                ${paramRows}
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Curl Command Example -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Contoh cURL</h3>
                        <button onclick="copyToClipboard('curlCode')" class="text-[10px] text-slate-500 hover:text-white transition duration-150">
                            <i class="fa-regular fa-copy mr-1"></i> Salin cURL
                        </button>
                    </div>
                    <pre class="bg-slate-950 rounded-xl p-4 border border-slate-800 text-[10px] font-mono text-slate-300 overflow-x-auto leading-relaxed select-all" id="curlCode">${curlCommand}</pre>
                </div>

                <!-- Sample JSON Response -->
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Contoh Respons Sukses (JSON)</h3>
                    <pre class="bg-slate-950 rounded-xl p-4 border border-slate-800 text-[10px] font-mono text-emerald-400 overflow-x-auto leading-relaxed max-h-60 select-all">${JSON.stringify(spec.sampleResponse, null, 2)}</pre>
                </div>
            </div>
        `;
    }

    function renderTestForm(key, spec) {
        // Update URL Display inside Console
        const consoleMethod = document.getElementById("consoleMethod");
        consoleMethod.className = `endpoint-badge ${spec.method === 'GET' ? 'badge-get' : 'badge-post'}`;
        consoleMethod.innerText = spec.method;
        
        document.getElementById("consoleUrl").innerText = spec.path;
        
        const formDiv = document.getElementById("testParamsForm");
        const sendBtn = document.getElementById("sendBtn");
        const quickFillBtn = document.getElementById("quickFillBtn");
        
        // Hide/Show Quick Fill button
        if(key === 'storePrediction') {
            quickFillBtn.classList.remove("hidden");
        } else {
            quickFillBtn.classList.add("hidden");
        }
        
        // Reset Response Panel
        document.getElementById("respCode").innerText = "---";
        document.getElementById("respCode").className = "text-slate-400";
        document.getElementById("respTime").innerText = "--- ms";
        document.getElementById("jsonResponse").innerText = `{
  "info": "Klik 'Kirim Request' di atas untuk memicu pemanggilan API dan melihat hasilnya di sini."
}`;

        // Enable button
        sendBtn.disabled = false;
        sendBtn.className = "w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center gap-2 transition duration-150 shadow-lg shadow-indigo-600/15 hover:shadow-indigo-600/30 cursor-pointer";

        if(spec.params.length === 0) {
            formDiv.innerHTML = `
                <div class="text-center py-6 text-slate-500 border border-dashed border-slate-800 rounded-xl">
                    <i class="fa-solid fa-circle-info text-base text-slate-600 mb-1 block"></i>
                    <span>Endpoint ini tidak memerlukan payload request body.</span>
                </div>
            `;
            return;
        }

        let inputsHtml = '';
        if(key === 'storePrediction') {
            // For prediction data, group them to avoid long single column layout
            inputsHtml = `
                <div class="bg-slate-950/40 p-4 border border-slate-850 rounded-xl space-y-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block border-b border-slate-850 pb-1.5"><i class="fa-solid fa-heart-pulse text-indigo-400 mr-1"></i> Data Uji Klinis</span>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">BMI (Massa Tubuh)</label>
                            <input type="number" step="0.1" name="bmi" id="param-bmi" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="25.5">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Gen Health (1-5)</label>
                            <input type="number" name="gen_hlth" id="param-gen_hlth" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="2">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Ment Health (0-30)</label>
                            <input type="number" name="ment_hlth" id="param-ment_hlth" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="0">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Phys Health (0-30)</label>
                            <input type="number" name="phys_hlth" id="param-phys_hlth" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="1">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950/40 p-4 border border-slate-850 rounded-xl space-y-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block border-b border-slate-850 pb-1.5"><i class="fa-solid fa-square-check text-indigo-400 mr-1"></i> Status Penyakit & Kebiasaan</span>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Hipertensi</label>
                            <select name="high_bp" id="param-high_bp" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Kolesterol Tgi</label>
                            <select name="high_chol" id="param-high_chol" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Cek Kolest.</label>
                            <select name="chol_check" id="param-chol_check" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="1" selected>1 (Ya)</option>
                                <option value="0">0 (Tidak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Perokok</label>
                            <select name="smoker" id="param-smoker" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Pernah Stroke</label>
                            <select name="stroke" id="param-stroke" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Sakit Jantung</label>
                            <select name="heart_disease" id="param-heart_disease" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Aktif Olahraga</label>
                            <select name="phys_activity" id="param-phys_activity" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="1" selected>1 (Ya)</option>
                                <option value="0">0 (Tidak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Makan Buah</label>
                            <select name="fruits" id="param-fruits" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="1" selected>1 (Ya)</option>
                                <option value="0">0 (Tidak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Makan Sayur</label>
                            <select name="veggies" id="param-veggies" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="1" selected>1 (Ya)</option>
                                <option value="0">0 (Tidak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Alkohol Berat</label>
                            <select name="hvy_alcohol" id="param-hvy_alcohol" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Jaminan Kes.</label>
                            <select name="any_healthcare" id="param-any_healthcare" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="1" selected>1 (Ya)</option>
                                <option value="0">0 (Tidak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Kendala Biaya</label>
                            <select name="no_doc_cost" id="param-no_doc_cost" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Sulit Jalan</label>
                            <select name="diff_walk" id="param-diff_walk" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="0" selected>0 (Tidak)</option>
                                <option value="1">1 (Ya)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950/40 p-4 border border-slate-850 rounded-xl space-y-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block border-b border-slate-850 pb-1.5"><i class="fa-solid fa-address-card text-indigo-400 mr-1"></i> Profil Demografis</span>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Jenis Kelamin</label>
                            <select name="sex" id="param-sex" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                <option value="Laki-laki" selected>Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Usia (Tahun)</label>
                            <input type="number" name="age" id="param-age" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="40">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Pendidikan (1-6)</label>
                            <input type="number" name="education" id="param-education" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="5">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Pendapatan (1-8)</label>
                            <input type="number" name="income" id="param-income" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="6">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950/40 p-4 border border-slate-850 rounded-xl space-y-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block border-b border-slate-850 pb-1.5"><i class="fa-solid fa-chart-line text-indigo-400 mr-1"></i> Output Klasifikasi ML</span>
                    <div class="grid grid-cols-1 gap-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] text-slate-400 font-semibold mb-1">Probabilitas (%)</label>
                                <input type="number" step="0.1" name="probability_percent" id="param-probability_percent" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" value="12.5">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-400 font-semibold mb-1">Tingkat Risiko</label>
                                <select name="risk_level" id="param-risk_level" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]">
                                    <option value="Rendah" selected>Rendah</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Tinggi">Tinggi</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Label Prediksi</label>
                            <input type="text" name="prediction_label" id="param-prediction_label" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]" value="Risiko Rendah Diabetes">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 font-semibold mb-1">Rekomendasi (Dipisah Koma)</label>
                            <input type="text" name="recommendations" id="param-recommendations" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]" value="Teruskan pola hidup aktif, Batasi konsumsi gula berlebih">
                        </div>
                    </div>
                </div>
            `;
        } else {
            inputsHtml = spec.params.map(p => {
                let inputField = '';
                if(p.name.includes('password')) {
                    inputField = `<input type="password" name="${p.name}" id="param-${p.name}" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]" placeholder="Masukkan ${p.name}">`;
                } else if(p.name === 'email') {
                    // Populate with a helpful placeholder
                    inputField = `<input type="email" name="${p.name}" id="param-${p.name}" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white font-mono text-[11px]" placeholder="nama@email.com" value="admin@admin.com">`;
                } else {
                    let defaultVal = p.name === 'name' ? 'Budi Santoso' : '';
                    if(key === 'login' && p.name === 'password') defaultVal = 'password';
                    inputField = `<input type="text" name="${p.name}" id="param-${p.name}" class="w-full bg-slate-900 border border-slate-800 rounded-lg p-2 text-white text-[11px]" placeholder="Masukkan ${p.name}" value="${defaultVal}">`;
                }
                
                return `
                    <div class="space-y-1">
                        <label class="block font-semibold text-slate-400 text-[10px] flex items-center justify-between">
                            <span>${p.name.toUpperCase()} ${p.req ? '<span class="text-rose-500 font-sans">*</span>' : ''}</span>
                            <span class="text-[9px] text-slate-500 font-normal font-mono">${p.type}</span>
                        </label>
                        ${inputField}
                    </div>
                `;
            }).join('');
        }

        formDiv.innerHTML = inputsHtml;
    }

    // Auto generate prediction values with random but realistic attributes
    function autoGeneratePredictionData() {
        if(currentEndpoint !== 'storePrediction') return;

        const sexOptions = ['Laki-laki', 'Perempuan'];
        const randomSex = sexOptions[Math.floor(Math.random() * sexOptions.length)];
        
        // Random health specs
        const bmi = (20.0 + Math.random() * 15.0).toFixed(1);
        const age = Math.floor(20 + Math.random() * 60);
        const highBP = Math.random() > 0.65 ? '1' : '0';
        const highChol = Math.random() > 0.6 ? '1' : '0';
        const stroke = Math.random() > 0.9 ? '1' : '0';
        const heartDisease = Math.random() > 0.85 ? '1' : '0';
        
        // General Health (worse if high bp, high chol, or high age)
        let genHlth = 2;
        if(highBP === '1' || highChol === '1') genHlth = 3;
        if(stroke === '1' || heartDisease === '1') genHlth = 4;
        
        // Calculate probability
        let prob = 5.0;
        if(highBP === '1') prob += 25.0;
        if(highChol === '1') prob += 20.0;
        if(stroke === '1') prob += 15.0;
        if(heartDisease === '1') prob += 15.0;
        if(parseFloat(bmi) > 28.0) prob += 15.0;
        
        // Bound
        prob = Math.min(98.5, prob + Math.random() * 10);
        prob = parseFloat(prob.toFixed(1));
        
        // Risk level & labels
        let riskLevel = 'Rendah';
        let label = 'Risiko Rendah Diabetes';
        let recs = 'Tetap pertahankan aktivitas olahraga harian, Konsumsi buah dan sayuran teratur';
        
        if(prob >= 30.0 && prob < 60.0) {
            riskLevel = 'Sedang';
            label = 'Risiko Sedang Diabetes';
            recs = 'Kurangi konsumsi karbohidrat olahan & gula, Lakukan olahraga teratur 30 menit sehari, Periksa gula darah berkala';
        } else if(prob >= 60.0) {
            riskLevel = 'Tinggi';
            label = 'Risiko Tinggi Diabetes';
            recs = 'KONSULTASIKAN segera dengan dokter spesialis, Terapkan diet ketat rendah gula, Monitor gula darah puasa mandiri secara rutin';
        }

        // Set inputs
        document.getElementById('param-bmi').value = bmi;
        document.getElementById('param-gen_hlth').value = genHlth;
        document.getElementById('param-ment_hlth').value = Math.floor(Math.random() * 5);
        document.getElementById('param-phys_hlth').value = Math.floor(Math.random() * 5);
        document.getElementById('param-high_bp').value = highBP;
        document.getElementById('param-high_chol').value = highChol;
        document.getElementById('param-chol_check').value = '1';
        document.getElementById('param-smoker').value = Math.random() > 0.5 ? '1' : '0';
        document.getElementById('param-stroke').value = stroke;
        document.getElementById('param-heart_disease').value = heartDisease;
        document.getElementById('param-phys_activity').value = Math.random() > 0.2 ? '1' : '0';
        document.getElementById('param-fruits').value = Math.random() > 0.3 ? '1' : '0';
        document.getElementById('param-veggies').value = Math.random() > 0.2 ? '1' : '0';
        document.getElementById('param-hvy_alcohol').value = '0';
        document.getElementById('param-any_healthcare').value = '1';
        document.getElementById('param-no_doc_cost').value = '0';
        document.getElementById('param-diff_walk').value = stroke === '1' ? '1' : '0';
        document.getElementById('param-sex').value = randomSex;
        document.getElementById('param-age').value = age;
        document.getElementById('param-education').value = Math.floor(4 + Math.random() * 3); // 4-6
        document.getElementById('param-income').value = Math.floor(4 + Math.random() * 5); // 4-8
        document.getElementById('param-probability_percent').value = prob;
        document.getElementById('param-risk_level').value = riskLevel;
        document.getElementById('param-prediction_label').value = label;
        document.getElementById('param-recommendations').value = recs;
        
        // Show success animation on JSON preview
        const responsePanel = document.getElementById("jsonResponse");
        responsePanel.className = "p-4 text-[10px] font-mono text-indigo-400 overflow-auto max-h-[300px] select-all leading-relaxed whitespace-pre-wrap";
        responsePanel.innerText = `{
  "info": "Data uji acak klinis berhasil digenerate di atas! Tekan tombol 'Kirim Request' di bawah untuk mengirim data prediksi ke API backend Laravel."
}`;
    }

    // Trigger API call using javascript Fetch
    async function sendTestRequest() {
        const spec = apiSpecs[currentEndpoint];
        if(!spec) return;

        const sendBtn = document.getElementById("sendBtn");
        const statusSpan = document.getElementById("consoleStatus");
        const respCodeSpan = document.getElementById("respCode");
        const respTimeSpan = document.getElementById("respTime");
        const responsePre = document.getElementById("jsonResponse");

        // UI state to loading
        statusSpan.innerText = 'Memproses...';
        statusSpan.className = 'text-[10px] text-indigo-400 font-mono animate-pulse';
        sendBtn.disabled = true;
        sendBtn.innerText = 'Mengirim...';

        // Gather headers
        const headers = {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        };

        const activeToken = document.getElementById("activeToken").value.trim();
        if(spec.auth) {
            if(!activeToken) {
                // Return immediate error in console
                statusSpan.innerText = 'Error Token';
                statusSpan.className = 'text-[10px] text-rose-500 font-mono';
                respCodeSpan.innerText = "Error";
                respCodeSpan.className = "text-rose-500 font-bold";
                responsePre.innerText = JSON.stringify({
                    "success": false,
                    "message": "Token Sanctum Otorisasi belum diisi! Endpoint terproteksi memerlukan Bearer Token. Silakan jalankan 'Login Pengguna' terlebih dahulu untuk memperoleh token secara otomatis."
                }, null, 2);
                
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fa-solid fa-paper-plane text-xs"></i> <span>Kirim Request</span>';
                return;
            }
            headers['Authorization'] = `Bearer ${activeToken}`;
        }

        // Gather body payload if POST
        let body = null;
        if(spec.method === 'POST') {
            const payload = {};
            
            if(currentEndpoint === 'storePrediction') {
                // Extract structured prediction data
                payload.bmi = parseFloat(document.getElementById('param-bmi').value);
                payload.gen_hlth = parseInt(document.getElementById('param-gen_hlth').value);
                payload.ment_hlth = parseInt(document.getElementById('param-ment_hlth').value);
                payload.phys_hlth = parseInt(document.getElementById('param-phys_hlth').value);
                payload.high_bp = parseInt(document.getElementById('param-high_bp').value) === 1;
                payload.high_chol = parseInt(document.getElementById('param-high_chol').value) === 1;
                payload.chol_check = parseInt(document.getElementById('param-chol_check').value) === 1;
                payload.smoker = parseInt(document.getElementById('param-smoker').value) === 1;
                payload.stroke = parseInt(document.getElementById('param-stroke').value) === 1;
                payload.heart_disease = parseInt(document.getElementById('param-heart_disease').value) === 1;
                payload.phys_activity = parseInt(document.getElementById('param-phys_activity').value) === 1;
                payload.fruits = parseInt(document.getElementById('param-fruits').value) === 1;
                payload.veggies = parseInt(document.getElementById('param-veggies').value) === 1;
                payload.hvy_alcohol = parseInt(document.getElementById('param-hvy_alcohol').value) === 1;
                payload.any_healthcare = parseInt(document.getElementById('param-any_healthcare').value) === 1;
                payload.no_doc_cost = parseInt(document.getElementById('param-no_doc_cost').value) === 1;
                payload.diff_walk = parseInt(document.getElementById('param-diff_walk').value) === 1;
                payload.sex = document.getElementById('param-sex').value;
                payload.age = parseInt(document.getElementById('param-age').value);
                payload.education = parseInt(document.getElementById('param-education').value);
                payload.income = parseInt(document.getElementById('param-income').value);
                payload.probability_percent = parseFloat(document.getElementById('param-probability_percent').value);
                payload.prediction_label = document.getElementById('param-prediction_label').value;
                payload.risk_level = document.getElementById('param-risk_level').value;
                
                // Parse recommendations as array
                const recsString = document.getElementById('param-recommendations').value;
                payload.recommendations = recsString ? recsString.split(',').map(s => s.trim()).filter(Boolean) : [];
            } else {
                // Normal forms
                spec.params.forEach(p => {
                    const el = document.getElementById(`param-${p.name}`);
                    if(el) {
                        payload[p.name] = el.value;
                    }
                });
            }
            body = JSON.stringify(payload);
        }

        const tStart = performance.now();
        
        try {
            const response = await fetch(`${API_BASE}${spec.path}`, {
                method: spec.method,
                headers: headers,
                body: body
            });

            const tEnd = performance.now();
            const duration = Math.round(tEnd - tStart);
            respTimeSpan.innerText = `${duration} ms`;

            const status = response.status;
            respCodeSpan.innerText = status;
            
            // Set status color
            if(status >= 200 && status < 300) {
                respCodeSpan.className = "text-emerald-500 font-bold font-mono";
                statusSpan.innerText = 'Success';
                statusSpan.className = 'text-[10px] text-emerald-500 font-mono';
                responsePre.className = "p-4 text-[10px] font-mono text-emerald-400 overflow-auto max-h-[300px] select-all leading-relaxed whitespace-pre-wrap";
            } else {
                respCodeSpan.className = "text-rose-500 font-bold font-mono";
                statusSpan.innerText = 'Failed';
                statusSpan.className = 'text-[10px] text-rose-500 font-mono';
                responsePre.className = "p-4 text-[10px] font-mono text-rose-400 overflow-auto max-h-[300px] select-all leading-relaxed whitespace-pre-wrap";
            }

            const data = await response.json();
            responsePre.innerText = JSON.stringify(data, null, 2);

            // AUTO-TOKEN CAPTURE: If successful login or register, automatically update and store access token!
            if((currentEndpoint === 'login' || currentEndpoint === 'register') && response.ok && data.success && data.data && data.data.access_token) {
                const capturedToken = data.data.access_token;
                document.getElementById("activeToken").value = capturedToken;
                localStorage.setItem("sanctum_bearer_token", capturedToken);
                showToast("Captured", "Token Sanctum berhasil ditangkap & disimpan otomatis!");
            }
            
            // AUTO-TOKEN REVOKE: If successful logout, automatically remove the token!
            if(currentEndpoint === 'logout' && response.ok && data.success) {
                document.getElementById("activeToken").value = '';
                localStorage.removeItem("sanctum_bearer_token");
                showToast("Revoked", "Token Sanctum dicabut!");
            }

        } catch (err) {
            const tEnd = performance.now();
            const duration = Math.round(tEnd - tStart);
            
            respTimeSpan.innerText = `${duration} ms`;
            statusSpan.innerText = 'Network Error';
            statusSpan.className = 'text-[10px] text-rose-500 font-mono';
            respCodeSpan.innerText = "Error";
            respCodeSpan.className = "text-rose-500 font-bold font-mono";
            responsePre.className = "p-4 text-[10px] font-mono text-rose-400 overflow-auto max-h-[300px] select-all leading-relaxed whitespace-pre-wrap";
            responsePre.innerText = JSON.stringify({
                "success": false,
                "message": "Koneksi jaringan gagal. Pastikan API server Laravel Anda sedang aktif dan melayani request di port ini.",
                "error_details": err.message
            }, null, 2);
        } finally {
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fa-solid fa-paper-plane text-xs"></i> <span>Kirim Request</span>';
        }
    }

    // Clipboard Copy Helper
    function copyToClipboard(elementId) {
        const el = document.getElementById(elementId);
        let text = "";
        
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            text = el.value;
        } else {
            text = el.innerText;
        }
        
        navigator.clipboard.writeText(text).then(() => {
            // Temporary visual feedback
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-indigo-600 text-white font-semibold py-2 px-4 rounded-xl text-xs shadow-xl z-50 transition duration-300';
            toast.innerText = '✓ Berhasil disalin ke clipboard!';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2500);
        }).catch(err => {
            console.error('Gagal menyalin: ', err);
        });
    }
</script>
@endsection
