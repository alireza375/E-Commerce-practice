<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    //
    public function index()
    {
        return view('backend.person.index');
    }

   public function AddPerson(Request $request)
{
    $validatedData = $request->validate([
        'title' => 'required|array',
        'title.*' => 'required|string|max:255',

        'institution' => 'required|array',
        'institution.*' => 'required|string|max:255',

        'board' => 'nullable|array',
        'board.*' => 'nullable|string|max:255',

        'result' => 'nullable|array',
        'result.*' => 'nullable|numeric',

        'year' => 'nullable|array',
        'year.*' => 'nullable|digits:4|integer',
    ]);

    foreach ($validatedData['title'] as $key => $title) {

        Education::create([
            'title' => $title,
            'institution' => $validatedData['institution'][$key] ?? null,
            'board' => $validatedData['board'][$key] ?? null,
            'result' => $validatedData['result'][$key] ?? null,
            'year' => $validatedData['year'][$key] ?? null,
        ]);
    }

    return redirect()->route('person.index')
        ->with('success', 'Person Qualification added successfully!');
}
}
