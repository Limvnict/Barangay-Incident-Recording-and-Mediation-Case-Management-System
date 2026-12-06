 @extends('layout')

@section('page-title', 'ID Verification Management | Official')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans pb-10">
    <div class="max-w-7xl mx-auto space-y-5 pt-4 px-4 sm:px-6 lg:px-8">

        {{-- Header Banner --}}
        <div class="bg-white border border-neutral-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 border border-[#762333]/20 bg-stone-50 p-1 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/barangay-logo.png') }}" 
                         alt="Barangay Logo" 
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden text-[10px] font-bold text-[#762333]">UGAC</span>
                </div>
                <div>
                    <p class="text-[#852638] text-[9px] font-bold tracking-[0.2em] uppercase">
                        Katarungang Pambarangay Management
                    </p>
                    <h1 class="text-lg font-bold tracking-tight text-neutral-900">
                        Resident ID Verification Requests
                    </h1>
                </div>
            </div>

            <a href="{{ route('official.dashboard') }}" 
               class="border border-neutral-300 bg-white text-neutral-700 hover:bg-stone-50 px-3 py-1.5 text-xs font-bold uppercase transition inline-flex items-center gap-1.5 self-start sm:self-auto">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Alert Notifications --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 text-xs font-medium shadow-sm flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 p-3 text-xs font-medium space-y-1 shadow-sm">
                @foreach($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Main Table Container --}}
        <div class="bg-white border border-neutral-200 shadow-sm overflow-hidden">
            <div class="bg-stone-50 border-b border-stone-200 px-4 py-3 flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">
                    Pending Verification List
                </span>
                <span class="bg-[#762333] text-white text-[10px] px-2 py-0.5 font-bold uppercase">
                    {{ $pendingUsers->total() ?? count($pendingUsers) }} Total Pending
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-stone-50 border-b border-neutral-200 text-neutral-700 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="p-3">Resident Details</th>
                            <th class="p-3">Contact Info</th>
                            <th class="p-3">Uploaded Document</th>
                            <th class="p-3">Action / Decision</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @forelse($pendingUsers as $user)
                            <tr class="hover:bg-stone-50/80 transition">
                                <td class="p-3">
                                    <p class="font-bold text-neutral-900 text-sm">{{ $user->name }}</p>
                                    <p class="text-[10px] text-neutral-500 uppercase tracking-wider">
                                        Status: <span class="text-amber-700 font-bold">Pending Review</span>
                                    </p>
                                </td>
                                <td class="p-3 space-y-0.5">
                                    <p class="text-neutral-800 font-medium">{{ $user->email }}</p>
                                    <p class="text-neutral-500 font-mono">{{ $user->phone }}</p>
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    @if($user->government_id_path)
                                        <a href="{{ asset('storage/' . $user->government_id_path) }}" 
                                           target="_blank" 
                                           class="inline-flex items-center gap-1.5 border border-stone-300 bg-stone-50 hover:bg-stone-100 text-neutral-800 px-3 py-1.5 text-[11px] font-bold uppercase transition">
                                            <span>📄 View Valid ID</span>
                                        </a>
                                    @else
                                        <span class="text-neutral-400 italic">No document uploaded</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                        {{-- Approve Button --}}
                                        <form method="POST" action="{{ route('official.users.approve-id', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to approve {{ $user->name }}\'s account?')"
                                                    class="w-full sm:w-auto bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[10px] uppercase px-3 py-1.5 transition shadow-sm">
                                                ✓ Approve
                                            </button>
                                        </form>

                                        {{-- Reject Form --}}
                                        <form method="POST" action="{{ route('official.users.reject-id', $user) }}" class="flex items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" 
                                                   name="id_remarks" 
                                                   placeholder="Reason for rejection..." 
                                                   required 
                                                   class="border border-neutral-300 bg-stone-50 px-2 py-1 text-[11px] focus:outline-none focus:border-[#762333] w-48">
                                            <button type="submit" 
                                                    onclick="return confirm('Reject {{ $user->name }}\'s verification request?')"
                                                    class="bg-red-700 hover:bg-red-800 text-white font-bold text-[10px] uppercase px-3 py-1.5 transition shadow-sm shrink-0">
                                                ✕ Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-neutral-500">
                                    <p class="text-base font-bold text-neutral-700">No Pending Verifications</p>
                                    <p class="text-xs text-neutral-500 mt-1">All resident ID verification requests have been processed.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($pendingUsers, 'links'))
                <div class="p-3 border-t border-neutral-200 bg-white">
                    {{ $pendingUsers->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection