@extends('layout')

@section('page-title', 'Docket #' . ($incident->blotter_no ?? $incident->id) . ' | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-20 selection:bg-[#762333] selection:text-white">

    <div class="max-w-5xl mx-auto pt-8 px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- Top Navigation & Primary Action --}}
        <div class="flex items-center justify-between gap-4 border-b border-stone-300 pb-4">
            <a href="{{ route('official.dashboard') }}"
               class="text-xs font-bold uppercase tracking-[0.16em] text-stone-600 hover:text-[#762333] transition inline-flex items-center gap-1.5">
                ← Back to Official Ledger
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('official.cases.edit', $incident) }}"
                   class="bg-[#762333] hover:bg-[#551724] text-white px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition shadow-sm">
                    Edit Record
                </a>
            </div>
        </div>

        {{-- Main Legal Docket Sheet --}}
        <article class="bg-white border border-stone-300 shadow-sm">

            {{-- Docket Masthead --}}
            <div class="px-6 sm:px-8 py-6 border-b border-stone-300 bg-[#FAF8F7]/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#852638]">
                        Barangay Ugac Norte • Katarungang Pambarangay
                    </p>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5">
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight font-mono text-stone-900">
                            {{ $incident->blotter_no ?? 'CASE #' . $incident->id }}
                        </h1>
                        <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-widest border
                            @if ($incident->status === 'resolved') bg-emerald-50 text-emerald-900 border-emerald-300
                            @elseif ($incident->status === 'ongoing') bg-amber-50 text-amber-900 border-amber-300
                            @else bg-stone-100 text-stone-800 border-stone-300
                            @endif">
                            {{ $incident->status }}
                        </span>
                    </div>
                </div>

                <div class="text-left md:text-right text-xs text-stone-500 font-mono">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-stone-400">Date Logged</p>
                    <p class="font-bold text-stone-800 mt-0.5">
                        {{ optional($incident->created_at)->format('M d, Y') ?? '—' }}
                    </p>
                </div>
            </div>

            {{-- Request Purpose Banner (Blotter Only vs Summons) --}}
            @if(($incident->request_type ?? 'with_summons') === 'blotter_only')
                <div class="px-6 sm:px-8 py-3.5 bg-stone-100 border-b border-stone-300 text-xs text-stone-800 flex items-center justify-between">
                    <div>
                        <span class="font-bold uppercase tracking-wider text-stone-900">📄 Filing Purpose: Incident Record Only</span>
                        <span class="ml-2 text-stone-600 block sm:inline mt-0.5 sm:mt-0">— Filed by complainant for official logging only. No KP summons requested.</span>
                    </div>
                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase border bg-white border-stone-300 text-stone-700 shrink-0">
                        Record Only
                    </span>
                </div>
            @else
                <div class="px-6 sm:px-8 py-3.5 bg-amber-50/90 border-b border-amber-200 text-xs text-amber-950 flex items-center justify-between">
                    <div>
                        <span class="font-bold uppercase tracking-wider text-[#762333]">📜 Filing Purpose: Official KP Summons & Mediation Requested</span>
                        <span class="ml-2 text-amber-900 block sm:inline mt-0.5 sm:mt-0">— Complainant requests formal hearing schedule and official KP Summons issuance.</span>
                    </div>
                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase border bg-white border-amber-300 text-[#762333] shrink-0">
                        Summons Requested
                    </span>
                </div>
            @endif

            {{-- Dynamic Actions & KP Forms Toolbar --}}
            <div class="px-6 sm:px-8 py-3.5 bg-stone-50 border-b border-stone-300 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-stone-400 mr-1">
                        Actions & Forms:
                    </span>

                    @if(($incident->request_type ?? 'with_summons') === 'blotter_only')
                        <a href="{{ route('official.cases.print', [$incident, 'extract']) }}"
                           target="_blank"
                           class="px-3.5 py-1.5 bg-[#762333] text-white hover:bg-[#551724] font-bold transition shadow-sm">
                            📑 Print Official Blotter Extract
                        </a>
                        <span class="text-[11px] text-stone-400 italic ml-1">
                            (KP Hearing Forms Disabled — Blotter Record Only)
                        </span>
                    @else
                        <a href="{{ route('official.cases.print', [$incident, 'summons']) }}"
                           target="_blank"
                           class="px-3.5 py-1.5 bg-white border border-stone-300 hover:border-[#762333] hover:text-[#762333] font-bold text-stone-800 transition">
                            📄 Summons
                        </a>
                        <a href="{{ route('official.cases.print', [$incident, 'notice']) }}"
                           target="_blank"
                           class="px-3.5 py-1.5 bg-white border border-stone-300 hover:border-[#762333] hover:text-[#762333] font-bold text-stone-800 transition">
                            📜 Hearing Notice
                        </a>
                        <a href="{{ route('official.cases.print', [$incident, 'settlement']) }}"
                           target="_blank"
                           class="px-3.5 py-1.5 bg-white border border-stone-300 hover:border-[#762333] hover:text-[#762333] font-bold text-stone-800 transition">
                            ⚖️ Settlement
                        </a>
                    @endif
                </div>

                <form action="{{ route('official.cases.destroy', $incident) }}"
                      method="POST"
                      onsubmit="return confirm('Permanently delete this case record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-bold text-red-700 hover:text-red-900 border border-red-200 bg-red-50 hover:bg-red-100 px-3 py-1.5 transition">
                        Delete Case
                    </button>
                </form>
            </div>

            {{-- Repeat Respondent Alert --}}
            @if ($others > 0)
                <div class="px-6 sm:px-8 py-3.5 bg-amber-50/90 border-b border-amber-200 text-xs text-amber-950 flex items-center justify-between">
                    <div>
                        <span class="font-bold uppercase tracking-wider text-[#762333]">⚠️ Prior Record Match:</span>
                        <span class="ml-1 font-semibold">{{ $incident->respondent_name }}</span> was also listed as respondent in
                        <span class="font-bold text-[#762333]">{{ $others }} other case(s)</span>.
                    </div>
                </div>
            @endif

            {{-- Case Record Details Component --}}
            <div class="px-6 sm:px-8 py-8 border-b border-stone-300">
                <x-case-detail :incident="$incident" :editable="true" />
            </div>

            {{-- Complainant Identity & Signature Verification Audit Block --}}
            <div class="px-6 sm:px-8 py-6 bg-stone-50 border-b border-stone-300 space-y-4">
                <div class="flex items-center justify-between border-b border-stone-200 pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-stone-800">
                        Complainant Identity & Signature Verification
                    </h3>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 border bg-white border-stone-300 text-stone-700">
                        Official Audit
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Captured Signature --}}
                    <div class="bg-white border border-stone-300 p-4 space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Captured Complainant Signature</p>
                        @if($incident->complainant_signature_path)
                            <div class="h-28 bg-stone-50 border border-stone-200 flex items-center justify-center p-2">
                                <img src="{{ asset('storage/' . $incident->complainant_signature_path) }}" 
                                     alt="Complainant Signature" 
                                     class="max-h-full max-w-full object-contain">
                            </div>
                        @else
                            <div class="h-28 bg-stone-50 border border-dashed border-stone-300 flex items-center justify-center text-xs text-stone-400 italic">
                                No digital signature captured during filing.
                            </div>
                        @endif
                    </div>

                    {{-- Uploaded Government ID --}}
                    <div class="bg-white border border-stone-300 p-4 space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Complainant Valid Government ID</p>
                        @if(optional($incident->user)->government_id_path)
                            <div class="h-28 bg-stone-50 border border-stone-200 flex items-center justify-center p-2">
                                <a href="{{ asset('storage/' . $incident->user->government_id_path) }}" target="_blank" title="Click to open full ID">
                                    <img src="{{ asset('storage/' . $incident->user->government_id_path) }}" 
                                         alt="Complainant Valid ID" 
                                         class="max-h-full max-w-full object-contain hover:opacity-90 transition">
                                </a>
                            </div>
                        @else
                            <div class="h-28 bg-stone-50 border border-dashed border-stone-300 flex items-center justify-center text-xs text-stone-400 italic">
                                No uploaded ID available for comparison.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Official Action Section Header --}}
            <div class="px-6 sm:px-8 py-4 bg-stone-100/70 border-b border-stone-300">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-stone-700">
                    Katarungang Pambarangay Official Actions
                </h2>
            </div>

            {{-- Integrated Actions: Status Update & Mediation Scheduling --}}
            <div class="divide-y divide-stone-300">

                {{-- Section 1: Update Case Progression Status --}}
                <div class="p-6 sm:p-8 bg-white space-y-4">
                    <div class="flex items-center justify-between border-b border-stone-200 pb-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#852638]">Step 1</span>
                            <h3 class="text-sm font-bold uppercase tracking-wider text-stone-900">
                                Case Status Progression
                            </h3>
                        </div>
                        <span class="text-xs text-stone-500 font-mono">Current: <strong>{{ strtoupper($incident->status) }}</strong></span>
                    </div>

                    <form action="{{ route('official.cases.status', $incident) }}" method="POST" class="space-y-4 max-w-2xl">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                            <div class="sm:col-span-2">
                                <x-input-field
                                    label="Select New Status"
                                    name="status"
                                    type="select"
                                    :options="\App\Models\Incident::STATUSES"
                                    :value="$incident->status"
                                />
                            </div>
                            <div>
                                <button type="submit"
                                        class="w-full bg-[#762333] hover:bg-[#551724] text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                                    Update Status
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Section 2: Mediation Hearing Logistics (Only rendered if KP Summons is requested) --}}
                @if(($incident->request_type ?? 'with_summons') === 'with_summons')
                    <div class="p-6 sm:p-8 bg-[#FAF8F7]/50 space-y-4">
                        <div class="border-b border-stone-200 pb-2">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#852638]">Step 2</span>
                            <h3 class="text-sm font-bold uppercase tracking-wider text-stone-900">
                                Schedule Mediation / Arbitration Hearing
                            </h3>
                        </div>

                        <form action="{{ route('official.cases.hearings', $incident) }}" method="POST" class="space-y-4 max-w-3xl">
                            @csrf

                            <div class="bg-white border border-stone-300 p-5 space-y-4">
                                <x-hearing-fields />
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="bg-stone-900 hover:bg-[#762333] text-white px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] transition shadow-sm">
                                    Save Hearing Schedule →
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="p-6 sm:p-8 bg-stone-50 text-stone-600 text-xs">
                        <span class="font-bold uppercase tracking-wider text-stone-800">Note:</span> 
                        This entry is logged for <strong>Incident Record Only</strong>. Mediation scheduling and KP Summons issuance are skipped unless converted.
                    </div>
                @endif

            </div>

        </article>

    </div>

</div>
@endsection