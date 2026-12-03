<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //入力画面の表示
    public function showForm()
    {
        return view('contact.form');
    }

    //フォーム送信時の処理
    public function submit(Request $request)
    {
        //バリデーション（入力値の検証・不正データ遮断）
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        return view('contact.thanks', $validated);
    }
}