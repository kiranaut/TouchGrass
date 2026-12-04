<?php
namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    public function index()
    {
        $visits = Visit::with('place')
            ->whereHas('place', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest('visit_date')
            ->paginate(10);

        return view('visits.index', compact('visits'));
    }

    public function create()
    {
        $places = auth()->user()->places()->orderBy('name')->get();
        return view('visits.create', compact('places'));
    }

    public function store(Request $request)
    {
        $data  = $this->validated($request);
        $visit = Visit::create($data);

        // Otomatis ubah status tempat menjadi sudah dikunjungi
        $visit->place->update(['status' => 'dikunjungi']);

        return redirect()->route('visits.index')->with('success', 'Catatan kunjungan berhasil ditambahkan.');
    }

    public function edit(Visit $visit)
    {
        $this->ensureOwner($visit);

        $places = auth()->user()->places()->orderBy('name')->get();
        return view('visits.edit', compact('visit', 'places'));
    }

    public function update(Request $request, Visit $visit)
    {
        $this->ensureOwner($visit);

        $visit->update($this->validated($request));

        return redirect()->route('visits.index')->with('success', 'Catatan kunjungan berhasil diperbarui.');
    }

    public function destroy(Visit $visit)
    {
        $this->ensureOwner($visit);

        $visit->delete();

        return redirect()->route('visits.index')->with('success', 'Catatan kunjungan berhasil dihapus.');
    }

    private function ensureOwner(Visit $visit): void
    {
        abort_if($visit->place->user_id !== auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'place_id'   => ['required', Rule::exists('places', 'id')->where('user_id', auth()->id())],
            'visit_date' => 'required|date|before_or_equal:today',
            'rating'     => 'required|integer|between:1,5',
            'notes'      => 'nullable|string|max:1000',
        ]);
    }
}