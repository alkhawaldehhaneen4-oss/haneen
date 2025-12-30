<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'password'   => 'required',
        ]);

        $user = DB::table('users')
            ->where('student_id', $request->student_id)
            ->first();

               if (!$user || $user->password_hash !== $request->password) {
            return back()->withErrors([
                'login' => 'الرقم الجامعي أو كلمة المرور غير صحيحة'
            ])->withInput();
        }

        Auth::loginUsingId($user->user_id);

        return redirect()->route('lectures');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}



