<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminFoodController extends Controller
{
    public function index()
    {
        $foods = Food::latest()->get();
        return view('admin.foodindex', compact('foods'));
    }

    public function create()
    {
        return view('admin.foodcreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(gambarWajib: true));

        $gambar = $request->file('gambar');
        $gambar->storeAs('foodimage', $gambar->hashName(), 'public');

        Food::create(Arr::except($validated, 'gambar') + [
            'gambar' => $gambar->hashName(),
        ]);

        return redirect()->route('admin-food.index')
            ->with('success', 'Food berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $food = Food::findOrFail($id);
        return view('admin.foodshow', compact('food'));
    }

    public function edit(string $id)
    {
        $food = Food::findOrFail($id);
        return view('admin.foodupdate', compact('food'));
    }

    public function update(string $id, Request $request): RedirectResponse
    {
        $food      = Food::findOrFail($id);
        $validated = $request->validate($this->rules(gambarWajib: false));
        $data      = Arr::except($validated, 'gambar');

        // Gambar hanya diganti jika ada file baru yang diunggah
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete('foodimage/' . $food->gambar);

            $gambar = $request->file('gambar');
            $gambar->storeAs('foodimage', $gambar->hashName(), 'public');
            $data['gambar'] = $gambar->hashName();
        }

        $food->update($data);

        return redirect()->route('admin-food.index')
            ->with('success', 'Food berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $food = Food::findOrFail($id);

        // Hapus file gambar bersama datanya
        Storage::disk('public')->delete('foodimage/' . $food->gambar);

        $food->delete();

        return redirect()->route('admin-food.index')
            ->with('success', 'Food berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk store & update.
     * Saat edit, gambar boleh dikosongkan (gambar lama dipertahankan).
     */
    private function rules(bool $gambarWajib): array
    {
        return [
            'nama'     => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Food::KATEGORI)],
            'harga'    => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'stok'     => ['required', 'integer', 'min:0'],
            'gambar'   => [
                $gambarWajib ? 'required' : 'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],
        ];
    }
}
