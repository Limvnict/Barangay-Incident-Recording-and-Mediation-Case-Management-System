@extends('layout')

@section('page-title', 'Edit Complaint | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="bg-white border border-stone-200 p-6 shadow-sm">
            <a href="{{ route('official.cases.show', $incident) }}"
               class="inline-block text-xs font-bold uppercase tracking-wider text-[#762333] hover:underline mb-3">
                Back to Case Details
            </a>

            <span class="block text-[9px] font-bold tracking-[0.2em] text-[#852638] uppercase">
                Docket Record Update
            </span>

            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-900 mt-0.5">
                Edit Complaint
            </h1>

            <p class="text-xs font-mono text-stone-500 mt-1">
                Blotter Number: <span class="font-bold text-[#762333]">{{ $incident->blotter_no }}</span>
            </p>
        </div>

        {{-- Form --}}
        <form action="{{ route('official.cases.update', $incident) }}"
              method="POST"
              class="bg-white border border-stone-200 p-6 shadow-sm space-y-6">

            @csrf
            @method('PUT')

            <div class="border-b border-stone-200 pb-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-stone-900">
                    Complaint Information
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Update the information recorded for this incident.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-[#762333] p-4 text-xs">
                    <p class="font-bold uppercase tracking-wider mb-1">Please check the following:</p>
                    <ul class="list-disc pl-5 space-y-1 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <x-input-field label="Complainant" name="complainant_name"
                        :value="old('complainant_name', $incident->complainant_name)" />
                </div>

                <div>
                    <x-input-field label="Respondent" name="respondent_name"
                        :value="old('respondent_name', $incident->respondent_name)" />
                </div>

                <div>
                    <x-input-field label="Respondent's Mobile Number"
                        name="respondent_contact" type="tel"
                        :value="old('respondent_contact', $incident->respondent_contact ?? '')" />
                </div>

                <div>
                    <x-input-field label="Incident Type" name="incident_type"
                        type="select"
                        :options="\App\Models\Incident::TYPES"
                        :value="old('incident_type', $incident->incident_type)" />
                </div>

                <div>
                    <x-input-field label="Date of Incident" name="incident_date"
                        type="date"
                        :value="old('incident_date', $incident->incident_date->format('Y-m-d'))" />
                </div>

                <div>
                    <x-input-field label="Location" name="location"
                        :value="old('location', $incident->location)" />
                </div>

                <div class="md:col-span-2">
                    <x-input-field label="Narrative" name="narrative"
                        type="textarea"
                        :value="old('narrative', $incident->narrative)" />
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-5 border-t border-stone-200">

                <button type="submit"
                    class="bg-[#762333] hover:bg-[#551724] text-white px-6 py-2.5 text-xs font-bold uppercase tracking-wider transition shadow-sm">
                    Save Changes
                </button>

                <a href="{{ route('official.cases.show', $incident) }}"
                    class="text-center border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 px-6 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                    Cancel
                </a>

            </div>
        </form>

    </div>
</div>
@endsection