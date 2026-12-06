@extends('layout')

@section('page-title', 'ID Verification Status | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white border border-neutral-200 p-6 shadow-sm space-y-5">
        
        <div class="text-center space-y-1">
            <p class="text-[#852638] text-[9px] font-bold tracking-[0.2em] uppercase">Barangay Ugac Norte BIMS</p>
            <h1 class="text-lg font-bold text-neutral-900">ID Verification Status</h1>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($user)
            @if($user->id_verification_status === 'pending')
                <div class="bg-amber-50 border border-amber-200 p-4 text-center space-y-2">
                    <span class="text-3xl">⏳</span>
                    <h2 class="text-xs font-bold text-amber-900 uppercase">Verification Pending</h2>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Hello <strong>{{ $user->name }}</strong>, your uploaded valid ID is currently under review by the Barangay Official.
                    </p>
                    <p class="text-[11px] text-amber-700">Please check back later once an official approves your account.</p>
                </div>
            @elseif($user->id_verification_status === 'rejected')
                <div class="bg-red-50 border border-red-200 p-4 space-y-2">
                    <div class="flex items-center gap-2 text-red-800">
                        <span class="text-lg">❌</span>
                        <h2 class="text-xs font-bold uppercase">ID Verification Rejected</h2>
                    </div>
                    <p class="text-xs text-red-700">
                        <strong>Reason:</strong> {{ $user->id_remarks ?? 'No specific reason provided.' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('resident.reupload-id') }}" enctype="multipart/form-data" class="space-y-3 pt-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-neutral-700 uppercase mb-1">
                            Upload New Valid ID (JPG, PNG, PDF):
                        </label>
                        <input type="file" name="government_id" required 
                               class="w-full text-xs border border-neutral-300 p-2 bg-stone-50 focus:outline-none">
                    </div>

                    <button type="submit" 
                            class="w-full bg-[#762333] hover:bg-[#551724] text-white text-xs font-bold uppercase py-2 transition shadow-sm">
                        Resubmit ID for Review
                    </button>
                </form>
            @endif
        @else
            <div class="text-center py-4">
                <p class="text-xs text-neutral-500 mb-3">No active user session found. Please log in again.</p>
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#762333] underline">Go to Login</a>
            </div>
        @endif

        <div class="pt-3 border-t border-neutral-200 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-neutral-500 hover:text-neutral-800 underline font-medium">
                    Log Out from Account
                </button>
            </form>
        </div>

    </div>
</div>
@endsection