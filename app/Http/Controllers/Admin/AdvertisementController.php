<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdvertisementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Advertisement::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_uz', 'like', "%{$search}%")
                  ->orWhere('title_ru', 'like', "%{$search}%")
                  ->orWhere('body_uz', 'like', "%{$search}%");
            });
        }

        if ($position = $request->input('position')) {
            $query->where('position', $position);
        }

        $advertisements = $query->orderBy('id', 'desc')
                                ->paginate(10)
                                ->withQueryString();

        return view('admin.advertisements.index', compact('advertisements'));
    }

    public function create(): View
    {
        return view('admin.advertisements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAd($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        Advertisement::create($validated);

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'E’lon muvaffaqiyatli qo‘shildi!');
    }

    public function edit(Advertisement $advertisement): View
    {
        return view('admin.advertisements.edit', compact('advertisement'));
    }

    public function update(Request $request, Advertisement $advertisement): RedirectResponse
    {
        $validated = $this->validateAd($request);
        $validated['payment_status'] = $request->validate([
            'payment_status' => 'required|in:unpaid,paid,failed,not_required',
        ])['payment_status'];

        if ($request->hasFile('image')) {
            if ($advertisement->image && Storage::disk('public')->exists($advertisement->image)) {
                Storage::disk('public')->delete($advertisement->image);
            }
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $advertisement->update($validated);

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'E’lon muvaffaqiyatli yangilandi!');
    }

    public function destroy(Advertisement $advertisement): RedirectResponse
    {
        if ($advertisement->image && Storage::disk('public')->exists($advertisement->image)) {
            Storage::disk('public')->delete($advertisement->image);
        }

        $advertisement->delete();

        return redirect()->route('admin.advertisements.index')
            ->with('success', 'E’lon o‘chirildi!');
    }

    private function validateAd(Request $request): array
    {
        return $request->validate([
            'title_uz'  => 'required|string|max:255',
            'title_ru'  => 'nullable|string|max:255',
            'body_uz'   => 'nullable|string',
            'body_ru'   => 'nullable|string',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'url'       => 'nullable|url|max:500',
            'position'  => 'required|in:header,sidebar,inline,footer',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at'   => 'nullable|date|after_or_equal:starts_at',
        ], [
            'title_uz.required'       => 'E’lon sarlavhasi (o‘zbekcha) kiritilishi shart.',
            'position.required'       => 'Joylashuvni tanlang.',
            'url.url'                 => 'Havola to‘g‘ri URL ko‘rinishida bo‘lishi kerak (masalan: https://example.com).',
            'ends_at.after_or_equal'  => 'Tugash sanasi boshlanish sanasidan oldin bo‘lmasligi kerak.',
            'image.image'             => 'Faqat rasm faylini yuklash mumkin.',
        ]);
    }
}
