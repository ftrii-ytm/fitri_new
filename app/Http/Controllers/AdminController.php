<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Pastikan modelnya bernama User.php

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all(); // Gunakan huruf besar U
        return view('admin.dashboard', compact('users'));
    }

    public function approveUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->status = 'approve';
            $user->save();
            return redirect()->route('admin.dashboard')->with('success', 'User Approved Successfully');
        }
        return redirect()->route('admin.dashboard')->with('error', 'User Not Found');
    }

    public function rejectUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->status = 'reject';
            $user->save();
            return redirect()->route('admin.dashboard')->with('error', 'User Rejected');
        }
        return redirect()->route('admin.dashboard')->with('error', 'User Not Found');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
