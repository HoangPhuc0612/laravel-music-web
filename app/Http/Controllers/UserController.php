<?php

namespace App\Http\Controllers;

use App\Models\Music;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{    
    public function signin(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        // Kiểm tra email và password
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Sai email hoặc mật khẩu'],
            ]);
        }
        if(Auth::attempt($request->only('email','password'))) {
            if(Auth::user()->role=="admin"){
                return redirect()->route('admin.index');
            }
            return redirect()->route('home');
        }
    }
    public function signup(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('signin');
    }
    public function signout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken(); 
        return redirect()->route("home")->with('success', 'Bạn đã đăng xuất thành công.');
    }
    public function index(Request $request){
        $musics = Music::all();
        if(isset($request)){
            $search = $request->musicName;
            $musics = Music::where('name', 'like', '%' . $search . '%')->get();            
        }
        return view('music-index', compact('musics'));
    }
}
