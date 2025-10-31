<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function __construct()
    {
        // You can add permission middleware here if needed
        $this->middleware('permission:view sites')->only(['index', 'show']);
        $this->middleware('permission:create sites')->only(['create', 'store']);
        $this->middleware('permission:edit sites')->only(['edit', 'update']);
        $this->middleware('permission:delete sites')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sites = Site::with('manager')->paginate(15);
        return view('sites.index', compact('sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $managers = User::whereHas('roles', function($query) {
            $query->where('name', 'manager');
        })->get();
        
        return view('sites.create', compact('managers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive',
        ]);

        $site = Site::create($validated);
        $menager_id = $validated['manager_id'];
        $manager = User::find($menager_id);
        $manager->site_id = $site->id;
        $manager->save();

        return redirect()->route('sites.index')->with('success', 'Site created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Site $site)
    {
        $site->load('manager');
        return view('sites.show', compact('site'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Site $site)
    {
        $managers = User::whereHas('roles', function($query) {
            $query->where('name', 'manager');
        })->get();
        
        $site->load('manager');
        return view('sites.edit', compact('site', 'managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Site $site)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive',
        ]);

        $site->update($validated);
        $menager_id = $validated['manager_id'];
        $manager = User::find($menager_id);
        $manager->site_id = $site->id;
        $manager->save();
        return redirect()->route('sites.index')->with('success', 'Site updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Site $site)
    {
        $site->delete();

        return redirect()->route('sites.index')->with('success', 'Site deleted successfully.');
    }
}
