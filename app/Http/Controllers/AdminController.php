<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $tournaments = Tournament::latest()->get();
        return view('admin.dashboard', compact('tournaments'));
    }

    public function tournaments()
    {
        $tournaments = Tournament::latest()->get();
        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function createTournament()
    {
        return view('admin.tournaments.create');
    }

    public function storeTournament(Request $request)
    {
        $validated = $request->validate([
            'nama_turnamen' => 'required|string|max:255',
            'poster' => 'nullable|image|max:2048',
            'jadwal' => 'required|date',
            'lokasi' => 'required|string',
            'aturan' => 'required|string',
            'hadiah' => 'required|string',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Tournament::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Turnamen berhasil dibuat!');
    }

    public function editTournament(Tournament $tournament)
    {
        return view('admin.tournaments.edit', compact('tournament'));
    }

    public function updateTournament(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'nama_turnamen' => 'required|string|max:255',
            'poster' => 'nullable|image|max:2048',
            'jadwal' => 'required|date',
            'lokasi' => 'required|string',
            'aturan' => 'required|string',
            'hadiah' => 'required|string',
            'status' => 'required|in:aktif,selesai',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $tournament->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Turnamen berhasil diperbarui!');
    }

    public function destroyTournament(Tournament $tournament)
    {
        $tournament->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Turnamen berhasil dihapus!');
    }

    public function participants(Tournament $tournament)
    {
        $teams = Team::where('tournament_id', $tournament->id)->with('members')->latest()->get();
        return view('admin.participants.index', compact('tournament', 'teams'));
    }

    public function verify(Team $team)
    {
        $team->update(['status_verifikasi' => 'diverifikasi']);
        return back()->with('success', 'Tim diverifikasi!');
    }

    public function reject(Request $request, Team $team)
    {
        $validated = $request->validate([
            'alasan_penolakan' => 'required|string',
        ]);

        $team->update([
            'status_verifikasi' => 'ditolak',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with('success', 'Tim ditolak! Peserta dapat memperbaiki data dan mengajukan ulang.');
    }
}