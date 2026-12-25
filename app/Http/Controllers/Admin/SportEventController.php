<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SportEventController extends Controller
{
    public function index(Request $request): View
    {
        $query = SportEvent::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('league_uz', 'like', "%{$search}%")
                  ->orWhere('team_home', 'like', "%{$search}%")
                  ->orWhere('team_away', 'like', "%{$search}%")
                  ->orWhere('sport_type', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $events = $query->orderBy('event_date', 'desc')
                        ->paginate(10)
                        ->withQueryString();

        return view('admin.sports.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.sports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('sports', 'public');
        }

        SportEvent::create($validated);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport tadbiri muvaffaqiyatli qo‘shildi!');
    }

    public function edit(SportEvent $sport): View
    {
        return view('admin.sports.edit', compact('sport'));
    }

    public function update(Request $request, SportEvent $sport): RedirectResponse
    {
        $validated = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            if ($sport->image && Storage::disk('public')->exists($sport->image)) {
                Storage::disk('public')->delete($sport->image);
            }
            $validated['image'] = $request->file('image')->store('sports', 'public');
        }

        $sport->update($validated);

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport tadbiri muvaffaqiyatli yangilandi!');
    }

    public function destroy(SportEvent $sport): RedirectResponse
    {
        if ($sport->image && Storage::disk('public')->exists($sport->image)) {
            Storage::disk('public')->delete($sport->image);
        }

        $sport->delete();

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport tadbiri o‘chirildi!');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'sport_type'     => 'required|string|max:100',
            'league_uz'      => 'required|string|max:255',
            'league_ru'      => 'nullable|string|max:255',
            'team_home'      => 'required|string|max:255',
            'team_away'      => 'required|string|max:255',
            'score_home'     => 'nullable|integer|min:0',
            'score_away'     => 'nullable|integer|min:0',
            'event_date'     => 'required|date',
            'location'       => 'nullable|string|max:255',
            'status'         => 'required|in:scheduled,live,finished',
            'description_uz' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
        ], [
            'sport_type.required' => 'Sport turini tanlang yoki kiriting.',
            'league_uz.required'  => 'Musobaqa nomi kiritilishi shart.',
            'team_home.required'  => '1-jamoa/sportchi nomini kiriting.',
            'team_away.required'  => '2-jamoa/sportchi nomini kiriting.',
            'event_date.required' => 'Sana va vaqtni kiriting.',
            'status.required'     => 'Holatni tanlang.',
        ]);
    }
}
