@extends('layout')

@section('page-title', 'Notices | Barangay Ugac Norte')

@section('content')
<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Page Header & Actions --}}
        <div class="bg-white border border-stone-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="block text-[9px] font-bold tracking-[0.2em] text-[#852638] uppercase">
                    System Notifications
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-900">
                Hearing Notices
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    Track activity logs, hearing schedules, and status updates regarding your complaints.
                </p>
            </div>

            @if($notices->whereNull('read_at')->count() > 0)
                <div>
                    <form action="{{ route('resident.notices.read') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="border border-stone-300 bg-white hover:bg-stone-50 text-[#762333] hover:border-[#762333] text-xs font-bold uppercase tracking-wider px-4 py-2 transition shadow-sm">
                            Mark All as Read
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Notices List --}}
        <div class="space-y-3">
            @forelse ($notices as $notice)

                <div class="border transition p-5 shadow-sm flex flex-col sm:flex-row sm:items-start justify-between gap-4
                    {{ $notice->read_at
                        ? 'bg-white border-stone-200'
                        : 'bg-white border-l-4 border-l-[#762333] border-t border-r border-b border-stone-200' }}">

                    <div class="flex-1 min-w-0 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-stone-900 leading-snug">
                                {{ $notice->message }}
                            </span>

                            @if (!$notice->read_at)
                                <span class="text-[9px] font-bold uppercase tracking-wider bg-[#762333] text-white px-2 py-0.5 shrink-0">
                                    Unread
                                </span>
                            @endif
                        </div>

                        <p class="text-[10px] font-mono uppercase tracking-wider text-stone-400">
                            Logged: {{ $notice->created_at->format('M d, Y h:i A') }} ({{ $notice->created_at->diffForHumans() }})
                        </p>
                    </div>

                    @if ($notice->incident_id)
                        <div class="shrink-0 self-start sm:self-center">
                            <a href="{{ route('resident.dashboard.show', $notice->incident_id) }}"
                               class="border border-stone-300 bg-stone-50 hover:bg-[#762333] text-stone-700 hover:text-white text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 transition inline-block">
                                View Case
                            </a>
                        </div>
                    @endif

                </div>

            @empty
                <div class="bg-white border border-stone-200 p-12 text-center space-y-2 shadow-sm">
                    <p class="text-sm font-bold text-stone-800 uppercase tracking-wider">No Docket Notices Available</p>
                    <p class="text-xs text-stone-500">
                        Official updates regarding your filed incident reports and hearings will be displayed here.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($notices->hasPages())
            <div class="pt-2">
                {{ $notices->links() }}
            </div>
        @endif

    </div>
</div>
@endsection