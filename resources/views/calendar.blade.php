@extends('layout')

@section('page-title', 'Hearing Calendar | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Page Header & Metric Card --}}
        <div class="bg-white border border-stone-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="block text-[9px] font-bold tracking-[0.2em] text-[#852638] uppercase">
                    Katarungang Pambarangay Schedule
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-900">
                    Mediation & Hearing Calendar
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    {{ $isOfficial ? 'Monitor and manage all scheduled barangay mediation proceedings.' : 'View official mediation schedules for your active complaints.' }}
                </p>
            </div>

            <div class="bg-[#FAF8F7] border border-stone-200 px-5 py-3 text-left sm:text-right shrink-0">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-500">
                    Total Scheduled
                </span>
                <span class="text-2xl font-bold text-[#762333]">
                    {{ $hearings->count() }}
                </span>
            </div>
        </div>

        {{-- Hearing List Grouped by Day --}}
        @forelse ($hearings->groupBy(fn ($h) => $h->hearing_date->format('l, F d, Y')) as $day => $list)

            <div class="space-y-3">
                {{-- Date Group Header --}}
                <div class="flex items-center justify-between border-b border-stone-300 pb-2 pt-2">
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-4 bg-[#762333]"></div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-900">{{ $day }}</h2>
                    </div>

                    <span class="text-[10px] font-bold uppercase tracking-wider bg-stone-200 text-stone-700 px-2.5 py-0.5 border border-stone-300">
                        {{ $list->count() }} {{ $list->count() === 1 ? 'Hearing Scheduled' : 'Hearings Scheduled' }}
                    </span>
                </div>

                {{-- Hearing Cards --}}
                <div class="space-y-3">
                    @foreach ($list as $hearing)

                        <div class="bg-white border border-stone-200 p-5 shadow-sm hover:border-[#762333]/40 transition">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                                <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                                    {{-- Time & Date Badge --}}
                                    <div class="bg-[#FAF8F7] border border-stone-200 p-3 text-center min-w-32 shrink-0">
                                        <span class="block text-[10px] font-mono font-bold uppercase text-stone-500">
                                            {{ $hearing->hearing_date->format('M d, Y') }}
                                        </span>
                                        <span class="block text-sm font-mono font-bold text-[#762333] mt-0.5">
                                            {{ $hearing->hearing_date->format('h:i A') }}
                                        </span>
                                    </div>

                                    {{-- Hearing Info --}}
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold uppercase tracking-wider text-stone-900">
                                                {{ $hearing->stage }}
                                            </span>
                                            <span class="text-[9px] font-mono font-bold uppercase px-2 py-0.5 bg-amber-50 text-amber-900 border border-amber-200">
                                                Blotter #{{ $hearing->incident->blotter_no }}
                                            </span>
                                        </div>

                                        <p class="text-xs text-stone-700 font-medium">
                                            Complainant: <span class="font-bold text-stone-900">{{ $hearing->incident->complainant_name }}</span>
                                            <span class="text-stone-400 font-normal mx-1">vs.</span>
                                            Respondent: <span class="font-bold text-stone-900">{{ $hearing->incident->respondent_name }}</span>
                                        </p>
                                    </div>

                                </div>

                                {{-- View Docket Action --}}
                                <div class="shrink-0 self-start md:self-center pt-2 md:pt-0">
                                    <a href="{{ $isOfficial ? route('official.cases.show', $hearing->incident) : route('resident.dashboard.show', $hearing->incident) }}"
                                       class="border border-stone-300 bg-white hover:bg-[#762333] text-stone-800 hover:text-white text-xs font-bold uppercase tracking-wider px-4 py-2 transition inline-block shadow-sm">
                                        View Case Docket
                                    </a>
                                </div>

                            </div>
                        </div>

                    @endforeach
                </div>
            </div>

        @empty

            {{-- Empty State --}}
            <div class="bg-white border border-stone-200 p-12 text-center shadow-sm space-y-2">
                <p class="text-sm font-bold text-stone-800 uppercase tracking-wider">No Scheduled Hearings</p>
                <p class="text-xs text-stone-500">
                    There are currently no active mediation hearings on the barangay docket.
                </p>
            </div>

        @endforelse

    </div>
</div>
@endsection