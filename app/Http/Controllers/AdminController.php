<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // 1. Dashboard Admin (List Event)
    public function index()
    {
        $events = Event::with('category')->latest()->paginate(10);
        return view('page.admin.dashboard', compact('events'));
    }

    // 2. Halaman Tambah Event
    public function create()
    {
        $categories = Category::all();
        return view('page.admin.create', compact('categories'));
    }

    // 3. Proses Simpan Event Baru
    public function store(Request $request)
    {
        // 1. Validasi (Ganti category_id jadi category_name)
        $validated = $request->validate([
            'event_name' => 'required',
            'category_name' => 'required|string|max:50', // Validasi input teks
            'date' => 'required|date',
            'location' => 'required',
            'description' => 'required',
            'total_quota' => 'required|numeric',
            'status' => 'required',
        ]);

        // 2. LOGIC PENTING: Cari Kategori atau Buat Baru
        // Cek tabel categories: apakah ada nama yang sama?
        // Jika ada -> Ambil ID-nya.
        // Jika tidak -> Buat baru, buatkan slug-nya, lalu ambil ID-nya.
        $category = Category::firstOrCreate(
            ['name' => $request->category_name], // Pencarian berdasarkan nama
            ['slug' => Str::slug($request->category_name)] // Data tambahan jika buat baru
        );

        // 3. Simpan Event dengan ID Kategori yang didapat
        Event::create([
            'category_id' => $category->id, // Pakai ID dari proses di atas
            'event_name' => $request->event_name,
            'date' => $request->date,
            'location' => $request->location,
            'description' => $request->description,
            'total_quota' => $request->total_quota,
            'status' => $request->status,
            'quota_taken' => 0,
            'role' => 'admin',
            'created_by' => auth()->id(),
            'registration_open' => now(),
            'registration_close' => $request->date,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Event berhasil dibuat dengan kategori: ' . $category->name);
    }

    // 4. Halaman Edit
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $categories = Category::all();
        return view('page.admin.edit', compact('event', 'categories'));
    }

    // 5. Proses Update
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        // 1. Logic Category sama persis seperti store
        if($request->has('category_name')){
             $category = Category::firstOrCreate(
                ['name' => $request->category_name],
                ['slug' => Str::slug($request->category_name)]
            );
            
            // Masukkan ID baru ke request agar ikut ter-update
            $request->merge(['category_id' => $category->id]);
        }

        // 2. Update sisanya
        $event->update($request->except('category_name')); // Abaikan field text category_name

        return redirect()->route('admin.dashboard')->with('success', 'Event berhasil diupdate');
    }

    // 6. Proses Hapus
    public function destroy($id)
    {
        Event::destroy($id);
        return redirect()->back()->with('success', 'Event dihapus');
    }

    // 7. Lihat Peserta (Participants)
    public function participants($id)
    {
        $event = Event::with('participants.user')->findOrFail($id);
        return view('page.admin.participants', compact('event'));
    }
}