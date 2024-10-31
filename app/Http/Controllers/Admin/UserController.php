<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
    ];

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
        ];

        $users = new User();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $users = $users->where(function ($query) use ($search) {
                $query->where('first_name', 'like', '%' . $search['q'] . '%')
                      ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
            });
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        $data['title'] = 'Users';
        $data['users'] = $users->where('root', '!=', 's_admin')->paginate($search['limit']);
        $data['search'] = $search;

        return view('admin.users.index')->with($data);
    }

    public function status($slug)
    {
        $user = User::whereSlug($slug)->first();
        $data['title'] = 'Users - ' . $user->first_name;
        $data['user'] = $user;
        $data['businesses'] = $user->business()->paginate(10);

        return view('admin.users.show')->with($data);
    }

    public function verifyuse($id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Update the user's status to 'verified'
        $user->status = 'active';
        $user->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'User has been verified.');
    }

    public function verifysus($id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Update the user's status to 'verified'
        $user->status = 'suspended';
        $user->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'User has been Suspended.');
    }

    public function verifysusa($id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Update the user's status to 'verified'
        $user->status = 'unconfirmed';
        $user->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'User Still Needs Confirmation.');
    }

    public function update()
    {
        $data['title'] = 'Organisation';

        return view('admin.users.show')->with($data);
    }

    public function custom403ErrorPage()
    {
        return view('errors.custom_403');
    }
}
