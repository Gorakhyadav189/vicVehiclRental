<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function index(Request $request, $id)
    {
        $user = User::findOrFail($id);

        return view('edit', compact('user'));
    }


    /**
     * Update profile
     */
    public function update(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'first_name' => 'required|string|max:255',

            'last_name' => 'required|string|max:255',

            'phone' => 'required|string|max:20',

            'driving_license' =>
                'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Find User
        |--------------------------------------------------------------------------
        */

        $user = User::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Update Personal Information
        |--------------------------------------------------------------------------
        */

        $user->first_name = $request->first_name;

        $user->last_name = $request->last_name;

        $user->phone = $request->phone;


        /*
        |--------------------------------------------------------------------------
        | Driving License Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('driving_license')) {

            /*
            | Delete old driving license
            */

            if (
                $user->driving_license &&
                Storage::disk('public')->exists(
                    $user->driving_license
                )
            ) {
                Storage::disk('public')->delete(
                    $user->driving_license
                );
            }


            /*
            | Store new driving license
            */

            $path = $request
                ->file('driving_license')
                ->store('driving-licenses', 'public');


            /*
            | Save path in database
            */

            $user->driving_license = $path;
        }


        /*
        |--------------------------------------------------------------------------
        | Save User
        |--------------------------------------------------------------------------
        */

        $user->save();


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('profile', $user->id)
            ->with(
                'success',
                'Profile updated successfully!'
            );
    }
}