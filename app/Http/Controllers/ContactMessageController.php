<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subjek' => 'nullable|string|max:150',
            'pesan' => 'required|string|max:2000',
        ], [
            'pesan.required' => 'Pesan wajib diisi.',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'baru';

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan kamu sudah terkirim ke admin dan petugas.');
    }

    public function markRead(ContactMessage $message)
    {
        $message->update([
            'status' => 'dibaca',
            'read_at' => now(),
        ]);

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }
}
