<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\BusinessRole;
use App\Http\Controllers\Controller;
use App\Mail\Invitation;
use App\Permission;
use App\Roles;
use App\Transactions; // Assuming you have a BusinessRole model
use App\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:user');

        $this->middleware(function ($request, $next) {
            if (!auth()->user() || !auth()->user()->hasRole(get_b(), 'admin')) {
                $this->middleware('permission:see_users')->only(['index', 'show']);
                $this->middleware('role:admin')->only(['index', 'show', 'add', 'activate', 'suspend']);
            }

            return $next($request);
        })->only(['index', 'show', 'add', 'activate', 'suspend']);
    }

    protected $search = [
        'q' => null,
        'limit' => 20,
    ];

    public function index(Request $request)
    {
        $data['title'] = 'Users';
        $search = $this->search;
        $users = new User();
    
        // Use $request instead of \request()
        if ($request->input('q')) {
            $search['q'] = $request->input('q');
            $users = $users->where('firstname', 'like', '%' . $search['q'] . '%')
                           ->where('lastname', 'like', '%' . $search['q'] . '%');
        }
    
        if ($request->input('role')) {
            $role = Roles::whereSlug($request->input('role'))->first();
            $data['users'] = $role->users(get_b())->paginate(10);
        } elseif ($request->input('permission')) {
            $permission = Permission::whereSlug($request->input('permission'))->first();
            $data['users'] = $permission->users(get_b())->paginate(10);
        } else {
            $data['users'] = Business::find(get_b())->members()->paginate(10);
        }
    
        // Pass $request to the view if needed
        $data['request'] = $request;
    
        return view('vendor.members.index')->with($data);
    }
    

    public function roleindex()
    {
        $data['title'] = 'Users For the Role';

        if (\request('role')) {
            // Fetch the role based on the slug
            $role = Roles::whereSlug(\request('role'))->where('business_id', get_b())->first();

            // Check if the role exists
            if ($role) {
                // Get the role ID
                $roleId = $role->id;

                // Fetch BusinessRole entries with the specified role in the current business
                $businessRoles = BusinessRole::where('business_id', get_b())->where('role_id', $roleId)->get();

                // Extract user IDs from BusinessRole entries
                $userIds = $businessRoles->pluck('user_id')->toArray();

                // Fetch users with the extracted user IDs
                $data['users'] = User::whereIn('id', $userIds)->paginate(10);
            } else {
                // Role not found, handle accordingly (e.g., redirect, show an error)
                return redirect()->route('user.roles')->with('error', 'Role not found.');
            }
        } else {
            // If no role slug provided, retrieve all permissions
            $data['permissions'] = Permission::orderBy('name')->paginate(10);
        }

        return view('vendor.members.roleindex')->with($data);
    }

    public function add(Request $request)
    {
        $this->validate($request, [
            'name' => 'nullable',
            'email' => 'required|exists:users,email',
            'role' => 'required',
            'message' => 'nullable',
        ]);
        $business = Business::findOrFail(get_b());

        $members = $business->members->count();
        if ($business->members_limit == null) {
            if ($members >= 2) {
                $request->session()->flash('error', 'Sorry Exceeded the amount of Members To Invite Contact Support');

                return back();
            }
        } else {
            if ($members >= $business->members_limit) {
                $request->session()->flash('error', 'Sorry Exceeded the amount of Members To Invite Contact Support');

                return back();
            }
        }

        $date = new DateTime();
        $invitee = User::where('email', $request->email)->first();

        // Check if an invitation already exists for this user_id and business_id
        $existingInvitation = \App\Invitation::where('user_id', $invitee->id)
        ->where('business_id', get_b())
        ->first();

        if ($existingInvitation) {
            $request->session()->flash('error', 'An invitation for this user already exists.');

            return back();
        }

        $invitation = new \App\Invitation();
        $invitation->sender_id = Auth::user()->id;
        $invitation->user_id = $invitee->id;
        $invitation->role_id = $request->role;
        $invitation->business_id = get_b();
        $invitation->message = $request->message;
        $invitation->slug = str_replace('/', '', Hash::make($request->message . $date->format('Y-m-d H:i:s')));
        $invitation->save();

        $data['title'] = 'Invitation Details';
        $input = $request->all();
    
        // Prepare the data for the email
        $data['email'] = $input['email'];
        $data['role'] = $input['role'];
        $data['message'] = $input['message'] ?? 'You are invited to join'; // Default message
        $data['invitation'] = $invitation;
        try {
            // Send the invitation email
            try {
                Mail::to($data['email'])->send(new Invitation($data)); // Pass the complete data
                return redirect()->back()->with('success', 'Invitation sent successfully');
            } catch (\Exception $e) {
                // Log the error for debugging
                \Log::error('Invitation email sending failed: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Invitation not sent. Check Internet connection.');
            }
            
        } catch (\Exception $e) {
            // Handle any errors during the email sending
            return redirect()->back()->with('error', 'Failed to send invitation: ' . $e->getMessage());
        }
    }

    public function showInv(Request $request, $slug)
    {
        $data['title'] = 'Invitation Details';
        $data['invitation'] = \App\Invitation::whereSlug($slug)->first();

        return view('vendor.invitation')->with($data);
    }

    public function view(Request $request, $slug)
    {
        $search = [
            'type' => 0,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $data['user'] = User::whereSlug($slug)->first();
        if (!$data['user']) {
            abort(404);
        }
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        $transactions = Transactions::where('business_id', get_b())->where('logged_by', $data['user']->id);

        if ($request->get('type')) {
            $search['type'] = $request->get('type');
            if ($search['type'] != 0) {
                $transactions = $transactions->where('type_id', $search['type']);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $transactions = $transactions->where('updated_at', '>=', Carbon::make($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $transactions = $transactions->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
        }

        $data['search'] = $search;

        $data['title'] = User::whereSlug($slug)->first()->name;
        $data['transactions'] = $transactions->paginate($search['limit']);

        return view('vendor.members.show')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $user = User::whereSlug($slug)->first();
        if ($user == null) {
            abort(404);
        }
        if ($user->b(get_b())->business->logged_by == $user->id) {
            $request->session()->flash('error', 'Cant Perform this action on business admin');
        } else {
            $action = $request->action;
            if ($action == 'activate') {
                $user->activate(get_b());
                $request->session()->flash('success', 'User Activated successfully');
            }
            if ($action == 'suspend') {
                $user->suspend(get_b());
                $request->session()->flash('success', 'User Suspended Successfully');
            }
        }

        return redirect(route('user.view', $slug));
    }

    public function confirmInv(Request $request, $slug)
    {
        $invitation = \App\Invitation::whereSlug($slug)->first();
        if (!$invitation) {
            abort(404);
        }

        if ($invitation->user_id != \Auth::user()->id) {
            abort(404);
        }

        \DB::beginTransaction();
        try {
            if ($request->input('action') == 'confirm') {
                \Auth::user()->confirm($invitation);
                \DB::commit();
                $request->session()->flash('success', 'Invitation confirmed successfully');
            } elseif ($request->input('action') == 'deny') {
                $invitation->delete();
                \DB::commit();
                $request->session()->flash('success', 'Invitation denied successfully');
            }

            return redirect()->to(route('user.dashboard'));
        } catch (\Exception $e) {
            \DB::rollback();
            $request->session()->flash('error', 'An error occurred while processing the invitation');

            return redirect()->back();
        }

    }

    public function delallInv(Request $request)
    {

        $user = \Auth::user();
        $invitation = \App\Invitation::where('user_id', $user->id)->get();

        \DB::beginTransaction();
        try {
            foreach ($invitation as $invitatin) {
                $invitatin->delete();
            }
            \DB::commit();
            $request->session()->flash('success', 'All invitations deleted successfully');
        } catch (\Exception $e) {
            \DB::rollback();
            $request->session()->flash('error', 'An error occurred while deleting the invitations');
        }

        return redirect()->back();
    }

    public function sendInvitation($email, $data)
    {
        try {
            $data['email'] = $email;
            Mail::to($email)->send(new Invitation($data));
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Invitation email sending failed: ' . $e->getMessage());
            // Return a user-friendly error message
            return redirect()->back()->with('error', 'Invitation not sent. Check Internet connection.');
        }
        
        return true;
    }

    public function rolesView(Request $request, $slug)
    {
        $data['user'] = User::whereSlug($slug)->first();
        $data['title'] = 'Edit ' . $data['user']->name . ' ';

        return view('roles.assign')->with($data);
    }

    public function rolesStore(Request $request)
    {
        // Validate the request
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',  // Ensure user exists
            'role_id' => 'required|exists:roles,id',  // Ensure role exists
        ]);
    
        $user = User::find($request->user_id);
        \Log::info('Attempting to assign role to user', ['user' => $user, 'role_id' => $request->role_id]);
    
        if (!$user->hasRole(get_b(), 'admin')) {  // Check for admin role
            $role = Roles::find($request->role_id);
            \Log::info('Role found:', ['role' => $role]);
    
            \DB::beginTransaction();
            try {
                if ($user == null || $role == null) {
                    \Log::error('User or Role not found');
                    abort(404, 'User or Role not found');
                }
    
                // Delete existing roles for the business
                foreach ($user->roleR(get_b()) as $r) {
                    \Log::info('Deleting role:', ['role' => $r]);
                    $r->delete();
                }
    
                // Assign new role to the user for this business
                \DB::table('business_users_role')->insert([
                    'role_id' => $role->id,
                    'user_id' => $user->id,
                    'business_id' => get_b(),
                ]);
                \DB::commit();
    
                // Flash success message
                $request->session()->flash('success', $role->name . ' Role saved successfully');
            } catch (\Exception $e) {
                \DB::rollback();
                \Log::error('Error saving role:', ['error' => $e->getMessage()]);
                $request->session()->flash('error', 'Error: ' . $e->getMessage());
            }
        } else {
            \Log::warning('Attempt to edit admin role', ['user' => $user]);
            $request->session()->flash('error', 'Cannot edit this role');
        }
    
        return redirect()->back();
    }
    

    public function business()
    {
        $business = Business::find(get_b());
        if ($business && $business->status == 'active' && $business->activeUser()->find(\Auth::user()->id)) {
            return redirect(route('user.dashboard'));
        }
        $title = 'Approve';

        return view('vendor.shop.activate', compact('title', 'business'));
    }
}
