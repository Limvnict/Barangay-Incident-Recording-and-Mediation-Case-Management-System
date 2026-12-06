<?php

namespace App\Http\Controllers\Official;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('role', 'resident')
            ->where('id_verification_status', 'pending')
            ->latest()
            ->paginate(10);

        // Naka-point sa official/verifications.blade.php
        return view('official.verifications', compact('pendingUsers'));
    }

    public function approveId(User $user)
    {
        $user->update([
            'id_verification_status' => 'approved',
            'id_remarks' => null,
        ]);

        return back()->with('success', "Resident {$user->name}'s ID has been approved.");
    }

    public function rejectId(Request $request, User $user)
    {
        $request->validate([
            'id_remarks' => ['required', 'string', 'max:255'],
        ]);

        $user->update([
            'id_verification_status' => 'rejected',
            'id_remarks' => trim($request->id_remarks),
        ]);

        return back()->with('success', "Resident {$user->name}'s ID has been rejected.");
    }
}