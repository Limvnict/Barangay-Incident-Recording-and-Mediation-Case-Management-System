@extends('layout')

@section('page-title', 'File Incident / Complaint | Barangay Ugac Norte')

@section('content')
    <div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-6">

            <div
                class="bg-white border border-neutral-300 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-[#852638] text-[10px] font-bold tracking-[0.2em] uppercase">
                        Katarungang Pambarangay Filing
                    </p>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-neutral-900 mt-1">
                        File an Incident / Blotter Report
                    </h1>
                </div>
                <a href="{{ route('resident.dashboard.index') }}"
                    class="border border-neutral-300 hover:bg-stone-100 text-neutral-700 text-xs font-bold uppercase tracking-wider px-4 py-2.5 transition">
                    &larr; Back to Portal
                </a>
            </div>

            <form method="POST" action="{{ route('resident.dashboard.store') }}" id="complaintForm"
                class="bg-white border border-neutral-300 p-6 sm:p-8 shadow-sm space-y-6">
                @csrf

                {{-- Hidden Input para sa Signature Base64 Data --}}
                <input type="hidden" name="signature_data" id="signature_data">

                {{-- STEP 1: FILING PURPOSE --}}
                <div class="space-y-3 pb-6 border-b border-stone-200">
                    <label class="block text-xs uppercase tracking-wider font-bold text-neutral-800">
                        Select Filing Purpose / Action Required <span class="text-[#762333]">*</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label
                            class="relative border border-stone-300 p-4 bg-[#FAF8F7]/50 cursor-pointer hover:border-[#762333] transition block space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase text-neutral-900">1. Incident Record Only</span>
                                <input type="radio" name="request_type" value="blotter_only"
                                    @checked(old('request_type') === 'blotter_only') required class="accent-[#762333]">
                            </div>
                            <p class="text-[11px] text-stone-500">Official blotter logging only. No formal summons
                                scheduled.</p>
                        </label>

                        <label
                            class="relative border border-stone-300 p-4 bg-[#FAF8F7]/50 cursor-pointer hover:border-[#762333] transition block space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase text-neutral-900">2. Request Official KP
                                    Summons</span>
                                <input type="radio" name="request_type" value="with_summons" @checked(old('request_type', 'with_summons') === 'with_summons') required class="accent-[#762333]">
                            </div>
                            <p class="text-[11px] text-stone-500">Request Barangay Officials to issue an official Summons
                                for hearing.</p>
                        </label>
                    </div>
                </div>

                {{-- STEP 2: DETAILS --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase font-bold text-neutral-700 mb-1">Respondent Name *</label>
                        <input type="text" name="respondent_name" value="{{ old('respondent_name') }}" required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs focus:outline-none focus:border-[#762333]">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-bold text-neutral-700 mb-1">Incident Type *</label>
                        <select name="incident_type" required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs focus:outline-none focus:border-[#762333]">
                            <option value="">Select incident type</option>
                            @foreach(\App\Models\Incident::TYPES as $t)
                                <option value="{{ $t }}" @selected(old('incident_type') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-bold text-neutral-700 mb-1">Date of Incident *</label>
                        <input type="date" name="incident_date" value="{{ old('incident_date', now()->format('Y-m-d')) }}"
                            required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs focus:outline-none focus:border-[#762333]">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-bold text-neutral-700 mb-1">Incident Location *</label>
                        <input type="text" name="location" value="{{ old('location') }}" required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs focus:outline-none focus:border-[#762333]">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase font-bold text-neutral-700 mb-1">Narrative / Statement of
                            Facts *</label>
                        <textarea name="narrative" rows="5" required
                            class="w-full bg-stone-50 border border-neutral-300 px-4 py-2.5 text-xs focus:outline-none focus:border-[#762333]">{{ old('narrative') }}</textarea>
                    </div>
                </div>

                {{-- STEP 3: COMPLAINANT DIGITAL SIGNATURE CANVAS --}}
                <div class="pt-4 border-t border-stone-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-bold text-neutral-800">
                                Complainant Digital Signature <span class="text-[#762333]">*</span>
                            </label>
                            <p class="text-[11px] text-stone-500 mt-0.5">
                                Sign inside the box below.
                                <br><strong class="text-[#762333]">Note:</strong> Ensure your signature matches the official
                                signature on your uploaded Government ID.
                            </p>
                        </div>
                        <button type="button" id="clearSignature"
                            class="text-xs text-[#762333] font-bold uppercase hover:underline">
                            Clear Signature
                        </button>
                    </div>

                    <div class="border border-neutral-300 bg-white">
                        <canvas id="signatureCanvas"
                            class="w-full h-40 touch-none bg-stone-50/50 cursor-crosshair"></canvas>
                    </div>
                </div>  

                <div class="flex justify-end gap-3 pt-6 border-t border-stone-200">
                    <button type="submit"
                        class="bg-[#762333] hover:bg-[#551724] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 shadow-sm">
                        Submit Complaint &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('signatureCanvas');
            const ctx = canvas.getContext('2d');
            const hiddenInput = document.getElementById('signature_data');
            const form = document.getElementById('complaintForm');
            let isDrawing = false;
            let hasSigned = false;

            function resizeCanvas() {
                const rect = canvas.getBoundingClientRect();
                canvas.width = rect.width;
                canvas.height = rect.height;
                ctx.strokeStyle = '#1E1719';
                ctx.lineWidth = 2;
                ctx.lineCap = 'round';
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            function getPos(e) {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return { x: clientX - rect.left, y: clientY - rect.top };
            }

            function startDrawing(e) {
                isDrawing = true;
                hasSigned = true;
                const pos = getPos(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
            }

            function draw(e) {
                if (!isDrawing) return;
                e.preventDefault();
                const pos = getPos(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
            }

            function stopDrawing() { isDrawing = false; }

            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseleave', stopDrawing);

            canvas.addEventListener('touchstart', startDrawing);
            canvas.addEventListener('touchmove', draw);
            canvas.addEventListener('touchend', stopDrawing);

            document.getElementById('clearSignature').addEventListener('click', function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hiddenInput.value = '';
                hasSigned = false;
            });

            form.addEventListener('submit', function (e) {
                if (hasSigned) {
                    hiddenInput.value = canvas.toDataURL('image/png');
                }
            });
        });
    </script>
@endsection