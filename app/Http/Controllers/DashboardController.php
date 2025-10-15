<?php

namespace App\Http\Controllers;
use App\Models\Dashboard; 
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    // Route::get('/dashboarduser', [DashboardController::class, 'index'])->name('dashboard.index');

   public function index()
{
    // Get all dashboard data from the database
    $dashboard = Dashboard::all();

    // Send data to the view
    return view('Books.user', compact('dashboard'));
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
        // Validate the form
        $request->validate([
            'name' => 'required|string|max:255',
            'img' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048', // validate image
             'books_borrowed' => 'required|integer',
            'books_bought' => 'required|integer',
            'overdue' => 'required|integer',
        ]);

        // Handle file upload
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename); // save in public/uploads
        } else {
            $filename = null;
        }

        // Save to database
        Dashboard::create([
            'name' => $request->name,
            'img' => $filename,
            'books_borrowed' => $request->books_borrowed ?? 0,
            'books_bought' => $request->books_bought ?? 0,
            'overdue' => $request->overdue ?? 0,
        ]);
        

        return redirect()->back()->with('success', 'Dashboard data added successfully!');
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
    // ✅ Validate only name and image
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'img' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', 
        'books_borrowed' => 'required|integer',
        'books_bought' => 'required|integer',
        'overdue' => 'required|integer',
    ]);

    $dashboard = Dashboard::findOrFail($id);

    // ✅ If new image is uploaded
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);
        $dashboard->img = $filename;  // update image column
    }

    // ✅ Update the other fields
    $dashboard->name = $validated['name'];
    $dashboard->books_borrowed = $validated['books_borrowed'];
    $dashboard->books_bought = $validated['books_bought'];
    $dashboard->overdue = $validated['overdue'];

    $dashboard->save();

    return redirect()->back()->with('message', 'User updated!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dashboard = Dashboard::findOrFail($id);
        $dashboard->delete();

        return redirect()->back()->with('message', 'user deleted successfully!');
    }
}
