@extends('admin.index')
@section('content')
    <form method="GET" action="{{ route('admin.index') }}" style="margin:20px 0px; padding:0px 10%">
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
    @include('layouts.alert')
    <div class="card">
        <!-- /.card-header -->
        <div class="card-body">
            <div id="example2_wrapper" class="dataTables_wrapper dt-bootstrap4">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="example2" class="table table-bordered table-hover dataTable dtr-inline"
                            aria-describedby="example2_info">
                            <thead>
                                <tr>
                                    <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1"
                                        colspan="1" aria-label="Rendering engine: activate to sort column ascending">
                                        ID</th>
                                    <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1"
                                        colspan="1" aria-label="Browser: activate to sort column ascending">Tên bài hát
                                    </th>
                                    <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1"
                                        colspan="1" aria-label="Browser: activate to sort column ascending">Tên ca sỹ
                                    </th>
                                    <th class="sorting" tabindex="0" aria-controls="example2" rowspan="1"
                                        colspan="1" aria-label="Platform(s): activate to sort column ascending">
                                        File bài hát</th>
                                    <th class="sorting sorting_asc" tabindex="0" aria-controls="example2" rowspan="1"
                                        colspan="1" aria-label="CSS grade: activate to sort column descending"
                                        aria-sort="ascending">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($musics as $music)
                                    <tr class="odd">
                                        <td style="width:30px">{{ $music->id }}</td>
                                        <td style="width:300px">{{ $music->name }}</td>
                                        <td style="width:fit-content">{{ $music->artist }}</td>
                                        <td style="width:fit-content">{{ $music->file_path }}</td>
                                        <td style="width:fit-content">
                                            <a class='btn btn-primary'
                                                href="{{ route('admin.edit', ['id' => $music->id]) }}"><i
                                                    class='fas fa-edit'></i></a>
                                            <form action="{{ route('admin.delete', ['id' => $music->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">
                                                    <i class='fas fa-window-close'></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" id="example2_info" role="status" aria-live="polite">Showing
                            {{ $musics->firstItem() }} to {{ $musics->lastItem() }}
                            of {{ $musics->total() }} entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                            {{ $musics->links() }}
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- /.card-body -->
        <a id="back-to-top" href="" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
            <i class="fas fa-chevron-up"></i>
        </a>
    </div>
@endsection
@section('scripts')
    <script>
        $('#example2').DataTable({
            paging: false,
            info: false,
        });
    </script>
@endsection
