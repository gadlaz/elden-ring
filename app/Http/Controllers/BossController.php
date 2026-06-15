<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BossController extends Controller
{

    public function index()
    {
        $bosses = Boss::with('region', 'user')->latest()->paginate(10);

        return view('bosses.index', compact('bosses'));
    }

    public function create()
    {
        $regions = Region::all();

        return view('bosses.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'region_id'   => 'required|exists:regions,id',
            'name'        => 'required|string|max:255|unique:bosses,name',
            'health'      => 'nullable|integer|min:0',
            'runes'       => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:2000',
        ]);

        $validated['user_id'] = Auth::id();

        Boss::create($validated);

        return redirect()->route('bosses.index')
            ->with('success', 'Босс успешно добавлен!');
    }

    public function show(Boss $boss)
    {
        $boss->load([
            'region',
            'user',
            'topLevelComments.user',
            'topLevelComments.replies.user',
        ]);

        return view('bosses.show', compact('boss'));
    }

    public function edit(Boss $boss)
    {
        if ($boss->user_id !== Auth::id()) {
            abort(403, 'Можно редактировать только своих боссов.');
        }

        $regions = Region::all();

        return view('bosses.edit', compact('boss', 'regions'));
    }

    public function update(Request $request, Boss $boss)
    {
        if ($boss->user_id !== Auth::id()) {
            abort(403, 'Можно редактировать только своих боссов.');
        }

        $validated = $request->validate([
            'region_id'   => 'required|exists:regions,id',
            'name'        => 'required|string|max:255|unique:bosses,name,' . $boss->id,
            'health'      => 'nullable|integer|min:0',
            'runes'       => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:2000',
        ]);

        $boss->update($validated);

        return redirect()->route('bosses.show', $boss)
            ->with('success', 'Босс успешно обновлён!');
    }

    public function destroy(Boss $boss)
    {
        if ($boss->user_id !== Auth::id()) {
            abort(403, 'Можно удалять только своих боссов.');
        }

        $boss->delete();

        return redirect()->route('bosses.index')
            ->with('success', 'Босс удалён.');
    }
}
