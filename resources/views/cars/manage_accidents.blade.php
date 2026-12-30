@extends('layouts.app')

@section('title', 'Manage Incidents: ' . $car->brand)

@section('content')
<div class="container mx-auto p-4 md:p-12">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header Section -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 md:mb-12 gap-6">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-red-50 text-red-700 rounded-full text-[10px] font-black uppercase tracking-widest mb-4">
                    <span class="flex h-2 w-2 rounded-full bg-red-600 animate-pulse"></span>
                    <span>Incident Management</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight tracking-tighter uppercase italic">
                    Report <span class="text-red-600">Accident</span>
                </h1>
                <p class="text-base sm:text-xl text-gray-500 mt-2 font-medium italic">Document vehicle damage for AI maintenance processing.</p>
            </div>
            
            <a href="{{ route('cars.accident_history', $car) }}" class="group inline-flex items-center px-6 py-3 bg-gray-100 text-gray-800 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-gray-200 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Accident History
            </a>
        </header>

        @if (session('success'))
            <div id="status-popup" class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-6 rounded-2xl mb-8 shadow-sm flex justify-between items-center transition-all duration-500" role="alert">
                <div>
                    <p class="font-black uppercase tracking-widest text-[10px] text-emerald-600 mb-1">Success</p>
                    <p class="font-bold tracking-tight">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-stretch">
            
            <!-- Left Side: Vehicle Identity -->
            <div class="w-full lg:w-1/3 flex lg:sticky lg:top-24 self-start">
                <div class="bg-slate-900 p-8 md:p-10 rounded-[2rem] md:rounded-[3rem] shadow-2xl flex flex-col items-center w-full border-4 border-red-500/30">
                    <div class="h-40 w-40 rounded-3xl bg-red-600 flex items-center justify-center border-4 border-white shadow-2xl rotate-3 mb-8 overflow-hidden">
                        @if($car->image_url)
                            <img src="{{ $car->image_url }}" alt="Car" class="w-full h-full object-cover">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        @endif
                    </div>
                    <h2 class="text-2xl font-black text-white tracking-tighter uppercase italic text-center">{{ $car->brand }} {{ $car->model }}</h2>
                    <p class="text-red-400 font-bold mt-1 uppercase tracking-widest text-[10px]">{{ $car->license_plate }}</p>

                    <div class="mt-10 w-full bg-white/5 p-6 rounded-2xl border border-white/10 text-center">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Protocol Note</p>
                        <p class="text-[10px] text-red-200 font-medium leading-relaxed italic">Reporting accidents accurately helps the AI identify structural stress points in safety components.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form & Delete List -->
            <div class="w-full lg:w-2/3 space-y-12">
                
                <!-- Reporting Form -->
                <div class="bg-white p-6 sm:p-10 md:p-12 rounded-3xl md:rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/50">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-10 italic border-b border-gray-100 pb-4">New Incident Log</h3>
                    
                    <form action="{{ route('cars.accident.store', $car) }}" method="POST" class="space-y-8">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="AnD_date" class="block text-[10px] font-black uppercase tracking-widest text-gray-400">Incident Date</label>
                                <input type="date" id="AnD_date" name="AnD_date" class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-red-500 focus:ring-0 transition-all outline-none bg-gray-50 font-bold" required>
                            </div>
                            <div class="space-y-2">
                                <label for="AnD_type" class="block text-[10px] font-black uppercase tracking-widest text-gray-400">Incident Type</label>
                                <select id="AnD_type" name="AnD_type" class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-red-500 focus:ring-0 transition-all outline-none bg-gray-50 font-bold uppercase" required>
                                    <option value="Collision">Collision</option>
                                    <option value="Scratch/Dent">Scratch or Dent</option>
                                    <option value="Flood Damage">Flood Damage</option>
                                    <option value="Vandalism">Vandalism</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <label for="AnD_location" class="block text-[10px] font-black uppercase tracking-widest text-gray-400">Location</label>
                                <input type="text" id="AnD_location" name="AnD_location" class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-red-500 focus:ring-0 transition-all outline-none bg-gray-50 font-bold uppercase" placeholder="e.g. Kuala Lumpur, Federal Highway" required>
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <label for="AnD_description" class="block text-[10px] font-black uppercase tracking-widest text-gray-400">Damage Description</label>
                                <textarea id="AnD_description" name="AnD_description" rows="3" class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-red-500 focus:ring-0 transition-all outline-none bg-gray-50 font-medium" placeholder="Describe the extent of the damage..." required></textarea>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 bg-red-600 text-white rounded-xl font-black text-xs uppercase tracking-[0.2em] hover:bg-red-700 transition-all shadow-lg shadow-red-500/30 active:scale-95">
                            Submit Entry to Ledger
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
    // Auto-hide popup after 5 seconds
    const popup = document.getElementById('status-popup');
    if (popup) {
        setTimeout(() => {
            popup.style.opacity = '0';
            popup.style.transform = 'translateY(-10px)';
            setTimeout(() => popup.remove(), 500);
        }, 5000);
    }
</script>
@endsection