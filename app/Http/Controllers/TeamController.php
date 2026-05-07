<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function create(Tournament $tournament)
    {
        return view('teams.create', compact('tournament'));
    }

    public function store(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'nama_tim' => 'required|string|max:255',
            'no_wa_kapten' => 'required|string|max:20',
            'bukti_pembayaran' => 'required|image|max:2048',
            'kapten_nama' => 'required|string|max:255',
            'kapten_id' => 'required|string|max:50',
            'anggota1_nama' => 'required|string|max:255',
            'anggota1_id' => 'required|string|max:50',
            'anggota2_nama' => 'required|string|max:255',
            'anggota2_id' => 'required|string|max:50',
            'anggota3_nama' => 'required|string|max:255',
            'anggota3_id' => 'required|string|max:50',
        ]);

        $exists = Team::where('tournament_id', $tournament->id)
            ->where('nama_tim', $validated['nama_tim'])
            ->where('no_wa_kapten', $validated['no_wa_kapten'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Tim dengan nama dan nomor WA ini sudah terdaftar di tournaments ini.')->withInput();
        }

        $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        $team = Team::create([
            'tournament_id' => $tournament->id,
            'nama_tim' => $validated['nama_tim'],
            'no_wa_kapten' => $validated['no_wa_kapten'],
            'bukti_pembayaran' => $buktiPath,
            'status_verifikasi' => 'menunggu',
        ]);

        TeamMember::create([
            'team_id' => $team->id,
            'nama_pemain' => $validated['kapten_nama'],
            'id_free_fire' => $validated['kapten_id'],
            'posisi' => 'kapten',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            TeamMember::create([
                'team_id' => $team->id,
                'nama_pemain' => $validated["anggota{$i}_nama"],
                'id_free_fire' => $validated["anggota{$i}_id"],
                'posisi' => 'anggota',
            ]);
        }

        return redirect()->route('status')->with('success', 'Pendaftaran berhasil! Silahkan cek status secara berkala untuk melihat verifikasi tim Anda.');
    }

    public function status()
    {
        return view('teams.status');
    }

    public function checkStatus(Request $request)
    {
        $teams = Team::where('nama_tim', $request->nama_tim)
            ->where('no_wa_kapten', $request->no_wa_kapten)
            ->with('tournament')
            ->get();

        if ($teams->isEmpty()) {
            return back()->with('error', 'Tim tidak ditemukan. Kemungkinan pendaftaran ditolak atau sudah dihapus. Silakan hubungi admin atau daftar ulang.');
        }

        return view('teams.check', compact('teams'));
    }

    public function edit(Team $team)
    {
        $team->load('members', 'tournament');
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'nama_tim' => 'required|string|max:255',
            'no_wa_kapten' => 'required|string|max:20',
            'bukti_pembayaran' => 'nullable|image|max:2048',
            'kapten_nama' => 'required|string|max:255',
            'kapten_id' => 'required|string|max:50',
            'anggota1_nama' => 'required|string|max:255',
            'anggota1_id' => 'required|string|max:50',
            'anggota2_nama' => 'required|string|max:255',
            'anggota2_id' => 'required|string|max:50',
            'anggota3_nama' => 'required|string|max:255',
            'anggota3_id' => 'required|string|max:50',
        ]);

        $team->update([
            'nama_tim' => $validated['nama_tim'],
            'no_wa_kapten' => $validated['no_wa_kapten'],
            'status_verifikasi' => 'menunggu',
            'alasan_penolakan' => null,
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $team->update(['bukti_pembayaran' => $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public')]);
        }

        $members = $team->members;
        $members[0]->update(['nama_pemain' => $validated['kapten_nama'], 'id_free_fire' => $validated['kapten_id']]);
        $members[1]->update(['nama_pemain' => $validated['anggota1_nama'], 'id_free_fire' => $validated['anggota1_id']]);
        $members[2]->update(['nama_pemain' => $validated['anggota2_nama'], 'id_free_fire' => $validated['anggota2_id']]);
        $members[3]->update(['nama_pemain' => $validated['anggota3_nama'], 'id_free_fire' => $validated['anggota3_id']]);

        return redirect()->route('status')->with('success', 'Data tim berhasil diperbarui! Silahkan cek status secara berkala.');
    }
}