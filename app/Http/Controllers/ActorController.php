<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActorController extends Controller
{
    // Index - Menampilkan semua aktor
    public function index()
    {
        $actors = Actor::latest()->paginate(10);
        return view('admin.actor.index', compact('actors'));
    }

    // Create - Form tambah aktor
    public function create()
    {
        return view('admin.actor.create');
    }

    // Store - Menyimpan data aktor baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_actor' => 'required|string|max:255',
            'birthdate'  => 'required|date|before_or_equal:today',
            'gender'     => 'required|in:L,P',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // input nama aktor dari datalist
        'actor_names' => 'nullable|string',
        ]);

        // cek actor 
        if ($request->filled('actor_names') && empty($actorIds)) {
    return back()
        ->withInput()
        ->withErrors(['actor_names' => 'Aktor tidak ditemukan. Pilih dari saran yang tersedia.']);
        }


        // Upload foto (opsional)
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('actors', 'public');
        }

        Actor::create($validated);

        return redirect()->route('admin.actors.index')
            ->with('success', 'Aktor berhasil ditambahkan!');
    }

    // Show - Menampilkan detail aktor
    public function show(Actor $actor)
    {
        return view('admin.actor.show', compact('actor'));
    }

    // Edit - Form edit aktor
    public function edit(Actor $actor)
    {
        return view('admin.actor.edit', compact('actor'));
    }

    // Update - Memperbarui data aktor
    public function update(Request $request, Actor $actor)
    {
        $validated = $request->validate([
            'name_actor' => 'required|string|max:255',
            'birthdate'  => 'required|date|before_or_equal:today',
            'gender'     => 'required|in:L,P',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika ada upload foto baru, hapus foto lama lalu simpan yang baru
        if ($request->hasFile('photo')) {
            if ($actor->photo && Storage::disk('public')->exists($actor->photo)) {
                Storage::disk('public')->delete($actor->photo);
            }

            $validated['photo'] = $request->file('photo')->store('actors', 'public');
        }

        $actor->update($validated);

        return redirect()->route('admin.actors.index')
            ->with('success', 'Aktor berhasil diperbarui!');
    }

    // Destroy - Menghapus data aktor
    public function destroy(Actor $actor)
    {
        // Hapus file foto juga
        if ($actor->photo && Storage::disk('public')->exists($actor->photo)) {
            Storage::disk('public')->delete($actor->photo);
        }

        $actor->delete();

        return redirect()->route('admin.actors.index')
            ->with('success', 'Aktor berhasil dihapus!');
    }
}
