@extends('layouts.app')

@section('title', 'How AutoMate AI Works')

@section('content')
<div class="container mx-auto p-4 md:p-12">
    <div class="max-w-7xl mx-auto space-y-12">

        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-[10px] font-black uppercase tracking-widest mb-4">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-600 animate-pulse"></span>
                    <span>Multi-Output Decision Tree Architecture</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight tracking-tighter uppercase italic">
                    How AutoMate <span class="text-indigo-600">AI Works</span>
                </h1>
                <p class="text-base sm:text-xl text-gray-500 mt-2 font-medium max-w-3xl">
                    Inside our 19-feature hybrid diagnostic pipeline combining structured vehicle telemetry, natural-language symptom extraction, and three specialist Decision Tree classifiers.
                </p>
            </div>

            @auth
                <a href="{{ route('ai.index') }}" class="w-full sm:w-auto justify-center inline-flex items-center px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-500/30">
                    Run AI Health Check
                </a>
            @else
                <form action="{{ route('login.demo') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto justify-center inline-flex items-center space-x-2 px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-500/30 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Test Live AI Demo</span>
                    </button>
                </form>
            @endauth
        </header>

        <!-- Key Pipeline Metrics Banner -->
        <div class="bg-slate-900 p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] shadow-2xl border-4 border-indigo-500/30 text-white">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 text-center">
                <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                    <p class="text-3xl sm:text-4xl font-black text-indigo-400 italic tracking-tighter">17,710</p>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mt-2">Merged Service Records</p>
                </div>
                <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                    <p class="text-3xl sm:text-4xl font-black text-emerald-400 italic tracking-tighter">19</p>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mt-2">Input Telemetry + NLP Features</p>
                </div>
                <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                    <p class="text-3xl sm:text-4xl font-black text-white italic tracking-tighter">3 Trees</p>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mt-2">Specialist ML Classifiers</p>
                </div>
                <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                    <p class="text-3xl sm:text-4xl font-black text-amber-400 italic tracking-tighter">14</p>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mt-2">Predicted Maintenance Targets</p>
                </div>
            </div>
        </div>

        <!-- 3-Step End-to-End Inference Flow -->
        <div>
            <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6 italic">End-to-End Microservice Pipeline</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50 border-b-4 border-b-indigo-500">
                    <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-black italic mb-4">STEP 01</span>
                    <h3 class="text-xl font-black text-gray-900 uppercase italic tracking-tight">13-Point Vehicle Telemetry</h3>
                    <p class="text-sm text-gray-500 mt-3 leading-relaxed font-medium">
                        Laravel aggregates stored garage data across <code class="text-indigo-600 font-bold">cars</code>, <code class="text-indigo-600 font-bold">engine_conditions</code>, <code class="text-indigo-600 font-bold">brake_conditions</code>, and <code class="text-indigo-600 font-bold">tyre_conditions</code> (mileage, age, displacement, tread, brake response, warning lamps).
                    </p>
                </div>
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50 border-b-4 border-b-purple-500">
                    <span class="inline-block px-3 py-1 bg-purple-50 text-purple-600 rounded-lg text-xs font-black italic mb-4">STEP 02</span>
                    <h3 class="text-xl font-black text-gray-900 uppercase italic tracking-tight">FastAPI NLP Extraction</h3>
                    <p class="text-sm text-gray-500 mt-3 leading-relaxed font-medium">
                        Our Python <code class="text-purple-600 font-bold">FastAPI</code> microservice parses free-text driver complaints into 6 binary symptom flags (A/C warmth, engine noise, oil leakage, suspension knock, steering vibration, washer fault).
                    </p>
                </div>
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50 border-b-4 border-b-emerald-500">
                    <span class="inline-block px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-black italic mb-4">STEP 03</span>
                    <h3 class="text-xl font-black text-gray-900 uppercase italic tracking-tight">Specialist Tree Ensemble</h3>
                    <p class="text-sm text-gray-500 mt-3 leading-relaxed font-medium">
                        Three <code class="text-emerald-600 font-bold">scikit-learn</code> multi-output Decision Trees evaluate the 19-feature vector simultaneously and map active predictions into an itemized MYR (RM) service roadmap.
                    </p>
                </div>
            </div>
        </div>

        <!-- The 3 Specialist Models Breakdown -->
        <div>
            <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6 italic">Specialist Model Benchmarks (30% Hold-Out Evaluation)</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Scheduler Tree -->
                <div class="bg-slate-50 p-6 sm:p-8 rounded-3xl md:rounded-[2.5rem] border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xs font-black uppercase tracking-widest text-indigo-600">Model 01</span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-widest">99.77% Accuracy</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 uppercase italic tracking-tighter">Scheduler Tree</h3>
                        <p class="text-xs text-gray-500 font-medium mt-2">Max Depth: 2 &bull; 4 Leaf Nodes &bull; 2 Outputs</p>
                        <ul class="mt-6 space-y-2 text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <li class="flex items-center space-x-2"><span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span><span>Engine Oil Service</span></li>
                            <li class="flex items-center space-x-2"><span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span><span>Oil Filter Replacement</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Wear & Tear Tree -->
                <div class="bg-slate-50 p-6 sm:p-8 rounded-3xl md:rounded-[2.5rem] border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xs font-black uppercase tracking-widest text-indigo-600">Model 02</span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-widest">98.73% Accuracy</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 uppercase italic tracking-tighter">Wear &amp; Tear Tree</h3>
                        <p class="text-xs text-gray-500 font-medium mt-2">Max Depth: 12 &bull; 56 Leaf Nodes &bull; 2 Outputs</p>
                        <ul class="mt-6 space-y-2 text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <li class="flex items-center space-x-2"><span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span><span>Brake Pad Replacement</span></li>
                            <li class="flex items-center space-x-2"><span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span><span>Tyre Replacement</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Doctor Tree -->
                <div class="bg-slate-50 p-6 sm:p-8 rounded-3xl md:rounded-[2.5rem] border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xs font-black uppercase tracking-widest text-indigo-600">Model 03</span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-widest">99.83% Accuracy</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 uppercase italic tracking-tighter">Doctor Diagnostic Tree</h3>
                        <p class="text-xs text-gray-500 font-medium mt-2">Max Depth: 12 &bull; 21 Leaf Nodes &bull; 10 Outputs</p>
                        <div class="mt-6 grid grid-cols-2 gap-2 text-[11px] font-bold text-gray-700 uppercase tracking-wider">
                            <span>&bull; Battery</span>
                            <span>&bull; Trans. Fluid</span>
                            <span>&bull; A/C Gas Topup</span>
                            <span>&bull; Timing Belt</span>
                            <span>&bull; A/C Drive Belt</span>
                            <span>&bull; Alternator Belt</span>
                            <span>&bull; Engine Oil Cap</span>
                            <span>&bull; Lower Arm</span>
                            <span>&bull; Stabilizer Link</span>
                            <span>&bull; Washer Motor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exported Decision Tree Visualizations -->
        <div class="space-y-8">
            <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] italic">Trained Decision Tree Split Visualizations</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-4 sm:p-6 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-800 mb-4 italic">01. Scheduler Tree Split Logic</p>
                    <a href="{{ asset('images/ai/decision_tree_logic.png') }}" target="_blank" class="block overflow-hidden rounded-2xl border border-gray-100 hover:opacity-95 transition-opacity">
                        <img src="{{ asset('images/ai/decision_tree_logic.png') }}" alt="Scheduler Decision Tree Logic" loading="lazy" decoding="async" class="w-full h-auto">
                    </a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-800 mb-4 italic">02. Doctor Diagnostic Tree Split Logic</p>
                    <a href="{{ asset('images/ai/doctor_logic.png') }}" target="_blank" class="block overflow-hidden rounded-2xl border border-gray-100 hover:opacity-95 transition-opacity">
                        <img src="{{ asset('images/ai/doctor_logic.png') }}" alt="Doctor Decision Tree Logic" loading="lazy" decoding="async" class="w-full h-auto">
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
