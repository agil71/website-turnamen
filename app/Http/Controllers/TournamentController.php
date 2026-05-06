<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::where('status', 'aktif')->latest()->get();
        return view('tournaments.index', compact('tournaments'));
    }

    public function show(Tournament $tournament)
    {
        return view('tournaments.show', compact('tournament'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_turnamen' => 'required|string|max:255',
            'poster' => 'nullable|image|max:2048',
            'jadwal' => 'required|date',
            'lokasi' => 'required|string',
            'mode' => 'required|string',
            'aturan' => 'required|string',
            'hadiah' => 'required|string',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Tournament::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Turnamen berhasil dibuat!');
    }

    public function update(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'nama_turnamen' => 'required|string|max:255',
            'jadwal' => 'required|date',
            'lokasi' => 'required|string',
            'mode' => 'required|string',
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

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();
        return redirect()->route('admin.tournaments.index')->with('success', 'Turnamen berhasil dihapus!');
    }
}