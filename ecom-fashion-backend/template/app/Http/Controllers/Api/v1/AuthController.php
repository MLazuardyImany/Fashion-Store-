<?php
namespace App\Http\Controllers\Api\v1;
use App\Http\Controllers\Controller;
use App\Models\{User,Cart};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function register(Request $r){
        $data = $r->validate([
            'name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6'
        ]);
        $user = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
        if (method_exists($user,'assignRole')) { $user->assignRole('customer'); }
        Cart::firstOrCreate(['user_id'=>$user->id]);
        Auth::login($user);
        return response()->json(['message'=>'registered'],201);
    }
    public function login(Request $r){
        $r->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($r->only('email','password'))) return response()->json(['message'=>'invalid'],422);
        $r->session()->regenerate();
        return response()->json(['message'=>'ok']);
    }
    public function logout(Request $r){ $r->session()->invalidate(); $r->session()->regenerateToken(); return ['message'=>'logged out']; }
    public function me(Request $r){ return $r->user()->load('roles'); }
}