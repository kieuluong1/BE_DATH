@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-star"></i>
        Quản lý đánh giá
    </div>
</div>

<div class="content">
    {{-- Alert --}}
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-xmark"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- FILTER --}}
    <div class="filter-row">
        <div class="filter-item">
            <label>Lọc theo số sao</label>
            <select onchange="location.href='/admin/reviews?rating=' + this.value">
                <option value="">Tất cả sao</option>
                <option value="5" {{ $rating == '5' ? 'selected' : '' }}>5 sao ⭐⭐⭐⭐⭐</option>
                <option value="4" {{ $rating == '4' ? 'selected' : '' }}>4 sao ⭐⭐⭐⭐</option>
                <option value="3" {{ $rating == '3' ? 'selected' : '' }}>3 sao ⭐⭐⭐</option>
                <option value="2" {{ $rating == '2' ? 'selected' : '' }}>2 sao ⭐⭐</option>
                <option value="1" {{ $rating == '1' ? 'selected' : '' }}>1 sao ⭐</option>
            </select>
        </div>
    </div>

    {{-- STATS --}}
    <div class="grid-6" style="display:grid; grid-template-columns:repeat(6,1fr); gap:12px; margin-bottom:24px;">
        @php
            $total = $list->count();
            $s5 = $list->where('so_sao', 5)->count();
            $s4 = $list->where('so_sao', 4)->count();
            $s3 = $list->where('so_sao', 3)->count();
            $s2 = $list->where('so_sao', 2)->count();
            $s1 = $list->where('so_sao', 1)->count();
        @endphp
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:24px; font-weight:800;">{{ $total }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">Tổng đánh giá</div>
        </div>
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:20px; font-weight:800; color:#fbbf24;">{{ $s5 }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">5 sao</div>
        </div>
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:20px; font-weight:800; color:#fbbf24;">{{ $s4 }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">4 sao</div>
        </div>
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:20px; font-weight:800; color:#fbbf24;">{{ $s3 }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">3 sao</div>
        </div>
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:20px; font-weight:800; color:#fbbf24;">{{ $s2 }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">2 sao</div>
        </div>
        <div class="card" style="padding:14px; text-align:center;">
            <div style="font-size:20px; font-weight:800; color:#fbbf24;">{{ $s1 }}</div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">1 sao</div>
        </div>
    </div>

    {{-- REVIEW LIST --}}
    @if($list->isEmpty())
    <div class="empty-state">
        <i class="fa-solid fa-star-half-stroke"></i>
        <h3>Không có đánh giá nào</h3>
        <p>Danh sách trống hoặc không có kết quả phù hợp</p>
    </div>
    @else
    @foreach($list as $item)
    <div class="review-card">
        <div class="review-header">
            <div class="review-user">
                @if($item->avatar_nguoi_dung)
                    <img src="{{ $item->avatar_nguoi_dung }}" alt="avatar" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                @else
                    <div class="review-avatar">{{ mb_substr($item->ten_nguoi_dung ?? 'U', 0, 1) }}</div>
                @endif
                <div>
                    <div class="review-user-name">{{ $item->ten_nguoi_dung ?? 'Người dùng' }}</div>
                    <div class="review-user-email">{{ $item->email_nguoi_dung ?? '' }}</div>
                </div>
            </div>
            <div style="text-align:right;">
                <div class="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $item->so_sao)
                            <i class="fa-solid fa-star"></i>
                        @else
                            <i class="fa-regular fa-star" style="color:#475569;"></i>
                        @endif
                    @endfor
                    <span style="margin-left:6px; font-weight:700; color:var(--text);">{{ $item->so_sao }}/5</span>
                </div>
                <div class="review-date" style="margin-top:4px;">{{ $item->ngay_danh_gia ?? '' }}</div>
            </div>
        </div>

        @php
            $phong = \App\Models\Phong::find($item->id_phong);
        @endphp
        @if($phong)
        <div class="review-room">
            <i class="fa-solid fa-bed"></i>
            {{ $phong->ten_phong ?? 'Phòng' }}
            <span style="margin-left:auto; font-size:11px;">{{ number_format($phong->gia_khuyen_mai ?? $phong->gia_phong, 0, ',', '.') }}đ</span>
        </div>
        @endif

        <div class="review-content">
            {{ $item->noi_dung ?? 'Không có nội dung' }}
        </div>

        <div style="margin-top:14px; display:flex; justify-content:flex-end;">
            <form action="/api/admin/xoa-danh-gia/{{ $item->id }}" method="POST" onsubmit="return confirm('Xóa đánh giá này? Hành động không thể hoàn tác.');">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-trash"></i> Xóa đánh giá
                </button>
            </form>
        </div>
    </div>
    @endforeach
    @endif
</div>
@endsection
