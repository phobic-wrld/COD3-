@extends('layouts.app')

@section('title', 'DRIVER_DOSSIER // EDIT')

@section('content')
<div class="relative min-h-screen py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">

    <!-- Background Grid & Decor -->
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none" 
         style="background-image: linear-gradient(rgba(236, 72, 153, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(236, 72, 153, 0.1) 1px, transparent 1px); background-size: 30px 30px;">
    </div>
    <div class="absolute top-20 left-0 w-72 h-72 bg-purple-600/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-20 right-0 w-72 h-72 bg-cyan-600/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex items-end justify-between border-b border-gray-800 pb-6 mb-12">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 bg-pink-500 rounded-sm animate-pulse"></span>
                    <span class="text-pink-500 font-mono text-xs tracking-[0.2em] uppercase">Secure_Server // Edit_Mode</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black italic tracking-tighter text-white">
                    DRIVER <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">DOSSIER</span>
                </h1>
            </div>
            <div class="hidden md:block text-right">
                <div class="bg-gray-900 border border-gray-700 px-4 py-2 skew-x-[-10deg]">
                    <p class="text-[10px] text-gray-500 font-mono uppercase skew-x-[10deg]">CLEARANCE_LEVEL</p>
                    <p class="text-xl font-bold text-white font-mono skew-x-[10deg]">CLASS A</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- LEFT COL: The ID Card (Photo Upload) -->
            <div class="lg:col-span-1">
                <div class="relative group bg-black/60 border border-gray-700 p-1 hover:border-cyan-500 transition-colors duration-500">
                    
                    <!-- Decorative Corners -->
                    <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-white/20 group-hover:border-cyan-500 transition-colors"></div>
                    <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-white/20 group-hover:border-cyan-500 transition-colors"></div>
                    <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-white/20 group-hover:border-cyan-500 transition-colors"></div>
                    <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-white/20 group-hover:border-cyan-500 transition-colors"></div>

                    <div class="bg-gray-900/90 p-6 relative overflow-hidden text-center">
                        
                        <!-- Holofoil Effect -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-cyan-500/10 via-transparent to-pink-500/10 opacity-50 pointer-events-none"></div>

                        <h3 class="font-mono text-xs text-cyan-500 uppercase tracking-widest mb-6">Visual_Identification</h3>

                        <!-- Profile Image Container -->
                        <div class="relative inline-block w-48 h-48 mx-auto mb-6 group/image">
                            <!-- Scanning Line Animation -->
                            <div class="absolute inset-0 z-20 border-b-2 border-cyan-500/50 animate-scan pointer-events-none hidden group-hover/image:block"></div>
                            
                            <!-- 
                                FIX APPLIED HERE: 
                                1. Checks if photo exists in DB.
                                2. Adds 'storage/' prefix.
                                3. Uses 'onerror' to fallback to UI Avatar if file is 404.
                            -->
                            <img id="profile-preview"
                                 src="{{ $user->profile_photo_url ? asset('storage/' . $user->profile_photo_url) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=000&color=ec4899' }}"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=000&color=ec4899';"
                                 alt="Driver Photo"
                                 class="w-full h-full object-cover grayscale group-hover/image:grayscale-0 transition duration-700 border-2 border-gray-700 group-hover/image:border-cyan-500">
                            
                            <!-- Upload Trigger -->
                            <label for="profile_photo" class="absolute bottom-0 right-0 bg-cyan-600 hover:bg-cyan-500 text-black p-2 cursor-pointer transition-colors shadow-lg clip-path-slant-sm z-30">
                                <svg id="camera-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                
                                <!-- Loading Spinner -->
                                <div id="spinner" class="hidden">
                                    <svg class="animate-spin w-5 h-5 text-black" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                </div>
                            </label>
                        </div>

                        <div class="space-y-1 font-mono">
                            <h2 class="text-2xl font-black text-white italic uppercase">{{ $user->name }}</h2>
                            <p class="text-xs text-gray-500">LIC_NO: {{ strtoupper(substr(md5($user->id), 0, 8)) }}</p>
                            <p class="text-xs text-gray-500">ORIGIN: TERRA</p>
                        </div>

                    </div>
                </div>

                <!-- Fake Stats -->
                <div class="mt-4 grid grid-cols-2 gap-4 font-mono text-xs">
                    <div class="bg-gray-900/50 border border-gray-800 p-3">
                        <p class="text-gray-500 mb-1">REFLEXES</p>
                        <div class="w-full bg-gray-800 h-1.5"><div class="bg-pink-500 h-1.5" style="width: 85%"></div></div>
                    </div>
                    <div class="bg-gray-900/50 border border-gray-800 p-3">
                        <p class="text-gray-500 mb-1">TECH_SKILL</p>
                        <div class="w-full bg-gray-800 h-1.5"><div class="bg-cyan-500 h-1.5" style="width: 92%"></div></div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COL: The Form -->
            <div class="lg:col-span-2">
                <div class="bg-black/40 border border-gray-800 p-8 backdrop-blur-sm relative">
                    
                    <!-- Decorative Header Line -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-pink-500 to-transparent"></div>

                    <h3 class="font-mono text-sm text-pink-500 uppercase tracking-[0.2em] mb-8 border-b border-gray-800 pb-4">
                        Edit_Credentials
                    </h3>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-8">
                        @csrf @method('PATCH')

                        <!-- Hidden File Input for JS to trigger -->
                        <input type="file" id="profile_photo" class="hidden" accept="image/*">

                        <!-- Name Input -->
                        <div class="group relative">
                            <label class="block text-[10px] font-mono text-gray-500 uppercase tracking-widest mb-2 group-focus-within:text-pink-500 transition-colors">
                                Driver_Callsign (Full Name)
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-600 group-focus-within:text-pink-500">></span>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full bg-gray-900/50 border border-gray-700 text-white pl-10 pr-4 py-3 font-mono text-sm focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-all placeholder-gray-600">
                            </div>
                        </div>

                        <!-- Email Input -->
                        <div class="group relative">
                            <label class="block text-[10px] font-mono text-gray-500 uppercase tracking-widest mb-2 group-focus-within:text-cyan-500 transition-colors">
                                Uplink_Address (Email)
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-600 group-focus-within:text-cyan-500">@</span>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full bg-gray-900/50 border border-gray-700 text-white pl-10 pr-4 py-3 font-mono text-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder-gray-600">
                            </div>
                        </div>

                        <!-- Phone Input (Rebranded from MPESA) -->
                        <div class="group relative">
                            <label class="block text-[10px] font-mono text-gray-500 uppercase tracking-widest mb-2 group-focus-within:text-purple-500 transition-colors">
                                Secure_Comms_Line (Mobile)
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-600 group-focus-within:text-purple-500">#</span>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                                       placeholder="+00 000 000 000"
                                       class="w-full bg-gray-900/50 border border-gray-700 text-white pl-10 pr-4 py-3 font-mono text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all placeholder-gray-600">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-6 flex flex-col sm:flex-row gap-4">
                            <button type="submit" class="flex-1 group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-pink-600 font-mono uppercase hover:bg-pink-700 focus:outline-none clip-path-slant-btn">
                                <span class="mr-2">Update_Records</span>
                                <span class="group-hover:translate-x-1 transition-transform">-></span>
                            </button>
                            
                            <a href="{{ route('dashboard') }}" class="flex-1 text-center px-8 py-4 font-bold text-gray-400 border border-gray-700 hover:text-white hover:border-white transition-all duration-200 font-mono uppercase clip-path-slant-btn">
                                Cancel_Op
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Toast Notification -->
<div id="toast" class="fixed bottom-10 right-10 z-50 transform translate-y-20 opacity-0 transition-all duration-500 pointer-events-none">
    <div class="bg-gray-900 border-l-4 border-green-500 text-white px-6 py-4 shadow-[0_0_20px_rgba(0,0,0,0.8)] flex items-center gap-4">
        <div class="bg-green-500/20 p-2 rounded-full">
            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <div class="font-mono text-xs">
            <p class="font-bold text-green-500 uppercase mb-1">System_Message</p>
            <p id="toast-message">Operation Completed Successfully.</p>
        </div>
    </div>
</div>

<!-- Styles & Scripts -->
<style>
    .clip-path-slant-sm { clip-path: polygon(15% 0, 100% 0, 100% 85%, 85% 100%, 0 100%, 0 15%); }
    .clip-path-slant-btn { clip-path: polygon(5% 0, 100% 0, 95% 100%, 0% 100%); }
    
    @keyframes scan {
        0% { top: 0; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }
    .animate-scan { animation: scan 2s linear infinite; }
</style>

<script>
    document.getElementById('profile_photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const preview = document.getElementById('profile-preview');
        const spinner = document.getElementById('spinner');
        const camera = document.getElementById('camera-icon');

        // Show preview instantly
        preview.src = URL.createObjectURL(file);

        // UI State: Uploading
        spinner.classList.remove('hidden');
        camera.classList.add('hidden');

        const formData = new FormData();
        formData.append('profile_photo', file);

        fetch('{{ route('profile.update-photo') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Bust cache with timestamp
                preview.src = data.photo_url + '?t=' + new Date().getTime();
                showToast('VISUAL_ID UPDATED SUCCESSFULLY');
            } else {
                // Fallback handled by onerror in HTML
                showToast('UPLOAD_FAILED: ' + (data.message || 'TRY_AGAIN'));
            }
        })
        .catch(() => {
            showToast('CONNECTION_ERROR: CHECK_NETWORK');
        })
        .finally(() => {
            spinner.classList.add('hidden');
            camera.classList.remove('hidden');
        });
    });

    function showToast(msg) {
        const toast = document.getElementById('toast');
        const msgEl = document.getElementById('toast-message');
        
        msgEl.textContent = msg;
        
        // Show
        toast.classList.remove('translate-y-20', 'opacity-0');
        
        // Hide after 3s
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }

    // Show toast on page load if session status exists
    @if (session('status'))
        setTimeout(() => showToast('{{ session('status') }}'), 500);
    @endif
</script>
@endsection