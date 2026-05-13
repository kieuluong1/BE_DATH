@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-bed"></i>
        Quản lý phòng
    </div>
    <a href="/admin/phongs/create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Thêm phòng mới
    </a>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter Bar --}}
    <form method="GET" action="/admin/phongs">
        <div class="filter-bar">
            <div style="position:relative; flex:2; min-width:200px">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#475569;font-size:13px;pointer-events:none"></i>
                <input name="q" value="{{ $keyword ?? '' }}" placeholder="Tìm theo tên phòng..." style="padding-left:36px; width:100%" />
            </div>
            <select name="status" style="flex:1; min-width:160px; width:auto">
                <option value="">Tất cả tình trạng</option>
                <option value="1" {{ ($status ?? '') === '1' ? 'selected' : '' }}>✅ Còn phòng</option>
                <option value="0" {{ ($status ?? '') === '0' ? 'selected' : '' }}>❌ Hết phòng</option>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Lọc
            </button>
            <a href="/admin/phongs" class="btn btn-ghost">
                <i class="fa-solid fa-rotate-left"></i> Đặt lại
            </a>
        </div>
    </form>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-list" style="color:#818cf8"></i>
                Danh sách phòng
                <span class="badge badge-info" style="margin-left:6px">{{ count($list_phong) }} phòng</span>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hình ảnh</th>
                        <th>Tên phòng</th>
                        <th>Loại phòng</th>
                        <th>Diện tích</th>
                        <th>Giá phòng</th>
                        <th>Giá KM</th>
                        <th>Tình trạng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($list_phong as $phong)
                        <tr>
                            <td style="color:var(--text-muted);font-size:12px">{{ $phong->id }}</td>
                            <td>
                                <img class="room-img"
                                     src="{{ str_starts_with($phong->hinh_anh, '/storage') ? asset($phong->hinh_anh) : ($phong->hinh_anh ?: 'https://placehold.co/80x54/1e293b/475569?text=No+Img') }}"
                                     alt="{{ $phong->ten_phong }}"
                                     onerror="this.src='https://placehold.co/80x54/1e293b/475569?text=No+Img'">
                            </td>
                            <td>
                                <div class="room-name">{{ $phong->ten_phong }}</div>
                                <div class="room-type">Tầng {{ $phong->vi_tri ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $phong->ten_loai_phong }}</span>
                            </td>
                            <td style="color:var(--text-muted)">
                                {{ $phong->dien_tich ? $phong->dien_tich . ' m²' : '—' }}
                            </td>
                            <td>
                                <div class="price-main">{{ number_format($phong->gia_phong, 0, ',', '.') }}đ</div>
                            </td>
                            <td>
                                @if($phong->gia_khuyen_mai)
                                    <div style="color:#34d399;font-weight:600">{{ number_format($phong->gia_khuyen_mai, 0, ',', '.') }}đ</div>
                                @else
                                    <span style="color:var(--text-muted)">—</span>
                                @endif
                            </td>
                            <td>
                                @if((int)$phong->tinh_trang === 1)
                                    <span class="badge badge-success"><i class="fa-solid fa-circle" style="font-size:8px"></i> Còn phòng</span>
                                @else
                                    <span class="badge badge-danger"><i class="fa-solid fa-circle" style="font-size:8px"></i> Hết phòng</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap">
                                    {{-- Toggle tình trạng --}}
                                    <form method="POST" action="/admin/phongs/{{ $phong->id }}/tinh-trang" style="display:inline">
                                        @csrf
                                        @if((int)$phong->tinh_trang === 1)
                                            <input type="hidden" name="tinh_trang" value="0">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Tắt phòng">
                                                <i class="fa-solid fa-toggle-off"></i> Tắt
                                            </button>
                                        @else
                                            <input type="hidden" name="tinh_trang" value="1">
                                            <button type="submit" class="btn btn-sm btn-success" title="Mở phòng">
                                                <i class="fa-solid fa-toggle-on"></i> Mở
                                            </button>
                                        @endif
                                    </form>

                                    {{-- Sửa --}}
                                    <a href="/admin/phongs/{{ $phong->id }}/edit" class="btn btn-sm btn-ghost" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    {{-- Xóa --}}
                                    <form method="POST" action="/admin/phongs/{{ $phong->id }}/delete"
                                          style="display:inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Xóa phòng">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:48px;color:var(--text-muted)">
                                <i class="fa-solid fa-box-open" style="font-size:32px;display:block;margin-bottom:12px"></i>
                                Không tìm thấy phòng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
