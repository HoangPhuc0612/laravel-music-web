@extends('layouts.app')
@section('content')
    <div>
        <form method="GET" action="{{ route('home') }}" style="margin:20px 0px; padding:0px 10%">
            <div class="row">
                <div class="col-md-12">
                    <label for="search">Tìm kiếm</label>
                    <div class="input-group">
                        <input type="search" id="search" name="musicName" class="form-control form-control-lg"
                            placeholder="Nhập tên bài hát">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-lg btn-default">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>

                </div>


            </div>
        </form>
    </div>
    <div class="d-flex flex-wrap">
        @foreach ($musics as $music)
            <div class="card p-2 music-item m-2" data-file="{{ asset('musics/' . $music->file_path) }}"
                data-title="{{ $music->name }}" data-artist="{{ $music->artist }}"
                style="width: calc(20% - 20px); margin: 10px; cursor: pointer;">

                <img src="#" alt="{{ $music->name }}" class="card-img-top"
                    style="height: 150px; object-fit: cover;">

                <div class="card-body p-2">
                    <h6 class="mb-1">{{ $music->name }}</h6>
                    <small class="text-muted">{{ $music->artist }}</small>
                </div>
            </div>
        @endforeach
    </div>
    <div class="modal fade" id="myModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Màn hình nhỏ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Nội dung bạn muốn hiển thị ở đây.
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('footer')
    <footer
        style="position: fixed; bottom: 0; left: 0; width: 100%; background: white; z-index: 999; box-shadow: 0 -2px 8px rgba(0,0,0,0.1);">
        <div class="music-player">
            <img id="player-thumb" src="https://via.placeholder.com/60" alt="thumb">

            <div class="music-info">
                <h5 id="player-title">Tên bài hát</h5>
                <p id="player-artist">Ca sĩ</p>
            </div>

            <button id="play-btn">⏯</button>
        </div>

        <input type="range" id="seek-bar" value="0" min="0" max="100">

        <div class="time-box">
            <span id="current-time">00:00</span>
            <span id="duration-time">00:00</span>
        </div>

        <audio id="audio-player">
            <source id="audio-source" src="" type="audio/mpeg">
        </audio>

    </footer>
@endsection

@section('scripts')
    <script>
        const items = document.querySelectorAll('.music-item');
        const audio = document.getElementById('audio-player');
        const audioSource = document.getElementById('audio-source');

        const playBtn = document.getElementById('play-btn');
        const seekBar = document.getElementById('seek-bar');
        const currentTimeTxt = document.getElementById('current-time');
        const durationTxt = document.getElementById('duration-time');

        const titleEl = document.getElementById('player-title');
        const artistEl = document.getElementById('player-artist');
        const thumbEl = document.getElementById('player-thumb');

        function formatTime(sec) {
            let m = Math.floor(sec / 60);
            let s = Math.floor(sec % 60);
            return `${m.toString().padStart(2, "0")}:${s.toString().padStart(2, "0")}`;
        }

        // --- Click bài hát để phát ---
        items.forEach(item => {
            item.addEventListener('click', () => {
                const file = item.dataset.file;
                const title = item.dataset.title;
                const artist = item.dataset.artist;
                const thumb = item.dataset.thumb ?? "https://via.placeholder.com/60";

                audioSource.src = file;
                audio.load();
                audio.play();

                titleEl.innerText = title;
                artistEl.innerText = artist;
                thumbEl.src = thumb;

                playBtn.innerText = "⏸";
            });
        });

        // --- Nút Play / Pause ---
        playBtn.addEventListener('click', () => {
            if (audio.paused) {
                audio.play();
                playBtn.innerText = "⏸";
            } else {
                audio.pause();
                playBtn.innerText = "▶️";
            }
        });

        // --- Cập nhật thời gian & thanh tua ---
        audio.addEventListener('timeupdate', () => {
            if (audio.duration) {
                seekBar.value = (audio.currentTime / audio.duration) * 100;
                currentTimeTxt.innerText = formatTime(audio.currentTime);
                durationTxt.innerText = formatTime(audio.duration);
            }
        });

        // --- Tua bài ---
        seekBar.addEventListener('input', () => {
            if (audio.duration) {
                audio.currentTime = (seekBar.value / 100) * audio.duration;
            }
        });

        // --- Cập nhật duration khi file load ---
        audio.addEventListener('loadedmetadata', () => {
            durationTxt.innerText = formatTime(audio.duration);
        });
    </script>
@endsection
