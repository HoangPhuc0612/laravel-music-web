<?php

namespace App\Http\Controllers;

use App\Http\Requests\MusicStoreRequest;
use App\Http\Requests\UpdateMusicRequest;
use App\Models\Music;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(Request $request){
        $user = Auth::user();
        $musics = Music::paginate(5);
        if(isset($request)){
            $search = $request->musicName;
            $musics = Music::where('name', 'like', '%' . $search . '%')->paginate(5);
            $musics->appends([
                'musicName' => $request->musicName
            ]);
        }
        $title = "Danh sách bài hát";
        return view('admin.list-music',compact('user','title','musics'));
    }
    public function them_bai_hat(){
        $user = Auth::user();
        $title = "Thêm bài hát";
        return view("admin.add",compact('user','title'));
    }
    public function them_bai_hat_vao_database(MusicStoreRequest $request){
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $slug = Str::slug($name);
            $newName = $slug . '.' . $ext;
            $filePath = public_path('musics/' . $newName);

            // Nếu tên file mới trùng với file khác
            if (file_exists($filePath)) {
                return redirect()->back()->withErrors('File này đã tồn tại trong thư mục musics');
            }

            // Lưu file mới
            $file->move(public_path('musics'), $newName);
        }

        $music = Music::create([
            'name' => $request->name,
            'artist' => $request->artist,
            'file_path' => $newName,
        ]);
        return redirect()->route('admin.index')->with('success', 'Thêm bài hát thành công');
    }
    public function sua_bai_hat($id){
        $music = Music::find($id);
        $user = Auth::user();
        $title = "Cập nhật bài hát";
        return view("admin.edit",compact('music','title','user'));
    }
    public function sua_bai_hat_vao_database(UpdateMusicRequest $request){
       $music = Music::findOrFail($request->id);

        // Nếu có file mới upload
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $slug = Str::slug($name);
            $newName = $slug . '.' . $ext;
            $filePath = public_path('musics/' . $newName);

            // Nếu tên file mới trùng với file khác
            if (file_exists($filePath) && $newName !== $music->file_path) {                
                return redirect()->back()->withErrors(['file_path'=>'File này đã tồn tại trong thư mục musics']);
            }

            // Xóa file cũ nếu tồn tại
            $oldFilePath = public_path('musics/' . $music->file_path);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }

            // Lưu file mới
            $file->move(public_path('musics'), $newName);

            $music->file_path = $newName;
        }

        // Cập nhật các trường khác
        $music->name = $request->name;
        $music->artist = $request->artist;

        // Lưu vào DB
        $music->save();

        return redirect()->route('admin.index')->with('success', 'Sửa bài hát thành công');
    }
    public function xoa_bai_hat($id){
        $music = Music::find($id);
        $oldFilePath = public_path('musics/' . $music->file_path);
        if (file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
        $music->delete();
        return redirect()->route('admin.index')->with('success','Xóa bài hát thành công');
    }
}
