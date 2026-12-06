@extends('layout')

@section('page-title', 'Complaint Record #' . ($incident->blotter_no ?? $incident->id) . ' | Resident View')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-16 selection:bg-[#762333] selection:text-white">

    <div class="max-w-5xl mx-auto pt-8 px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- Top Navigation & Action --}}
        <div class="flex items-center justify-between border-b border-stone-300 pb-4">
            <a href="{{ route('resident.dashboard.index') }}"
               class="text-xs font-bold uppercase tracking-[0.16em] text-stone-600 hover:text-[#762333] transition inline-flex items-center gap-1.5">
                ← Back to Resident Portal
            </a>

            <span class="text-xs text-stone-400 font-mono">
                Filed: {{ optional($incident->created_at)->format('M d, Y') ?? '—' }}
            </span>
        </div>

        {{-- Main Dossier Sheet --}}
        <article class="bg-white border border-stone-300 shadow-sm">

            {{-- Masthead Header --}}
            <div class="px-6 sm:px-8 py-6 border-b border-stone-300 bg-[#FAF8F7]/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#852638]">
                        Barangay Ugac Norte • Resident Complaint Record
                    </p>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5">
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight font-mono text-stone-900">
                            {{ $incident->blotter_no ?? 'RECORD #' . $incident->id }}
                        </h1>
                        <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-widest border
                            @if ($incident->status === 'settled' || $incident->status === 'Settled') bg-emerald-50 text-emerald-900 border-emerald-300
                            @elseif ($incident->status === 'Under Mediation' || $incident->status === 'mediation') bg-blue-50 text-blue-900 border-blue-300
                            @else bg-amber-50 text-amber-900 border-amber-300
                            @endif">
                            {{ $incident->status }}
                        </span>
                    </div>
                </div>

                {{-- Request Purpose Badge --}}
                <div class="text-left md:text-right">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-stone-400 mb-1">Filing Purpose</p>
                    @if(($incident->request_type ?? 'with_summons') === 'blotter_only')
                        <span class="inline-block px-3 py-1 text-xs font-bold uppercase border bg-stone-100 text-stone-800 border-stone-300">
                            📄 Incident Record Only
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-xs font-bold uppercase border bg-amber-50 text-amber-900 border-amber-300">
                            📜 For KP Summons & Hearing
                        </span>
                    @endif
                </div>
            </div>

            {{-- Request Type Context Notice --}}
            @if(($incident->request_type ?? 'with_summons') === 'blotter_only')
                <div class="px-6 sm:px-8 py-3.5 bg-stone-100/80 border-b border-stone-300 text-xs text-stone-700 flex items-center gap-2">
                    <span class="font-bold text-stone-900 uppercase tracking-wider">Note:</span>
                    <span>This entry is recorded for official blotter log purposes only. No formal Katarungang Pambarangay summons has been requested.</span>
                </div>
            @else
                <div class="px-6 sm:px-8 py-3.5 bg-amber-50/70 border-b border-amber-200 text-xs text-amber-950 flex items-center gap-2">
                    <span class="font-bold text-[#762333] uppercase tracking-wider">Notice:</span>
                    <span>This case is submitted for official Katarungang Pambarangay proceedings and summons scheduling.</span>
                </div>
            @endif

            {{-- Incident Details Component --}}
            <div class="px-6 sm:px-8 py-8 border-b border-stone-300">
                <x-case-detail :incident="$incident" />
            </div>

            {{-- Official Remarks & Remarks Section (If available) --}}
            @if (!empty($incident->official_remarks))
                <div class="px-6 sm:px-8 py-6 bg-[#FAF8F7]/50 border-b border-stone-300 space-y-2">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#852638]">
                        Barangay Official Remarks / Action Notes
                    </h2>
                    <div class="bg-white border border-stone-300 p-4 text-xs text-stone-800 leading-relaxed whitespace-pre-line font-mono">
                        {{ $incident->official_remarks }}
                    </div>
                </div>
            @endif

        </article>

    </div>

</div>
@endsection