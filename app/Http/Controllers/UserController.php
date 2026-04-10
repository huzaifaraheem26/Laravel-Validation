<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Events\UserRegistered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

   
    public function create()
    {
        return view('users.create');
    }

   
    public function store(UserRequest $request)
    {
  
        $photoPath = null;

        if ($request->hasFile('profile_photo')) {
            
            $photoPath = $request->file('profile_photo')->store('photos', 'public');
        }

     
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'age'           => $request->age,
            'profile_photo' => $photoPath,
            'password'      => bcrypt('password123'), // default password
        ]);

       
        event(new UserRegistered($user));

        return redirect()
            ->route('users.index')
            ->with('success', 'User "' . $user->name . '" successfully register ho gaya!');
    }

   
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

   
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

   
    public function update(UserRequest $request, User $user)
    {
        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'age'   => $request->age,
        ];

        
        if ($request->hasFile('profile_photo')) {
        
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('photos', 'public');
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User update ho gaya!');
    }

   
    public function destroy(User $user)
    {
      
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User delete ho gaya!');
    }

    

    public function uploadForm()
    {
        return view('users.upload');
    }

  
    public function uploadFile(Request $request)
    {
        
        $request->validate([
            'name'  => 'required|min:5|max:50',
            'email' => 'required|email',
            'file'  => 'required|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            
            'name.required'  => 'Name is required!',
            'email.required' => 'Email can\'t be empty!',
            'email.email'    => 'Please use a valid email format.',
            'file.required'  => 'File upload is required!',
            'file.mimes'     => 'Only JPG, PNG, and WebP files are allowed.',
            'file.max'       => 'File size must not exceed 2MB!',
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        return redirect()
            ->back()
            ->with('success', 'File upload ho gayi! Path: ' . $path);
    }
}
