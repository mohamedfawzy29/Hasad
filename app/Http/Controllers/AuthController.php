<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Member;
use App\Models\Manager;
use App\Models\Volunteer;
use App\Models\PlotLodger;
use App\Models\InventoryManager;
use App\Models\MarketplaceManager;
use App\Models\AgriculturalEngineer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            if ($user->role === 'admin') return redirect()->route('admin.invoices.index');
            
            if ($user->role === 'manager') {
                $specialty = $user->manager->specialty ?? '';
                if ($specialty === 'Marketplace Manager') return redirect()->route('manager.marketplace.index');
                if ($specialty === 'Agricultural Engineer') return redirect()->route('manager.agricultural.index');
                return redirect()->route('manager.tools.lend.index');
            }
            
            if ($user->role === 'member') {
                if ($user->member && $user->member->volunteer) return redirect()->route('volunteer.index');
                return redirect()->route('plotlodger.invoices.index');
            }
            
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
            'role' => ['required', 'in:member,manager,admin'],
            'member_type' => ['nullable', 'string', 'in:plot_lodger,volunteer', 'required_if:role,member'],
            'specialty' => ['nullable', 'string', 'max:255', 'required_if:role,manager'],
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Automatically create subclass records for Class Table Inheritance
            if ($user->role === 'member') {
                $member = Member::create([
                    'user_id' => $user->id,
                    'number_of_plots' => 0
                ]);

                if ($request->member_type === 'plot_lodger') {
                    PlotLodger::create([
                        'member_id' => $member->user_id,
                        'numberOfLeases' => 0
                    ]);
                } elseif ($request->member_type === 'volunteer') {
                    Volunteer::create([
                        'member_id' => $member->user_id,
                        'hoursWorked' => 0,
                        'completedTasks' => 0
                    ]);
                }
            } elseif ($user->role === 'manager') {
                $manager = Manager::create([
                    'user_id' => $user->id,
                    'specialty' => $request->specialty
                ]);

                // Create subtype record based on specialty
                if ($request->specialty === 'Inventory Manager') {
                    InventoryManager::create(['manager_id' => $manager->user_id]);
                } elseif ($request->specialty === 'Marketplace Manager') {
                    MarketplaceManager::create(['manager_id' => $manager->user_id]);
                } elseif ($request->specialty === 'Agricultural Engineer') {
                    AgriculturalEngineer::create(['manager_id' => $manager->user_id]);
                }
            }

            Auth::login($user);
        });

        // Redirect based on role and subtype
        $user = Auth::user();
        if ($user->role === 'admin') return redirect()->route('admin.invoices.index');
        
        if ($user->role === 'manager') {
            $specialty = $user->manager->specialty ?? '';
            if ($specialty === 'Marketplace Manager') return redirect()->route('manager.marketplace.index');
            if ($specialty === 'Agricultural Engineer') return redirect()->route('manager.agricultural.index');
            return redirect()->route('manager.tools.lend.index');
        }
        
        if ($user->role === 'member') {
            if ($user->member && $user->member->volunteer) return redirect()->route('volunteer.index');
            return redirect()->route('plotlodger.invoices.index');
        }
        
        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
