@extends('admin.index')

@section('content')
    <div class="container p-3">
        <form action="{{ route('admin.add_database') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên bài hát</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            @if ($errors->has('name'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('name') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">Ca sĩ</label>
                <input type="text" name="artist" class="form-control" required>
            </div>
            @if ($errors->has('artist'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('artist') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">File Ảnh (JPG, PNG, JPEG)</label>
                <input type="file" name="image" class="form-control" accept=".jpg, .png, .jpeg" required>
            </div>
            @if ($errors->has('image'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('image') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">File nhạc (MP3, WAV, OGG)</label>
                <input type="file" name="file_path" class="form-control" accept=".mp3, .wav, .flac" required>
            </div>
            @if ($errors->has('file_path'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('file_path') }}</p>
            @endif
            <button class="btn btn-primary">Thêm bài hát</button>
        </form>
    </div>
@endsection
