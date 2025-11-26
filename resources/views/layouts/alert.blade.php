@if (session('success'))
    <div class="position-fixed" style="bottom: 20px; right: 20px; z-index: 9999;">
        <div class="toast" data-delay="3000">
            <div class="toast-header bg-success text-white">
                <strong class="mr-auto">Thông báo</strong>
                <button type="button" class="ml-2 mb-1 close" data-dismiss="toast">&times;</button>
            </div>
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="position-fixed" style="bottom: 20px; right: 20px; z-index: 9999;">
        <div class="toast" data-delay="3000">
            <div class="toast-header bg-danger text-white">
                <strong class="mr-auto">Lỗi</strong>
                <button type="button" class="ml-2 mb-1 close" data-dismiss="toast">&times;</button>
            </div>
            <div class="toast-body">
                {{ session('error') }}
            </div>
        </div>
    </div>
@endif
