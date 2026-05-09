<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    public function index(){
        // カテゴリーのデータを全件取得
        $categry_id = Category::select('id', 'content')->get();
        // お問い合わせフォームのビューを表示
        return view('index', compact('categry_id'));
    }
    public function confirm(ContactRequest $request){
        // フォームから送信されたデータを取得
        $contact = $request->only(['first_name', 'last_name', 'gender', 'email', 'tel', 'address', 'building', 'categry_id', 'detail']);
        // 確認画面にデータを渡す
        return view('confirm', compact('contact'));
    }

        public function store(ContactRequest $request){
        // フォームから送信されたデータを取得
        $contact = $request->only(['first_name', 'last_name', 'gender', 'email', 'tel', 'address', 'building', 'categry_id', 'detail']);
        // データを保存する
        Contact::create($contact);
        // お問い合わせ完了画面を表示
        return view('thanks');
    }


}
