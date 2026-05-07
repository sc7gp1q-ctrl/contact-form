<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index(){
        // お問い合わせフォームのビューを表示
        return view('index');
    }

    public function confirm(ContactRequest $request){
        // フォームから送信されたデータを取得
        $contact = $request->only(['name', 'email', 'tel', 'content']);
        // 確認画面にデータを渡す
        return view('confirm', compact('contact'));
    }

    public function store(ContactRequest $request){
        // フォームから送信されたデータを取得
        $contact = $request->only(['name', 'email', 'tel', 'content']);
        // データを保存する
        Contact::create($contact);
        // お問い合わせ完了画面を表示
        return view('thanks');
    }                                                                 

}
