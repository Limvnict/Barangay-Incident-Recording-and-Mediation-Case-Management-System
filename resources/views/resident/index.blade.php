@extends('layout')

@section('page-title', 'Resident Portal | Barangay Ugac Norte')

@section('content')

@php
    $filed = $statusCounts['Filed'] ?? 0;
    $mediation = $statusCounts['Under Mediation'] ?? 0;
    $settled = $statusCounts['Settled'] ?? 0;
    $otherCases = $totalComplaints - $filed - $mediation - $settled;
@endphp

<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-16 selection:bg-[#762333] selection:text-white" x-data="{ activeTab: 'incidents' }">

    <div class="max-w-7xl mx-auto space-y-6 pt-6 px-4 sm:px-6 lg:px-8">

        {{-- Top Banner & Quick Action --}}
        <div class="bg-white border border-stone-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 border border-[#762333]/20 bg-[#FAF8F7] p-1 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/barangay-logo.png') }}" 
                         alt="Barangay Logo" 
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden text-xs font-bold text-[#762333]">UGAC</span>
                </div>
                <div>
                    <span class="text-[#852638] text-[9px] font-bold tracking-[0.2em] uppercase block">
                        Resident Case & Docket Portal
                    </span>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-900 mt-0.5">
                        Welcome, {{ auth()->user()->name }}
                    </h1>
                </div>
            </div>

            <div>
                <a href="{{ route('resident.dashboard.create') }}"
                   class="bg-[#762333] hover:bg-[#551724] text-white px-5 py-3 text-xs font-bold uppercase tracking-wider transition shadow-sm inline-flex items-center gap-2">
                    <span>+ File New Blotter Complaint</span>
                </a>
            </div>
        </div>

        {{-- Government ID Status Bar --}}
        <div class="bg-white border border-stone-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-[10px] uppercase font-bold tracking-wider text-stone-500">ID Verification:</span>
                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 border
                    @if (auth()->user()->id_verification_status === 'approved') bg-emerald-50 text-emerald-800 border-emerald-200
                    @elseif (auth()->user()->id_verification_status === 'rejected') bg-red-50 text-[#762333] border-red-200
                    @else bg-amber-50 text-amber-800 border-amber-200
                    @endif">
                    {{ auth()->user()->id_verification_status ?? 'Pending' }}
                </span>
            </div>
            @if (auth()->user()->id_remarks)
                <p class="text-xs text-[#762333] font-medium italic">
                    Remarks: {{ auth()->user()->id_remarks }}
                </p>
            @endif
        </div>

        {{-- Metrics Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-stone-200 p-4 shadow-sm">
                <span class="text-[10px] font-bold uppercase tracking-widest text-stone-500 block">Total Records</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#762333] mt-1">{{ $totalComplaints }}</h2>
            </div>
            <div class="bg-white border border-stone-200 p-4 shadow-sm">
                <span class="text-[10px] font-bold uppercase tracking-widest text-stone-500 block">Filed / Received</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-amber-700 mt-1">{{ $filed }}</h2>
            </div>
            <div class="bg-white border border-stone-200 p-4 shadow-sm">
                <span class="text-[10px] font-bold uppercase tracking-widest text-stone-500 block">Under Mediation</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-blue-800 mt-1">{{ $mediation }}</h2>
            </div>
            <div class="bg-white border border-stone-200 p-4 shadow-sm">
                <span class="text-[10px] font-bold uppercase tracking-widest text-stone-500 block">Settled</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-emerald-800 mt-1">{{ $settled }}</h2>
            </div>
        </div>

        {{-- Main Navigation Tabs --}}
        <div class="border-b border-stone-300 flex items-center space-x-2 pt-2 overflow-x-auto">
            <button @click="activeTab = 'incidents'"
                    :class="activeTab === 'incidents' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-stone-500 hover:text-stone-800'"
                    class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none whitespace-nowrap">
                Incident Records ({{ $totalComplaints }})
            </button>
            <button @click="activeTab = 'summons'"
                    :class="activeTab === 'summons' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-stone-500 hover:text-stone-800'"
                    class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none flex items-center gap-2 whitespace-nowrap">
                <span>Issued Summons & Mediation</span>
                @if(count($upcomingHearings) > 0)
                    <span class="bg-[#762333] text-white text-[10px] px-2 py-0.5 font-bold">
                        {{ count($upcomingHearings) }}
                    </span>
                @endif
            </button>
            <button @click="activeTab = 'analytics'"
                    :class="activeTab === 'analytics' ? 'border-[#762333] text-[#762333] bg-white font-bold' : 'border-transparent text-stone-500 hover:text-stone-800'"
                    class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider transition focus:outline-none whitespace-nowrap">
                Analytics & Activity
            </button>
        </div>

        {{-- TAB 1: INCIDENTS / BLOTTER COMPLAINTS --}}
        <div x-show="activeTab === 'incidents'" class="bg-white border border-stone-200 p-6 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-stone-200 pb-4">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-stone-900">Filed Incident & Blotter Records</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Record of all incident reports and summons requests you submitted</p>
                </div>

                <form method="GET" action="{{ route('resident.dashboard.index') }}" class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Search blotter number..."
                           class="border border-stone-300 bg-stone-50 px-3 py-1.5 text-xs text-stone-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                    <button type="submit" class="bg-[#762333] hover:bg-[#551724] text-white px-4 py-1.5 text-xs font-bold uppercase tracking-wider transition">
                        Search
                    </button>
                    @if ($search)
                        <a href="{{ route('resident.dashboard.index') }}" class="border border-stone-300 text-stone-600 px-3 py-1.5 text-xs font-bold uppercase tracking-wider hover:bg-stone-100 transition">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            @if ($incidents->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-[#FAF8F7] border-b border-stone-200 text-stone-700 uppercase tracking-wider font-bold">
                            <tr>
                                <th class="p-3">Blotter No.</th>
                                <th class="p-3">Filing Purpose</th>
                                <th class="p-3">Incident Type</th>
                                <th class="p-3">Date Filed</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($incidents as $incident)
                                <tr class="hover:bg-stone-50/80 transition">
                                    <td class="p-3 font-mono font-bold text-[#762333]">{{ $incident->blotter_no }}</td>
                                    
                                    {{-- Request Type Badge --}}
                                    <td class="p-3 whitespace-nowrap">
                                        @if(($incident->request_type ?? 'with_summons') === 'blotter_only')
                                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border bg-stone-100 text-stone-700 border-stone-300">
                                                Record Only
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border bg-amber-50 text-amber-900 border-amber-300">
                                                For KP Summons
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3 text-stone-800 font-medium">{{ $incident->incident_type }}</td>
                                    <td class="p-3 font-mono text-stone-500">{{ $incident->incident_date?->format('M d, Y') ?? '—' }}</td>
                                    <td class="p-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border
                                            @if ($incident->status === 'settled' || $incident->status === 'Settled') bg-emerald-50 text-emerald-800 border-emerald-200
                                            @elseif ($incident->status === 'Under Mediation' || $incident->status === 'mediation') bg-blue-50 text-blue-800 border-blue-200
                                            @else bg-amber-50 text-amber-800 border-amber-200
                                            @endif">
                                            {{ $incident->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-right">
                                        <a href="{{ route('resident.dashboard.show', $incident) }}" class="text-[#762333] font-bold uppercase tracking-wider hover:underline text-[11px]">
                                            View Docket
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pt-3 border-t border-stone-200">
                    {{ $incidents->links() }}
                </div>
            @else
                <div class="text-center py-12 border border-dashed border-stone-200 bg-[#FAF8F7]/50 space-y-1">
                    <p class="text-xs font-bold text-stone-800 uppercase tracking-wider">No Blotter Complaints Found</p>
                    <p class="text-[11px] text-stone-500">Submit a formal report to initiate Katarungang Pambarangay proceedings.</p>
                </div>
            @endif
        </div>

        {{-- TAB 2: SEPARATE SUMMONS & HEARINGS DOCKET --}}
        <div x-show="activeTab === 'summons'" class="bg-white border border-stone-200 p-6 shadow-sm space-y-6" style="display: none;">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-stone-900">Summons Notices & Hearing Schedules</h2>
                <p class="text-xs text-stone-500 mt-0.5">Official Katarungang Pambarangay mediation notices assigned to you</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Upcoming Summons / Hearings --}}
                <div class="border border-stone-200 p-5 space-y-4 bg-[#FAF8F7]/50">
                    <div class="flex items-center justify-between border-b border-stone-200 pb-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-stone-800">
                            Upcoming Mediation Hearings
                        </h3>
                        <a href="{{ route('resident.calendar') }}" class="text-xs text-[#762333] font-bold uppercase tracking-wider hover:underline">
                            Calendar
                        </a>
                    </div>

                    @forelse ($upcomingHearings as $hearing)
                        <div class="bg-white border border-stone-200 p-4 space-y-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="font-mono text-xs font-bold text-[#762333]">
                                        {{ $hearing->incident->blotter_no ?? 'Complaint #' . $hearing->incident_id }}
                                    </span>
                                    <p class="text-xs font-bold text-stone-900 mt-0.5">{{ $hearing->stage }}</p>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-wider font-mono text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5">
                                    {{ \Carbon\Carbon::parse($hearing->hearing_date)->format('M d, Y') }}
                                </span>
                            </div>
                            <p class="text-[11px] text-stone-500 font-mono">
                                Time: <strong>{{ \Carbon\Carbon::parse($hearing->hearing_date)->format('h:i A') }}</strong>
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-stone-500 italic py-6 text-center">No upcoming summons or hearing schedules.</p>
                    @endforelse
                </div>

                {{-- Recent Docket Notices & Updates --}}
                <div class="border border-stone-200 p-5 space-y-4 bg-[#FAF8F7]/50">
                    <div class="flex items-center justify-between border-b border-stone-200 pb-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-stone-800">
                            Recent Docket Notices
                        </h3>
                        <a href="{{ route('resident.notices.index') }}" class="text-xs text-[#762333] font-bold uppercase tracking-wider hover:underline">
                            View All Notices
                        </a>
                    </div>

                    @forelse ($recentNotices as $notice)
                        <div class="bg-white border border-stone-200 p-3.5 space-y-1">
                            <p class="text-xs text-stone-800 font-medium">{{ $notice->message }}</p>
                            <p class="text-[10px] text-stone-400 font-mono uppercase tracking-wider">{{ $notice->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-stone-500 italic py-6 text-center">No recent docket updates available.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TAB 3: ANALYTICS & BREAKDOWN --}}
        <div x-show="activeTab === 'analytics'" class="bg-white border border-stone-200 p-6 shadow-sm space-y-6" style="display: none;">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-stone-900">Complaint Status Analytics</h2>
                <p class="text-xs text-stone-500 mt-0.5">Distribution and historical progress of your filed cases</p>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <div class="border border-stone-200 p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-700 mb-3">Status Breakdown</h3>
                    @if ($totalComplaints > 0)
                        <div class="h-64"><canvas id="statusChart"></canvas></div>
                    @else
                        <p class="text-xs text-stone-400 text-center py-12">No data available.</p>
                    @endif
                </div>

                <div class="border border-stone-200 p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-700 mb-3">Monthly Activity</h3>
                    <div class="h-64"><canvas id="monthlyChart"></canvas></div>
                </div>
            </div>

            {{-- Progress Bars --}}
            <div class="border-t border-stone-200 pt-5 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-700">Case Resolution Progress</h3>
                @if ($totalComplaints > 0)
                    @foreach ([
                        ['Filed', $filed, 'bg-amber-600'],
                        ['Under Mediation', $mediation, 'bg-blue-700'],
                        ['Settled', $settled, 'bg-emerald-700'],
                        ['Other Statuses', $otherCases, 'bg-stone-600']
                    ] as $progress)
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs">
                                <span class="font-medium text-stone-700 uppercase tracking-wider">{{ $progress[0] }}</span>
                                <span class="font-bold text-[#762333]">{{ $progress[1] }} ({{ round(($progress[1] / $totalComplaints) * 100) }}%)</span>
                            </div>
                            <div class="w-full bg-stone-100 h-2 border border-stone-200 overflow-hidden">
                                <div class="{{ $progress[2] }} h-2" style="width: {{ ($progress[1] / $totalComplaints) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const statusLabels = @json($statusLabels);
    const statusData = @json($statusData);
    const monthlyLabels = @json($monthlyLabels);
    const monthlyData = @json($monthlyData);

    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#B45309', '#1D4ED8', '#047857', '#6B21A8', '#475569', '#B91C1C'],
                    borderWidth: 1,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const monthlyCanvas = document.getElementById('monthlyChart');
    if (monthlyCanvas) {
        new Chart(monthlyCanvas, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Complaints',
                    data: monthlyData,
                    backgroundColor: '#762333',
                    borderRadius: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } }
            }
        });
    }
</script>

@endsection