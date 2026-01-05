<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $req)
    {
        $query = SocialMedia::query();

        if ($req->has('q') && $req->q != null) {
            $query->where('name', 'like', '%' . $req->q . '%')
                ->orWhere('type', 'like', '%' . $req->q . '%');
        }

        $socialMedia = $query->latest()->paginate(10);

        return view('app.dash.settings.index', compact('socialMedia'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.dash.settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:social,contact',
            'name' => 'required|string|max:255',
            'url' => 'nullable|url',
            'icon' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:7',
            'active' => 'nullable|boolean',
        ]);

        SocialMedia::create($request->validated());

        return redirect()->route('admin.settings.index')->with('success', 'Social media created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SocialMedia $setting)
    {
        return view('app.dash.settings.show', compact('setting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SocialMedia $setting)
    {
        return view('app.dash.settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SocialMedia $setting)
    {
        $request->validate([
            'type' => 'required|in:social,contact',
            'name' => 'required|string|max:255',
            'url' => 'nullable|url',
            'icon' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:7',
            'active' => 'nullable|boolean',
        ]);

        $setting->update($request->validated());

        return redirect()->route('admin.settings.index')->with('success', 'Social media updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialMedia $setting)
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')->with('success', 'Social media deleted successfully.');
    }
}
