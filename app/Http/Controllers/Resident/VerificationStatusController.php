<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationStatusController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        // Kung walang naka-login, pabalikin sa login page
        if (!$user) {
            return redirect()->route('login');
        }

        // Kung Official, ibalik sa official dashboard
        if (method_exists($user, 'isOfficial') && $user->isOfficial()) {
            return redirect()->route('official.dashboard');
        }

        // Kung Approved na ang Resident, papasukin sa resident dashboard
        if ($user->id_verification_status === 'approved') {
            return redirect()->route('resident.dashboard.index');
        }

        return view('auth.verification-status', compact('user'));
    }

    public function reupload(Request $request)
    {
        $request->validate([
            'government_id' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $user = auth()->user();

        if ($user->government_id_path && Storage::disk('public')->exists($user->government_id_path)) {
            Storage::disk('public')->delete($user->government_id_path);
        }

        $path = $request->file('government_id')->store('government_ids', 'public');

        $user->update([
            'government_id_path' => $path,
            'id_verification_status' => 'pending',
            'id_remarks' => null,
        ]);

        return back()->with('success', 'Your new valid ID has been submitted for review. Please wait for official approval.');
    }
}