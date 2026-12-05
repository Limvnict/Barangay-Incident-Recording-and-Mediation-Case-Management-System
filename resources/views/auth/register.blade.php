@extends('layout')

@section('page-title', 'Barangay Ugac Norte | Portal Registration')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center selection:bg-[#762333] selection:text-white">
    <div class="max-w-xl w-full space-y-8 bg-white p-8 sm:p-10 border border-neutral-200 shadow-xl shadow-stone-200/50">
        
        {{-- Header Section --}}
        <div class="text-center space-y-2">
            <div class="flex justify-center">
                <div class="w-14 h-14 border border-[#762333]/20 bg-stone-50 p-1 flex items-center justify-center">
                    <img src="{{ asset('images/barangay-logo.png') }}" 
                         alt="Barangay Logo" 
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden text-xs font-bold text-[#762333]">UGAC</span>
                </div>
            </div>
            
            <p class="text-[#852638] text-[11px] font-bold tracking-[0.25em] uppercase pt-2">
                Republic of the Philippines
            </p>

            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-900">
                Create Account
            </h2>

            <p class="text-xs text-neutral-500 uppercase tracking-widest font-medium">
                Barangay Ugac Norte Incident &amp; Mediation Portal
            </p>
        </div>

        {{-- Validation Errors Display --}}
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-[#762333] p-4 text-xs text-red-800 space-y-1">
                <p class="font-bold">Please correct the following errors:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Start --}}
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Full Name --}}
            <div>
                <label for="name" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                    Full Name <span class="text-[#762333]">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="e.g., Juan De la Cruz"
                       class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
            </div>

            {{-- Residency Status & Phone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="residency_status" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                        Residency Status <span class="text-[#762333]">*</span>
                    </label>
                    <select id="residency_status" name="residency_status" required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                        <option value="resident" {{ old('residency_status') == 'resident' ? 'selected' : '' }}>Resident</option>
                        <option value="non_resident" {{ old('residency_status') == 'non_resident' ? 'selected' : '' }}>Non-Resident Complainant</option>
                    </select>
                </div>

                <div>
                    <label for="phone" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                        Mobile Phone <span class="text-[#762333]">*</span>
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                           placeholder="09171234567"
                           class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                </div>
            </div>

            {{-- Complete Address --}}
            <div>
                <label for="address" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                    Complete Address <span class="text-[#762333]">*</span>
                </label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" required
                       placeholder="House No., Street Name, Zone / Purok"
                       class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
            </div>

            {{-- Valid ID Type Selection --}}
            <div>
                <label for="id_type" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                    Valid Government ID Presented <span class="text-[#762333]">*</span>
                </label>
                <select id="id_type" name="id_type" required
                        class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                    <option value="" disabled {{ old('id_type') ? '' : 'selected' }}>Select Government ID Type</option>
                    <option value="Philippine Identification Card (PhilID / ePhilID)" {{ old('id_type') == 'Philippine Identification Card (PhilID / ePhilID)' ? 'selected' : '' }}>Philippine Identification Card (PhilID / ePhilID)</option>
                    <option value="Barangay Certificate / ID" {{ old('id_type') == 'Barangay Certificate / ID' ? 'selected' : '' }}>Barangay Certificate / ID</option>
                    <option value="Driver's License" {{ old('id_type') == "Driver's License" ? 'selected' : '' }}>Driver's License</option>
                    <option value="Passport" {{ old('id_type') == 'Passport' ? 'selected' : '' }}>Passport</option>
                    <option value="UMID Card" {{ old('id_type') == 'UMID Card' ? 'selected' : '' }}>UMID Card</option>
                    <option value="SSS / GSIS ID" {{ old('id_type') == 'SSS / GSIS ID' ? 'selected' : '' }}>SSS / GSIS ID</option>
                    <option value="Voter's ID / Certificate" {{ old('id_type') == "Voter's ID / Certificate" ? 'selected' : '' }}>Voter's ID / Certificate</option>
                    <option value="PRC ID" {{ old('id_type') == 'PRC ID' ? 'selected' : '' }}>PRC ID</option>
                    <option value="Postal ID" {{ old('id_type') == 'Postal ID' ? 'selected' : '' }}>Postal ID</option>
                    <option value="Senior Citizen / PWD / Solo Parent ID" {{ old('id_type') == 'Senior Citizen / PWD / Solo Parent ID' ? 'selected' : '' }}>Senior Citizen / PWD / Solo Parent ID</option>
                </select>
            </div>

            {{-- File Upload for Valid ID --}}
            <div>
                <label for="government_id" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                    Upload ID Proof (JPG, PNG, PDF - Max 2MB) <span class="text-[#762333]">*</span>
                </label>
                <div class="border border-dashed border-neutral-300 p-4 bg-stone-50 hover:bg-stone-100 transition">
                    <input type="file" id="government_id" name="government_id" accept=".jpg,.jpeg,.png,.pdf" required
                           class="w-full text-xs text-neutral-600 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-[#762333] file:text-white hover:file:bg-[#551724] cursor-pointer">
                </div>
            </div>

            {{-- Email Address --}}
            <div>
                <label for="email" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                    Email Address <span class="text-[#762333]">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       placeholder="juan@example.com"
                       class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
            </div>

            {{-- Password Fields --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                        Password <span class="text-[#762333]">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••"
                           class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs uppercase tracking-wider font-bold text-neutral-700 mb-1">
                        Confirm Password <span class="text-[#762333]">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="••••••••"
                           class="w-full bg-stone-50 border border-neutral-300 px-4 py-3 text-sm text-neutral-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-[#762333] hover:bg-[#551724] text-white py-4 font-bold text-xs uppercase tracking-[0.18em] transition shadow-md">
                    Complete Registration &rarr;
                </button>
            </div>
        </form>

        {{-- Existing Account Link --}}
        <div class="border-t border-neutral-200 pt-6 text-center">
            <p class="text-xs text-neutral-600">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-[#762333] hover:underline">
                    Sign in here
                </a>
            </p>
        </div>

    </div>
</div>
@endsection