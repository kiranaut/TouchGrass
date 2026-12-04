<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Place::with('category')->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $places     = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('places.index', compact('places', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('places.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();

        Place::create($data);

        return redirect()->route('places.index')->with('success', 'Tempat wisata berhasil ditambahkan.');
    }

    public function show(Place $place)
    {
        Gate::authorize('view', $place);

        $place->load(['category', 'visits', 'packingItems']);
        return view('places.show', compact('place'));
    }

    public function edit(Place $place)
    {
        Gate::authorize('update', $place);

        $categories = Category::orderBy('name')->get();
        return view('places.edit', compact('place', 'categories'));
    }

    public function update(Request $request, Place $place)
    {
        Gate::authorize('update', $place);

        $place->update($this->validated($request));

        return redirect()->route('places.index')->with('success', 'Tempat wisata berhasil diperbarui.');
    }

    public function destroy(Place $place)
    {
        Gate::authorize('delete', $place);

        $place->delete();

        return redirect()->route('places.index')->with('success', 'Tempat wisata berhasil dihapus.');
    }

    public function markVisited(Place $place)
    {
        Gate::authorize('update', $place);

        $place->update(['status' => 'dikunjungi']);

        return back()->with('success', 'Tempat ditandai sudah dikunjungi.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'           => 'required|string|max:100',
            'category_id'    => 'required|exists:categories,id',
            'location'       => 'required|string|max:255',
            'description'    => 'nullable|string|max:1000',
            'estimated_cost' => 'nullable|integer|min:0',
            'priority'       => 'required|in:rendah,sedang,tinggi',
            'status'         => 'required|in:wishlist,dikunjungi',
        ]) + ['estimated_cost' => $request->input('estimated_cost') ?? 0];
    }
}