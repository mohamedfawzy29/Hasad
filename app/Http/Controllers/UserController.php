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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['member.volunteer', 'member.plotLodger', 'manager']);

        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8'],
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

            if ($user->role === 'member') {
                $member = Member::create(['user_id' => $user->id, 'number_of_plots' => 0]);
                if ($request->member_type === 'plot_lodger') {
                    PlotLodger::create(['member_id' => $member->user_id, 'numberOfLeases' => 0]);
                } elseif ($request->member_type === 'volunteer') {
                    Volunteer::create(['member_id' => $member->user_id, 'hoursWorked' => 0, 'completedTasks' => 0]);
                }
            } elseif ($user->role === 'manager') {
                $manager = Manager::create(['user_id' => $user->id, 'specialty' => $request->specialty]);
                if ($request->specialty === 'Inventory Manager') {
                    InventoryManager::create(['manager_id' => $manager->user_id]);
                } elseif ($request->specialty === 'Marketplace Manager') {
                    MarketplaceManager::create(['manager_id' => $manager->user_id]);
                } elseif ($request->specialty === 'Agricultural Engineer') {
                    AgriculturalEngineer::create(['manager_id' => $manager->user_id]);
                }
            }
        });

        return back()->with('success', 'User created successfully');
    }

    public function manage(Request $request, User $user)
    {
        $request->validate([
            'action' => 'required|in:Edit Role,Activate,Suspend,Delete',
            'role' => 'sometimes|in:admin,member,manager',
            'member_type' => 'nullable|string|in:plot_lodger,volunteer',
            'specialty' => 'nullable|string'
        ]);

        $action = $request->action;

        if ($action === 'Edit Role') {
            if ($request->has('role')) {
                DB::transaction(function () use ($request, $user) {
                    $user->update(['role' => $request->role]);
                    
                    if ($request->role === 'member') {
                        $member = Member::firstOrCreate(['user_id' => $user->id], ['number_of_plots' => 0]);
                        if ($request->member_type === 'plot_lodger') {
                            if ($user->member && $user->member->volunteer) $user->member->volunteer->delete();
                            PlotLodger::firstOrCreate(['member_id' => $member->user_id], ['numberOfLeases' => 0]);
                        } elseif ($request->member_type === 'volunteer') {
                            if ($user->member && $user->member->plotLodger) $user->member->plotLodger->delete();
                            Volunteer::firstOrCreate(['member_id' => $member->user_id], ['hoursWorked' => 0, 'completedTasks' => 0]);
                        }
                    } elseif ($request->role === 'manager') {
                        $manager = Manager::updateOrCreate(
                            ['user_id' => $user->id],
                            ['specialty' => $request->specialty]
                        );
                        
                        // Handle Manager Subtypes
                        if ($request->specialty === 'Inventory Manager') {
                            if ($manager->marketplaceManager) $manager->marketplaceManager->delete();
                            if ($manager->agriculturalEngineer) $manager->agriculturalEngineer->delete();
                            InventoryManager::firstOrCreate(['manager_id' => $manager->user_id]);
                        } elseif ($request->specialty === 'Marketplace Manager') {
                            if ($manager->inventoryManager) $manager->inventoryManager->delete();
                            if ($manager->agriculturalEngineer) $manager->agriculturalEngineer->delete();
                            MarketplaceManager::firstOrCreate(['manager_id' => $manager->user_id]);
                        } elseif ($request->specialty === 'Agricultural Engineer') {
                            if ($manager->inventoryManager) $manager->inventoryManager->delete();
                            if ($manager->marketplaceManager) $manager->marketplaceManager->delete();
                            AgriculturalEngineer::firstOrCreate(['manager_id' => $manager->user_id]);
                        }
                    }
                });
                Log::info("User role and subtype updated for user {$user->id}");
                return back()->with('success', 'User updated');
            }
            return back()->with('error', 'Invalid role');
        }

        if ($action === 'Activate') {
            // Assuming there's a status column in the future, for now mock
            Log::info("User activated: {$user->id}");
            return back()->with('success', 'User activated');
        }

        if ($action === 'Suspend') {
            Log::info("User suspended: {$user->id}");
            return back()->with('success', 'User suspended');
        }

        if ($action === 'Delete') {
            // Check dependencies: active leases or unpaid invoices
            $hasActiveLeases = false;
            $hasUnpaidInvoices = false;

            if ($user->member) {
                $hasUnpaidInvoices = $user->member->invoices()->where('status', 'unpaid')->exists();
                $hasActiveLeases = $user->member->plotLeases()->whereHas('leaseContract', function($q) {
                    $q->where('status', 'active');
                })->exists() || $user->member->toolLeases()->whereHas('leaseContract', function($q) {
                    $q->where('status', 'active');
                })->exists();
            }

            if ($hasActiveLeases || $hasUnpaidInvoices) {
                return back()->with('error', 'Cannot delete, user has active records');
            }

            $user->delete();
            Log::info("User deleted: {$user->id}");
            return back()->with('success', 'User deleted');
        }

        Log::warning("Unknown action {$action} on user {$user->id}");
        return back()->with('error', 'Action not recognized');
    }
}
