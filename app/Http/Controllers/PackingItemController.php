<?php
namespace App\Http\Controllers;

use App\Models\PackingItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackingItemController extends Controller
{
    public function index()
    {
        $items = PackingItem::with('place')
            ->whereHas('place', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);

        return view('packing-items.index', compact('items'));
    }

    public function create()
    {
        $places = auth()->user()->places()->orderBy('name')->get();
        return view('packing-items.create', compact('places'));
    }

    public function store(Request $request)
    {
        PackingItem::create($this->validated($request));

        return redirect()->route('packing-items.index')->with('success', 'Barang bawaan berhasil ditambahkan.');
    }

    public function edit(PackingItem $packing_item)
    {
        $this->ensureOwner($packing_item);

        $places = auth()->user()->places()->orderBy('name')->get();
        return view('packing-items.edit', ['item' => $packing_item, 'places' => $places]);
    }

    public function update(Request $request, PackingItem $packing_item)
    {
        $this->ensureOwner($packing_item);

        $packing_item->update($this->validated($request));

        return redirect()->route('packing-items.index')->with('success', 'Barang bawaan berhasil diperbarui.');
    }

    public function destroy(PackingItem $packing_item)
    {
        $this->ensureOwner($packing_item);

        $packing_item->delete();

        return redirect()->route('packing-items.index')->with('success', 'Barang bawaan berhasil dihapus.');
    }

    private function ensureOwner(PackingItem $item): void
    {
        abort_if($item->place->user_id !== auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'place_id'  => ['required', Rule::exists('places', 'id')->where('user_id', auth()->id())],
            'item_name' => 'required|string|max:100',
            'quantity'  => 'required|integer|min:1|max:100',
        ]);

        $data['is_packed'] = $request->boolean('is_packed');

        return $data;
    }
}