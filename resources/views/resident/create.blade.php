@extends('layout')

@section('page-title', 'File Incident / Complaint | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans py-10 px-4 sm:px-6 lg:px-8 selection:bg-[#762333] selection:text-white">
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Top Header --}}
        <div class="bg-white border border-neutral-300 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[#852638] text-[10px] font-bold tracking-[0.2em] uppercase">
                    Katarungang Pambarangay Filing
                </p>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-neutral-900 mt-1">
                    File an Incident / Blotter Report
                </h1>
                <p class="text-xs text-neutral-500 mt-1">
                    Barangay Ugac Norte Official Incident Ledger
                </p>
            </div>

            <a href="{{ route('resident.dashboard.index') }}"
               class="border border-neutral-300 hover:bg-stone-100 text-neutral-700 text-xs font-bold uppercase tracking-wider px-4 py-2.5 transition self-start sm:self-auto">
                ← Back to Portal
            </a>
        </div>

        {{-- Truthfulness Reminder Notice --}}
        <div class="bg-stone-100 border-l-4 border-[#762333] p-4 text-xs text-neutral-800 shadow-sm">
            <p class="font-bold uppercase tracking-wider text-[#762333]">Important Notice:</p>
            <p class="mt-0.5">
                Please provide truthful, accurate, and complete information. All submitted reports will be officially logged and reviewed by authorized Barangay Ugac Norte officials.
            </p>
        </div>

        {{-- Filing Form --}}
        <form method="POST" action="{{ route('resident.dashboard.store') }}" class="bg-white border border-neutral-300 p-6 sm:p-8 shadow-sm space-y-6">
            @csrf

            {{-- STEP 1: SELECT FILING PURPOSE / REQUEST TYPE --}}
            <div class="space-y-3 pb-6 border-b border-stone-200">
                <label class="block text-xs uppercase tracking-wider font-bold text-neutral-800">
                    Select Filing Purpose / Action Required <span class="text-[#762333]">*</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Option A: Blotter Record Only --}}
                    <label class="relative border border-stone-300 p-4 bg-[#FAF8F7]/50 cursor-pointer hover:border-[#762333] transition block space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-900">1. Incident Record Only</span>
                            <input type="radio" name="request_type" value="blotter_only" 
                                   @checked(old('request_type') === 'blotter_only') required class="accent-[#762333]">
                        </div>
                        <p class="text-[11px] text-stone-500 leading-snug">
                            For official blotter documentation and barangay reference only. No formal summons or mediation hearings will be scheduled.
                        </p>
                    </label>

                    {{-- Option B: Request Summons & Hearing --}}
                    <label class="relative border border-stone-300 p-4 bg-[#FAF8F7]/50 cursor-pointer hover:border-[#762333] transition block space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase text-neutral-900">2. Request Official KP Summons</span>
                            <input type="radio" name="request_type" value="with_summons" 
                                   @checked(old('request_type', 'with_summons') === 'with_summons') required class="accent-[#762333]">
                        </div>
                        <p class="text-[11px] text-stone-500 leading-snug">
                            Request Barangay Officials to issue an official KP Summons and schedule a mediation hearing with the respondent.
                        </p>
                    </label>
                </div>
                @error('request_type')
                    <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- STEP 2: INCIDENT DETAILS --}}
            <div class="space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-widest text-stone-500">
                    Incident Details & Narrative
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Respondent Name --}}
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                            Respondent Name <span class="text-[#762333]">*</span>
                        </label>
                        <input type="text"
                               name="respondent_name"
                               value="{{ old('respondent_name') }}"
                               placeholder="Full name of person complained against"
                               required
                               class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                        @error('respondent_name')
                            <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Incident Type --}}
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                            Incident Type <span class="text-[#762333]">*</span>
                        </label>
                        <select name="incident_type" required
                                class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                            <option value="">Select incident category</option>
                            @foreach(\App\Models\Incident::TYPES as $t)
                                <option value="{{ $t }}" @selected(old('incident_type') === $t)>
                                    {{ $t }}
                                </option>
                            @endforeach
                        </select>
                        @error('incident_type')
                            <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Incident Date --}}
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                            Date of Incident <span class="text-[#762333]">*</span>
                        </label>
                        <input type="date"
                               name="incident_date"
                               value="{{ old('incident_date', now()->format('Y-m-d')) }}"
                               required
                               class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                        @error('incident_date')
                            <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Incident Location --}}
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                            Exact Incident Location <span class="text-[#762333]">*</span>
                        </label>
                        <input type="text"
                               name="location"
                               value="{{ old('location') }}"
                               placeholder="Street, Zone / Purok in Barangay Ugac Norte"
                               required
                               class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                        @error('location')
                            <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Narrative / Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                            Statement of Facts / Narrative <span class="text-[#762333]">*</span>
                        </label>
                        <textarea name="narrative"
                                  rows="6"
                                  placeholder="Describe what happened, including exact time, witnesses, and details..."
                                  required
                                  class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-xs text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">{{ old('narrative') }}</textarea>
                        @error('narrative')
                            <p class="text-red-700 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Submit Action Bar --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-stone-200">
                <a href="{{ route('resident.dashboard.index') }}"
                   class="border border-neutral-300 hover:bg-stone-100 text-neutral-700 text-xs font-bold uppercase tracking-wider px-5 py-3 text-center transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-[#762333] hover:bg-[#551724] text-white text-xs font-bold uppercase tracking-[0.15em] px-6 py-3 transition shadow-sm">
                    Submit Blotter Complaint →
                </button>
            </div>

        </form>
    </div>
</div>
@endsection