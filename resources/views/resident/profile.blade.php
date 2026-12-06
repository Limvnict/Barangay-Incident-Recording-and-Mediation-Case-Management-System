@extends('layout')

@section('page-title', 'My Profile | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Page Header --}}
        <div class="bg-white border border-stone-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="block text-[9px] font-bold tracking-[0.2em] text-[#852638] uppercase">
                    Resident Information
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-900">
                    My Account Profile
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    Manage your personal details and official contact information for barangay records.
                </p>
            </div>

            {{-- Government ID Status Badge --}}
            <div class="shrink-0 border-t sm:border-t-0 sm:border-l border-stone-200 pt-3 sm:pt-0 sm:pl-4 text-left sm:text-right">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">
                    Verification Status
                </span>
                <span class="inline-block mt-1 text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 border
                    @if (auth()->user()->id_verification_status === 'approved') bg-emerald-50 text-emerald-800 border-emerald-200
                    @elseif (auth()->user()->id_verification_status === 'rejected') bg-red-50 text-[#762333] border-red-200
                    @else bg-amber-50 text-amber-800 border-amber-200
                    @endif">
                    {{ auth()->user()->id_verification_status ?? 'Pending' }}
                </span>
            </div>
        </div>

        {{-- Success Alert --}}
        @if (session('status') === 'profile-updated' || session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 text-xs font-semibold">
                Your profile information has been successfully updated.
            </div>
        @endif

        {{-- Error Summary Box --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-[#762333] p-4 text-xs">
                <p class="font-bold uppercase tracking-wider mb-2">Please correct the following errors:</p>
                <ul class="list-disc pl-5 space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Profile Form Card --}}
        <form action="{{ route('resident.profile.update') }}" method="POST"
              class="bg-white border border-stone-200 p-6 shadow-sm space-y-6">

            @csrf
            @method('PUT')

            <div class="border-b border-stone-200 pb-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-stone-900">
                    Personal Information
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Ensure your mobile number is active to receive automated SMS notifications regarding your filed cases.
                </p>
            </div>

            <div class="space-y-4">
                {{-- Full Name --}}
                @if(View::exists('components.input-field'))
                    <x-input-field label="Full Name" name="name"
                        :value="old('name', auth()->user()->name)" />

                    <x-input-field label="Mobile Number (Used for SMS)" name="phone"
                        type="tel"
                        :value="old('phone', auth()->user()->phone ?? '')" />

                    <x-input-field label="Barangay Residential Address" name="address"
                        :value="old('address', auth()->user()->address ?? '')" />
                @else
                    {{-- Standard Fallback Fields if custom component is unavailable --}}
                    <div>
                        <label for="name" class="block text-[10px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                            Full Name
                        </label>
                        <input type="text" id="name" name="name" 
                               value="{{ old('name', auth()->user()->name) }}"
                               class="w-full border border-stone-300 bg-stone-50/50 px-3 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#762333] focus:bg-white transition" required>
                    </div>

                    <div>
                        <label for="phone" class="block text-[10px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                            Mobile Number (Used for SMS Notifications)
                        </label>
                        <input type="tel" id="phone" name="phone" 
                               value="{{ old('phone', auth()->user()->phone ?? '') }}"
                               class="w-full border border-stone-300 bg-stone-50/50 px-3 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                    </div>

                    <div>
                        <label for="address" class="block text-[10px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                            Barangay Residential Address
                        </label>
                        <input type="text" id="address" name="address" 
                               value="{{ old('address', auth()->user()->address ?? '') }}"
                               class="w-full border border-stone-300 bg-stone-50/50 px-3 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#762333] focus:bg-white transition">
                    </div>
                @endif
            </div>

            {{-- Form Action Footer --}}
            <div class="pt-5 border-t border-stone-200 flex items-center justify-end">
                <button type="submit"
                        class="bg-[#762333] hover:bg-[#551724] text-white text-xs font-bold uppercase tracking-wider px-6 py-2.5 transition shadow-sm">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</div>
@endsection