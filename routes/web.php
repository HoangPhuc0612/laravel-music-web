<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get("/signup",function(){
        $title = "Đăng ký tài khoản Mysic";
        return view("signup",compact('title'));
    });
    Route::get("/signin",function(){
        $title = "Đăng nhập tài khoản Mysic";
        return view("signin",compact('title'));
    })->name("login");
    
    Route::post('/signup', [UserController::class, 'signup'])->name("signup");
    Route::post('/signin', [UserController::class, 'signin'])->name("signin");
});
Route::get("/",[UserController::class,'index'])->name("home");
Route::middleware('auth')->group(function () {
    
    Route::post('/logout', [UserController::class, 'signout'])->name('logout');
});
Route::middleware('loginAuth')->group(function () {
    Route::get("/admin",[AdminController::class,'index'])->name("admin.index");
    Route::get("/admin/add",[AdminController::class,'them_bai_hat'])->name("admin.add");
    Route::post("/admin/add",[AdminController::class,'them_bai_hat_vao_database'])->name("admin.add_database");
    Route::get("/admin/edit/{id}",[AdminController::class,'sua_bai_hat'])->name("admin.edit");
    Route::post("/admin/edit/{id}",[AdminController::class,'sua_bai_hat_vao_database'])->name("admin.edit_database");    
    Route::post("/admin/delete/{id}",[AdminController::class,'xoa_bai_hat'])->name("admin.delete");
});