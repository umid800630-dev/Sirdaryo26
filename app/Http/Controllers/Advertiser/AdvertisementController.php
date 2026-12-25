<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdvertisementController extends Controller
{
    public function index(): View
    {
        $advertisements = auth()->user()->advertisements()->latest()->paginate(10);

        return view('advertiser.ads.index', compact('advertisements'));
    }

    public function create(): View
    {
        return view('advertiser.ads.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_uz' => 'required|string|max:255',
            'body_uz' => 'nullable|string|max:5000',
            'url' => 'nullable|url|max:500',
            'position' => 'required|in:header,sidebar,inline,footer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['is_active'] = false;
        $validated['payment_status'] = 'unpaid';

        Advertisement::create($validated);

        return redirect()->route('advertiser.ads.index')
            ->with('success', 'Reklama arizasi qabul qilindi. To‘lov tasdiqlanmaguncha u saytda ko‘rinmaydi.');
    }
}
