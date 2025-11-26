<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MusicStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required',
            'artist'=>'required',
            'file_path'=>'required|mimes:mp3,wav,flac,ogg',
            'image'=>'required|mimes:jpg,png,jpeg'
        ];
    }
    public function messages() {
        return[
            'name.required'=>'Bạn cần nhập tên bài hát',
            'artist.required'=>'Bạn cần nhập tên ca sỹ',
            'file_path.required'=>'Bạn cần gửi file bài hát',
            'file_path.mimes'=>'Định dạng bài hát phải là mp3, wav, flac hoặc ogg',
            'image.required'=>'Bạn cần gửi file ảnh bài hát',
            'image.mimes'=>'Định dạng ảnh bài hát phải là jpg, png, jpeg',
        ];
    }
}
