<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function register(){
        return view('auth.register');
    }

    public function store(AuthRequest $request){
        // フォームから送信されたデータを取得
        $users = $request->only(['name', 'email', 'password']);
        $users['password'] = Hash::make($users['password']);
        // データを保存する
        User::create($users);
        // ログイン画面を表示 TODO:登録完了画面を作成する
        return view('auth.login');
    }

    public function login(Request $request)
    {
        return view('auth.login');
    }
    public function authenticate(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            // 認証に成功した場合の処理
            return redirect()->intended('/admin');
        }

        // 認証に失敗した場合の処理
        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ]);
    }


}
