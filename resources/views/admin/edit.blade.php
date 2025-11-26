@extends('admin.index')

@section('content')
    <div class="container p-3">
        <form action="{{ route('admin.edit_database', ['id' => $music->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $music->id }}">
            <div class="mb-3">
                <label class="form-label">Tên bài hát</label>
                <input type="text" name="name" class="form-control" value="{{ $music->name }}" required>
            </div>
            @if ($errors->has('name'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('name') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">Ca sĩ</label>
                <input type="text" name="artist" class="form-control" value="{{ $music->artist }}" required>
            </div>
            @if ($errors->has('artist'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('artist') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">File Ảnh (JPG, PNG, JPEG)</label>
                <input type="file" name="image" class="form-control" accept=".jpg, .png, .jpeg">
            </div>
            @if ($errors->has('image'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('image') }}</p>
            @endif
            <div class="mb-3">
                <label class="form-label">File nhạc (MP3, WAV, OGG)</label>
                <input type="file" name="file_path" class="form-control" accept=".mp3, .wav, .flac">
            </div>
            @if ($errors->has('file_path'))
                <p class="alert-danger" style="padding-left: 20px">{{ $errors->first('file_path') }}</p>
            @endif
            <button class="btn btn-primary">Cập nhật bài hát</button>
        </form>
    </div>
@endsection
