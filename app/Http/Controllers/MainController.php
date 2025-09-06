<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Order;
use App\Models\Item;
use App\Models\Feed;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function getUser(?int $id = null) {
        if($id) {
            $user = User::find($id);
            return view('profile', $user);
        }
        else {
            $users = User::get();
            return view('users', $users);
        }
    }

    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email:rfc|unique:users',
            'password' => 'required|string|min:6|max:30',
            'role' => 'present'
        ], [
            'name' => 'Проверьте имя',
            'email' => 'Проверьте емейл',
            'password' => 'Проверьте пароль',
            'role' => 'Ошибка клиента'
        ]);
        if($validator->fails()) {
            return view('registration', ['errors' => $validator->errors()]);
        }
        $user = User::create($request->all());
        return view('login');
    }

    public function login(Request $request) {
        if(Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        else return view('login', ['err' => true]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended('/');
    }
}
