<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // For file uploads

class FamilyController extends Controller
{
    /**
     * Display a listing of the family records.
     */
    public function index()
    {
        $families = Family::with('members')->latest()->get(); // Eager load members
        return view('family.dashboard', compact('families'));
    }

    /**
     * Store a newly created family in storage.
     */
    public function store(Request $request)
    {
        // Validate Head of Family data
        $validatedHead = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'birthdate' => 'required|date|before_or_equal:' . now()->subYears(21)->format('Y-m-d'), // Must be 21+
            'mobile' => 'required|string|max:20',
            'address' => 'required|string',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:10',
            'marital_status' => 'required|in:married,unmarried',
            'wedding_date' => 'nullable|date|required_if:marital_status,married',
            'hobbies' => 'nullable|array',
            'hobbies.*' => 'nullable|string|max:255', // Validate each hobby
            'photo' => 'nullable|image|max:2048', // Max 2MB
        ]);

        // Handle Head of Family photo upload
        $headPhotoPath = null;
        if ($request->hasFile('photo')) {
            $headPhotoPath = $request->file('photo')->store('family_photos', 'public');
        }

        // Create the Family record (Head of Family)
        $family = Family::create([
            'head_name' => $validatedHead['name'],
            'head_surname' => $validatedHead['surname'],
            'head_birthdate' => $validatedHead['birthdate'],
            'head_mobile' => $validatedHead['mobile'],
            'head_address' => $validatedHead['address'],
            'head_state' => $validatedHead['state'],
            'head_city' => $validatedHead['city'],
            'head_pincode' => $validatedHead['pincode'],
            'head_is_married' => ($validatedHead['marital_status'] === 'married'),
            'head_wedding_date' => ($validatedHead['marital_status'] === 'married') ? $validatedHead['wedding_date'] : null,
            'head_hobbies' => array_filter($validatedHead['hobbies'] ?? []), // Filter out empty hobby strings
            'head_photo_path' => $headPhotoPath,
        ]);

        // Validate and store Family Members
        if ($request->has('family_members')) {
            $validatedMembers = $request->validate([
                'family_members' => 'array',
                'family_members.*.name' => 'required|string|max:255',
                'family_members.*.birthdate' => 'required|date',
                'family_members.*.marital_status' => 'required|in:married,unmarried',
                'family_members.*.wedding_date' => 'nullable|date|required_if:family_members.*.marital_status,married',
                'family_members.*.education' => 'nullable|string|max:255',
                'family_members.*.photo' => 'nullable|image|max:2048',
            ]);

            foreach ($validatedMembers['family_members'] as $index => $memberData) {
                $memberPhotoPath = null;
                if ($request->hasFile("family_members.{$index}.photo")) {
                    $memberPhotoPath = $request->file("family_members.{$index}.photo")->store('member_photos', 'public');
                }

                $family->members()->create([
                    'name' => $memberData['name'],
                    'birthdate' => $memberData['birthdate'],
                    'is_married' => ($memberData['marital_status'] === 'married'),
                    'wedding_date' => ($memberData['marital_status'] === 'married') ? $memberData['wedding_date'] : null,
                    'education' => $memberData['education'],
                    'photo_path' => $memberPhotoPath,
                ]);
            }
        }

        // Redirect back with a success message
        return redirect()->route('dashboard')->with('status', 'Family added successfully!');
    }

    // You can add edit, update, delete methods here later
}