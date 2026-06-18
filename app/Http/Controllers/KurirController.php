<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KurirController extends Controller
{
    public function index(Request $request)
    {
        $query = Kurir::query();

        if ($request->filled('search')) {
            $keywords = explode(' ', trim($request->search));

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where('nama', 'like', "%{$keyword}%");
                }
            });
        }

        if ($request->filled('level')) {
            $levels = explode(',', $request->level);

            $query->whereIn('level', $levels);
        }

        if ($request->get('sort') === 'created_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('nama', 'asc');
        }

        return response()->json(
            $query->paginate($request->get('per_page', 10))
        );
    }

    public function show(Kurir $kurir)
    {
        return response()->json($kurir);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'level' => ['required', 'integer', 'between:1,5'],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $kurir = Kurir::create($validated);

        return response()->json([
            'message' => 'Kurir berhasil dibuat',
            'data' => $kurir
        ], 201);
    }

    public function update(Request $request, Kurir $kurir)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'level' => ['required', 'integer', 'between:1,5'],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $kurir->update($validated);

        return response()->json([
            'message' => 'Kurir berhasil diupdate',
            'data' => $kurir->fresh()
        ]);
    }

    public function destroy(Kurir $kurir)
    {
        $kurir->delete();

        return response()->json([
            'message' => 'Kurir berhasil dihapus'
        ]);
    }
}