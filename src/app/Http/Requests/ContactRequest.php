<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {   
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // バリデーション
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'integer', 'between:1,3'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'tel' => ['required', 'numeric', 'digits_between:10,11'],
            'address' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required'],
            'detail' => ['required', 'string', 'max:120'],
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => '名前は必須です。',
            'first_name.string' => '名前は文字列で入力してください。',
            'last_name.required' => '苗字は必須です。',
            'last_name.string' => '苗字は文字列で入力してください。',
            'gender.required' => '性別は必須です。',
            'gender.integer' => '性別は数字で入力してください。',
            'gender.between' => '性別は1から3の間で入力してください。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'tel.required' => '電話番号は必須です。',
            'tel.numeric' => '電話番号は数字で入力してください。',
            'tel.digits_between' => '電話番号は10桁または11桁で入力してください。',
            'address.required' => '住所は必須です。',
            'address.string' => '住所は文字列で入力してください。',
            'address.max' => '住所は255文字以内で入力してください。',
            'building.string' => '建物名は文字列で入力してください。',
            'building.max' => '建物名は255文字以内で入力してください。',
            'category_id.required' => 'お問い合わせの種類は選択必須です。',
            'detail.required' => 'お問い合わせ内容は必須です。',
            'detail.string' => 'お問い合わせ内容は文字列で入力してください。',
            'detail.max' => 'お問い合わせ内容は120文字以内で入力してください。',  
        ];
    }
}
