<?php
 
namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }   
     
    public function registration(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role == 'admin') {
            return view('auth.registration');
        }
        return redirect("login")->withErrors('Kamu tidak memiliki akses registration page.');
    }
     
    public function postLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            // FIX: Regenerate session token setelah login berhasil
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role == 'admin') {
                // Pastikan route 'dashboardanak' atau '/dashboard' memang ada di web.php
                return redirect()->intended('/dashboard')
                            ->withSuccess('Kamu berhasil login sebagai Admin');
            } else {
                return redirect()->intended('/dashboard')
                            ->withSuccess('Kamu berhasil login');
            }
        }

        return redirect("login")->withErrors('Email/Password salah, coba lagi');
    }
     
    public function postRegistration(Request $request): RedirectResponse
    {  
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        $currentUser = Auth::user();
       
        $data = $request->all();
        $user = $this->create($data);
        
        Auth::login($currentUser);

        return redirect("success")->withSuccess('Berhasil membuat akun baru');
    }
    
    public function dashboard(): View|RedirectResponse
    {
        if(Auth::check()){
            return view('dashboard.dashboard');
        }
  
        return redirect("login")->withErrors('Oops! You do not have access to the dashboard');
    }
    
    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => $data['role']
      ]);
    }
    
    // FIX: Logout disesuaikan dengan standar Session Vercel
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
    
    public function dashboardAdmin(): View|RedirectResponse
    {
        if(Auth::check() && Auth::user()->role == 'admin'){
            return view('dashboard.dashboarduser');
        }

        return redirect("login")->withErrors('Kamu tidak memiliki akses dashboard admin.');
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,user'
        ]);

        try {
            $user = User::findOrFail($id);

            $user->update([
                'name' => $validatedData['name'],
                'role' => $validatedData['role']
            ]);

            return redirect()->back()->with('success', 'User updated successfully');
        } catch (\Exception $e) {
            \Log::error('User update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update user');
        }
    }

    public function destroy($userId)
    {
        try {
            $user = User::findOrFail($userId);
            $user->delete();
            
            return response()->json([
                'message' => 'User successfully deleted',
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete user',
                'status' => 'error'
            ], 500);
        }
    }

    public function show($id)
    {
        $user = User::with('children')->findOrFail($id);
        return view('detailuser', compact('user'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $users = User::where('name', 'LIKE', "%{$search}%")->get();
        return view('dashboard.dashboarduser', compact('users'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect('/success-update-profile')->with('success', 'Profile updated successfully');
    }

    public function settings()
    {
        return view('auth.settings');
    }
}