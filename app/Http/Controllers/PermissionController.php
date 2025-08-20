<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $paginated = Permission::orderBy('permission_group') // optional
            ->paginate(10); // adjust per-page value

        // Group the *paginated items*, not the entire collection
        $grouped = $paginated->getCollection()->groupBy(function ($perm) {
            return $perm->permission_group->label(); // or just $perm->permission_group if it's a string
        });

        // Replace the paginated collection with the grouped one
        $paginated->setCollection(collect($grouped));

        return view('permissions.index', [
            'groupedPermissions' => $grouped, // for display
            'pagination' => $paginated, // for pagination links
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
