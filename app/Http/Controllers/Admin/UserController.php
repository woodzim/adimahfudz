<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', \App\Http\Middleware\CheckAdmin::class]);
    }

    public function index()
    {
        // Gunakan paginate() bukan get() atau all()
        $users = User::where('id', '!=', auth()->id()) // Exclude current user
                     ->latest()
                     ->paginate(10); // Tentukan jumlah item per halaman
        
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $currentUser = Auth::user();
        
        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin === true) {
            $roles = ['admin' => 'Admin', 'writer' => 'Writer'];
        } else {
            $roles = ['writer' => 'Writer'];
        }
            
        return view('admin.users.create', compact('roles'));
    }

   public function store(Request $request)
    {
        $currentUser = Auth::user();
        
        Log::info('UserController store attempt', [
            'user' => $currentUser->id,
            'input_data' => $request->all()
        ]);
        
        // Validasi
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,writer'],
        ]);
        
        if ($validator->fails()) {
            Log::error('Validation failed', [
                'errors' => $validator->errors()->all()
            ]);
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }
        
        $validated = $validator->validated();
        
        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin !== true) {
            $validated['role'] = 'writer';
        }

        try {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'is_superadmin' => false,
            ]);
            
            Log::info('User created successfully', [
                'email' => $validated['email'],
                'role' => $validated['role']
            ]);
            
            return redirect()->route('admin.users.index')
                            ->with('success', 'Pengguna berhasil ditambahkan.');
            
        } catch (\Exception $e) {
            Log::error('User creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                            ->with('error', 'Gagal menambahkan pengguna: ' . $e->getMessage())
                            ->withInput();
        }
    }

    public function edit(User $user)
    {
        $currentUser = Auth::user();

        // Cegah edit diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Tidak dapat mengedit diri sendiri.');
        }

        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin !== true && $user->role === 'admin') {
            abort(403, 'Admin tidak dapat mengedit admin lain.');
        }

        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin === true) {
            $roles = ['admin' => 'Admin', 'writer' => 'Writer'];
        } else {
            $roles = ['writer' => 'Writer'];
        }
            
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();

        // Cegah update diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Tidak dapat mengupdate diri sendiri.');
        }

        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin !== true && $user->role === 'admin') {
            abort(403, 'Admin tidak dapat mengupdate admin lain.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,writer'],
        ]);

        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin !== true) {
            $validated['role'] = 'writer';
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
                        ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $currentUser = Auth::user();

        // Cegah hapus diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Tidak dapat menghapus diri sendiri.');
        }

        // Karena is_superadmin di-cast sebagai boolean, gunakan cek boolean
        if ($currentUser->is_superadmin !== true && $user->role === 'admin') {
            abort(403, 'Admin tidak dapat menghapus admin lain.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Pengguna berhasil dihapus.');
    }
}