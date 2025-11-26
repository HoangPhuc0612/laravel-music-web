<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.header')
</head>

<body>
    @include('layouts.nav')
    <div class="container d-flex justify-content-center align-items-center w-100 mt-5">
        <div class="card shadow p-4" style="width: 100%; max-width: 420px;">

            <h3 class="text-center mb-4">Đăng ký tài khoản</h3>

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action={{ route('signup') }} method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tên</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100 mt-2">Đăng ký</button>
            </form>

            <p class="text-center mt-3">
                Đã có tài khoản?
                <a href="/signin" class="text-primary">Đăng nhập</a>
            </p>

        </div>
    </div>
    @include('layouts.scripts')
</body>

</html>
