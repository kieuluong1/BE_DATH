<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangKiNguoiDungrequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'                 => "required|email|unique:nguoi_dungs,email",
            'password'              => "required|min:6|max:50|confirmed",
            'ho_ten'                => "required|min:2|max:100",
            'so_dien_thoai'         => "required|digits_between:10,11|unique:nguoi_dungs,so_dien_thoai",
            'can_cuoc_cong_dan'     => "required|digits_between:9,12|unique:nguoi_dungs,can_cuoc_cong_dan",
        ];
    }

    public function messages()
    {
        return [
            'email.required'                 => 'Email không được để trống',
            'email.email'                    => 'Email không đúng định dạng',
            'email.unique'                   => 'Email đã tồn tại',
            'password.required'              => 'Mật khẩu không được để trống',
            'password.min'                   => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.max'                   => 'Mật khẩu không được quá 50 ký tự',
            'password.confirmed'              => 'Mật khẩu xác nhận không khớp',
            'ho_ten.required'                => 'Họ tên không được để trống',
            'ho_ten.min'                     => 'Họ tên phải có ít nhất 2 ký tự',
            'ho_ten.max'                     => 'Họ tên không được quá 100 ký tự',
            'so_dien_thoai.required'         => 'Số điện thoại không được để trống',
            'so_dien_thoai.digits_between'    => 'Số điện thoại phải có 10 chữ số',
            'so_dien_thoai.unique'           => 'Số điện thoại đã tồn tại',
            'can_cuoc_cong_dan.required'     => 'Căn cước công dân không được để trống',
            'can_cuoc_cong_dan.digits_between'=> 'Căn cước công dân phải có 12 chữ số',
            'can_cuoc_cong_dan.unique'       => 'Căn cước công dân đã tồn tại',
        ];
    }
}
