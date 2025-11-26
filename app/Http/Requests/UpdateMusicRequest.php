<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMusicRequest extends FormRequest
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
            'file_path'=>'mimes:mp3,wav,flac,ogg',
            'image'=>'mimes:jpg,png,jpeg'
        ];
    }
    public function messages() {
        return[
            'name.required'=>'Bạn cần nhập tên bài hát',
            'artist.required'=>'Bạn cần nhập tên ca sỹ',
            'file_path.mimes'=>'Định dạng bài hát phải là mp3, wav, flac hoặc ogg',
            'image.mimes'=>'Định dạng ảnh bài hát phải là jpg, png, jpeg',
        ];
    }
}
