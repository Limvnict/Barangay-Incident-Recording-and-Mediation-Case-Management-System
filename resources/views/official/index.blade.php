@extends('layout')

@section('page-title', 'Official Dashboard | Barangay Ugac Norte')

@section('content')

<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-10 selection:bg-[#762333] selection:text-white" x-data="{ activeTab: 'incidents' }">

    <div class="max-w-7xl mx-auto space-y-5 pt-4 px-4 sm:px-6 lg:px-8">

        {{-- Compact Header Banner --}}
        <div class="bg-white border border-neutral-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 border border-[#762333]/20 bg-stone-50 p-1 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/barangay-logo.png') }}" 
                         alt="Barangay Logo" 
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden text-[10px] font-bold text-[#762333]">UGAC</span>
                </div>
                <div>
                    <p class="text-[#852638] text-[9px] font-bold tracking-[0.2em] uppercase">
                        Katarungang Pambarangay Management
                    </p>
                    <h1 class="text-lg font-bold tracking-tight text-neutral-900">
                        Official Dashboard
                    </h1>
                </div>
            </div>

            <div class="bg-stone-50 border border-neutral-200 px-3 py-1.5 self-start sm:self-auto">
                <p class="text-[9px] uppercase font-bold tracking-wider text-neutral-500">Date Today</p>
                <p class="text-xs font-bold text-neutral-800">
                    {{ now()->format('M d, Y') }}
                </p>
            </div>
        </div>

        {{-- Compact Metrics Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white border border-neutral-200 p-3 shadow-sm">
                <p class="text-[9px] font-bold uppercase tracking-widest text-neutral-500">Total Cases</p>
                <h2 class="text-2xl font-bold text-[#762333] mt-0.5">{{ $totalCases }}</h2>
            </div>

            <div class="bg-white border border-neutral-200 p-3 shadow-sm">
                <p class="text-[9px] font-bold uppercase tracking-widest text-neutral-500">Filed This Month</p>
                <h2 class="text-2xl font-bold text-neutral-900 mt-0.5">{{ $thisMonth }}</h2>
            </div>

            <div class="bg-white border border-neutral-200 p-3 shadow-sm">
                <p class="text-[9px] font-bold uppercase tracking-widest text-neutral-500">Filed Today</p>
                <h2 class="text-2xl font-bold text-[#762333] mt-0.5">{{ $todayCases }}</h2>
            </div>

            <div class="bg-white border border-neutral-200 p-3 shadow-sm">
                <p class="text-[9px] font-bold uppercase tracking-widest text-neutral-500">Top Case Type</p>
                <h2 class="text-sm font-bold text-neutral-900 truncate mt-1">
                    {{ $mostCommon->incident_type ?? 'None' }}
                </h2>
            </div>
        </div>

        {{-- Accessible Tab Header Switcher --}}
        <div class="border-b border-neutral-300 flex items-center space-x-2">
            <button @click="activeTab = 'incidents'"
                    :class="activeTab === 'incidents' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'"
                    class="px-4 py-2.5 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none">
                📋 Docket & Incident Records
            </button>
            <button @click="activeTab = 'status_analytics'"
                    :class="activeTab === 'status_analytics' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'"
                    class="px-4 py-2.5 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none">
                📊 Status Analytics
            </button>
            @if(isset($pendingUsers) && $pendingUsers->count() > 0)
                <button @click="activeTab = 'verifications'"
                        :class="activeTab === 'verifications' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'"
                        class="px-4 py-2.5 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none flex items-center gap-1.5">
                    <span>🪪 ID Verifications</span>
                    <span class="bg-[#762333] text-white text-[10px] px-1.5 py-0.2 font-bold rounded-full">
                        {{ $pendingUsers->count() }}
                    </span>
                </button>
            @endif
        </div>

        {{-- TAB 1: INCIDENT RECORDS TABLE --}}
        <div x-show="activeTab === 'incidents'" class="bg-white border border-neutral-200 shadow-sm space-y-0">
            
            {{-- Separate Filing Purpose Quick Filter Bar --}}
            <div class="bg-stone-100/70 border-b border-stone-200 px-3 py-2 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center space-x-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 mr-2">Filter Category:</span>
                    <a href="{{ route('official.dashboard', array_merge(request()->query(), ['request_type' => ''])) }}" 
                       class="px-3 py-1 text-[11px] font-bold uppercase border transition {{ !request('request_type') ? 'bg-[#762333] text-white border-[#762333]' : 'bg-white text-stone-700 border-stone-300 hover:bg-stone-50' }}">
                        All Dockets
                    </a>
                    <a href="{{ route('official.dashboard', array_merge(request()->query(), ['request_type' => 'with_summons'])) }}" 
                       class="px-3 py-1 text-[11px] font-bold uppercase border transition {{ request('request_type') === 'with_summons' ? 'bg-[#762333] text-white border-[#762333]' : 'bg-white text-stone-700 border-stone-300 hover:bg-stone-50' }}">
                        📜 For KP Summons
                    </a>
                    <a href="{{ route('official.dashboard', array_merge(request()->query(), ['request_type' => 'blotter_only'])) }}" 
                       class="px-3 py-1 text-[11px] font-bold uppercase border transition {{ request('request_type') === 'blotter_only' ? 'bg-[#762333] text-white border-[#762333]' : 'bg-white text-stone-700 border-stone-300 hover:bg-stone-50' }}">
                        📄 Incident Record Only
                    </a>
                </div>
            </div>

            {{-- Comprehensive Filter Bar --}}
            <form method="GET" action="{{ route('official.dashboard') }}" class="p-3 bg-stone-50 border-b border-neutral-200">
                @if(request('request_type'))
                    <input type="hidden" name="request_type" value="{{ request('request_type') }}">
                @endif
                <div class="grid grid-cols-1 md:grid-cols-12 gap-2">
                    <div class="md:col-span-6">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search blotter number, complainant, or respondent..."
                               class="w-full border border-neutral-300 bg-white px-3 py-1.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333]">
                    </div>

                    <div class="md:col-span-4">
                        <select name="status"
                                class="w-full border border-neutral-300 bg-white px-3 py-1.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333]">
                            <option value="">All Progression Statuses</option>
                            @foreach(\App\Models\Incident::STATUSES as $s)
                                <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2 flex gap-1">
                        <button type="submit" class="flex-1 bg-[#762333] hover:bg-[#551724] text-white px-3 py-1.5 text-xs font-bold uppercase transition">
                            Filter
                        </button>
                        <a href="{{ route('official.dashboard') }}" class="border border-neutral-300 bg-white text-neutral-600 px-3 py-1.5 text-xs font-bold uppercase hover:bg-stone-100 transition">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto max-h-[500px]">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-stone-50 border-b border-neutral-200 text-neutral-700 uppercase tracking-wider font-bold sticky top-0">
                        <tr>
                            <th class="p-2.5">Blotter No.</th>
                            <th class="p-2.5">Filing Purpose</th>
                            <th class="p-2.5">Complainant</th>
                            <th class="p-2.5">Respondent</th>
                            <th class="p-2.5">Type</th>
                            <th class="p-2.5">Date</th>
                            <th class="p-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @forelse($incidents as $i)
                            <tr class="hover:bg-stone-50/80 transition">
                                <td class="p-2.5 font-mono font-bold">
                                    <a href="{{ route('official.cases.show', $i) }}" class="text-[#762333] hover:underline">
                                        {{ $i->blotter_no }}
                                    </a>
                                </td>

                                {{-- Filing Purpose Badge --}}
                                <td class="p-2.5 whitespace-nowrap">
                                    @if(($i->request_type ?? 'with_summons') === 'blotter_only')
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase border bg-stone-100 text-stone-700 border-stone-300">
                                            📄 Record Only
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase border bg-amber-50 text-amber-900 border-amber-300">
                                            📜 For KP Summons
                                        </span>
                                    @endif
                                </td>

                                <td class="p-2.5 font-medium text-neutral-900">{{ $i->complainant_name }}</td>
                                <td class="p-2.5 text-neutral-700">{{ $i->respondent_name }}</td>
                                <td class="p-2.5 text-neutral-600 uppercase text-[11px]">{{ $i->incident_type }}</td>
                                <td class="p-2.5 text-neutral-500 whitespace-nowrap">{{ $i->incident_date->format('M d, Y') }}</td>
                                <td class="p-2.5 whitespace-nowrap">
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase border
                                        @if ($i->status === 'resolved') bg-emerald-50 text-emerald-800 border-emerald-200
                                        @elseif ($i->status === 'ongoing') bg-blue-50 text-blue-800 border-blue-200
                                        @else bg-amber-50 text-amber-800 border-amber-200
                                        @endif">
                                        {{ $i->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-neutral-500">No incident records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-t border-neutral-200 bg-white">
                {{ $incidents->links() }}
            </div>
        </div>

        {{-- TAB 2: STATUS ANALYTICS --}}
        <div x-show="activeTab === 'status_analytics'" class="bg-white border border-neutral-200 p-5 shadow-sm space-y-4" style="display: none;">
            <h2 class="text-sm font-bold uppercase tracking-wider text-neutral-700 border-b border-neutral-200 pb-2">
                Case Distribution Breakdown
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach(\App\Models\Incident::STATUSES as $s)
                    <a href="{{ route('official.dashboard', ['status' => $s]) }}"
                       class="border border-neutral-200 bg-stone-50 p-3 hover:border-[#762333] transition">
                        <p class="text-[10px] uppercase font-bold text-neutral-500">{{ $s }}</p>
                        <h3 class="text-xl font-bold text-[#762333] mt-1">{{ $counts[$s] ?? 0 }}</h3>
                    </a>
                @endforeach
            </div>

            <div class="pt-3 space-y-3">
                @foreach(\App\Models\Incident::STATUSES as $s)
                    @php
                        $count = $counts[$s] ?? 0;
                        $percentage = $totalCases > 0 ? ($count / $totalCases) * 100 : 0;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs">
                            <span class="font-medium text-neutral-700 uppercase">{{ $s }}</span>
                            <span class="font-bold text-[#762333]">{{ $count }} ({{ round($percentage) }}%)</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1.5 border border-stone-200 overflow-hidden">
                            <div class="bg-[#762333] h-1.5" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 3: VERIFICATION QUEUE --}}
        @if(isset($pendingUsers) && $pendingUsers->count() > 0)
            <div x-show="activeTab === 'verifications'" class="bg-white border border-neutral-200 p-5 shadow-sm space-y-4" style="display: none;">
                <h2 class="text-sm font-bold uppercase tracking-wider text-neutral-700 border-b border-neutral-200 pb-2">
                    Pending Resident Valid IDs
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($pendingUsers as $user)
                        <div class="border border-neutral-200 p-4 bg-stone-50 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-neutral-900">{{ $user->name }}</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ $user->residency_status }}
                                </span>
                            </div>

                            @if($user->government_id_path)
                                <a href="{{ asset('storage/' . $user->government_id_path) }}" target="_blank" 
                                   class="text-xs font-bold text-[#762333] hover:underline block">
                                    📄 View Uploaded Government ID →
                                </a>
                            @endif

                            <div class="flex items-center gap-2 pt-2 border-t border-neutral-200">
                                <form method="POST" action="{{ route('official.users.approve-id', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-[#762333] text-white px-3 py-1.5 text-xs font-bold uppercase hover:bg-[#551724]">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('official.users.reject-id', $user) }}" class="flex-1 flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="id_remarks" required placeholder="Reason for rejection"
                                           class="w-full border border-neutral-300 bg-white px-2 py-1 text-xs focus:outline-none">
                                    <button type="submit" class="border border-[#762333] text-[#762333] px-3 py-1 text-xs font-bold uppercase hover:bg-stone-100">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@endsection