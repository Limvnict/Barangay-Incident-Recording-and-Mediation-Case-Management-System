@extends('layout')

@section('page-title', 'Blotter Record #' . ($incident->blotter_no ?? $incident->id) . ' | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-20 selection:bg-[#762333] selection:text-white">

    <div class="max-w-5xl mx-auto pt-8 px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- Top Navigation --}}
        <div class="flex items-center justify-between gap-4 border-b border-stone-300 pb-4">
            <a href="{{ route('official.dashboard', ['request_type' => 'blotter_only']) }}"
               class="text-xs font-bold uppercase tracking-[0.16em] text-stone-600 hover:text-[#762333] transition inline-flex items-center gap-1.5">
                ← Back to Blotter Records
            </a>

            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest border bg-stone-100 text-stone-800 border-stone-300">
                📄 Incident Record Only
            </span>
        </div>

        {{-- Blotter Log Sheet --}}
        <article class="bg-white border border-stone-300 shadow-sm">

            {{-- Masthead --}}
            <div class="px-6 sm:px-8 py-6 border-b border-stone-300 bg-[#FAF8F7]/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#852638]">
                        Barangay Ugac Norte • Official Blotter Registry
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight font-mono text-stone-900 mt-1">
                        {{ $incident->blotter_no ?? 'BLT #' . $incident->id }}
                    </h1>
                </div>

                <div class="text-left md:text-right text-xs text-stone-500 font-mono">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-stone-400">Date Logged</p>
                    <p class="font-bold text-stone-800 mt-0.5">
                        {{ optional($incident->created_at)->format('M d, Y') ?? '—' }}
                    </p>
                </div>
            </div>

            {{-- Record-Only Notice --}}
            <div class="px-6 sm:px-8 py-3.5 bg-stone-100 border-b border-stone-300 text-xs text-stone-800 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="font-bold uppercase tracking-wider text-stone-900">🔒 Record-Only Entry:</span>
                    <span class="ml-1 text-stone-600">
                        Logged for official blotter record only. No KP summons, hearing schedule, or case progression update applies.
                    </span>
                </div>

                <form action="{{ route('official.cases.destroy', $incident) }}"
                      method="POST"
                      onsubmit="return confirm('Permanently delete this blotter record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-bold text-red-700 hover:text-red-900 border border-red-200 bg-red-50 hover:bg-red-100 px-3 py-1.5 transition">
                        Delete Record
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

            {{-- Case Record Details --}}
            <div class="px-6 sm:px-8 py-8 border-b border-stone-300">
                <x-case-detail :incident="$incident" :editable="false" />
            </div>

            {{-- Complainant Signature vs. Valid ID Audit --}}
            <div class="px-6 sm:px-8 py-6 bg-stone-50 space-y-4">
                <div class="flex items-center justify-between border-b border-stone-200 pb-2">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-stone-800">
                        Complainant Signature & Valid ID Audit
                    </h2>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 border bg-white border-stone-300 text-stone-700">
                        Record Verification
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                                No digital signature captured.
                            </div>
                        @endif
                    </div>

                    <div class="bg-white border border-stone-300 p-4 space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Complainant Valid Government ID</p>
                        @if(optional($incident->user)->government_id_path)
                            <div class="h-28 bg-stone-50 border border-stone-200 flex items-center justify-center p-2">
                                <a href="{{ asset('storage/' . $incident->user->government_id_path) }}" target="_blank" title="Open full ID">
                                    <img src="{{ asset('storage/' . $incident->user->government_id_path) }}"
                                         alt="Complainant Valid ID"
                                         class="max-h-full max-w-full object-contain hover:opacity-90 transition">
                                </a>
                            </div>
                        @else
                            <div class="h-28 bg-stone-50 border border-dashed border-stone-300 flex items-center justify-center text-xs text-stone-400 italic">
                                No uploaded ID available.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </article>

    </div>

</div>
@endsection