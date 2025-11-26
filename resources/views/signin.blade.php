<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.header')
</head>

<body>
    @include('layouts.nav')
    <div class="container d-flex justify-content-center align-items-center w-100 mt-5">
        <div class="card shadow p-4" style="width: 100%; max-width: 420px;">

            <h3 class="text-center mb-4">Đăng nhập</h3>

            {{-- Thông báo thành công từ Signup --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/signin" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Đăng nhập</button>
            </form>

            <p class="text-center mt-3">
                Chưa có tài khoản?
                <a href="/signup" class="text-primary">Đăng ký ngay</a>
            </p>

        </div>
    </div>
    @include('layouts.scripts')
</body>

</html>
