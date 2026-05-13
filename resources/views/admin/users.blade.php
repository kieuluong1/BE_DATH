@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-users"></i>
        Quản lý người dùng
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

    {{-- SEARCH --}}
    <div class="filter-row">
        <form action="/admin/users" method="GET" style="display:flex; gap:12px; width:100%; flex-wrap:wrap;">
            <div class="filter-item" style="flex:2; min-width:300px;">
                <label>Tìm kiếm</label>
                <input type="text" name="q" placeholder="Tìm theo tên, email, số điện thoại..." value="{{ $keyword ?? '' }}">
            </div>
            <div class="filter-item" style="flex:0; align-self:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                </button>
                <a href="/admin/users" class="btn btn-ghost" style="margin-left:8px;">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- STATS --}}
    <div class="grid-3" style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;">
        @php
            $tong = $list->count();
            $hoatDong = $list->where('tinh_trang', 1)->count();
            $khoa = $list->where('tinh_trang', 0)->count();
        @endphp
        <div class="card" style="padding:18px; text-align:center;">
            <div style="font-size:28px; font-weight:800; color:#818cf8;">{{ $tong }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Tổng người dùng</div>
        </div>
        <div class="card" style="padding:18px; text-align:center;">
            <div style="font-size:28px; font-weight:800; color:#34d399;">{{ $hoatDong }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Đang hoạt động</div>
        </div>
        <div class="card" style="padding:18px; text-align:center;">
            <div style="font-size:28px; font-weight:800; color:#f87171;">{{ $khoa }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Đã bị khóa</div>
        </div>
    </div>

    {{-- USER LIST --}}
    @if($list->isEmpty())
    <div class="empty-state">
        <i class="fa-solid fa-users-slash"></i>
        <h3>Không có người dùng nào</h3>
        <p>Không tìm thấy kết quả phù hợp</p>
    </div>
    @else
    @foreach($list as $item)
    <div class="user-card">
        <div class="user-avatar-lg">
            @if($item->anh_dai_dien)
                <img src="{{ $item->anh_dai_dien }}" alt="avatar">
            @else
                <div class="user-avatar-placeholder">{{ mb_substr($item->ho_ten ?? 'U', 0, 1) }}</div>
            @endif
        </div>

        <div class="user-info" style="flex:1; min-width:0;">
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span class="user-name">{{ $item->ho_ten ?? 'N/A' }}</span>
                @if((int) $item->is_admin === 1)
                    <span class="user-role-badge role-admin">Admin</span>
                @else
                    <span class="user-role-badge role-user">User</span>
                @endif
                @if((int) $item->tinh_trang === 0)
                    <span style="font-size:11px; padding:3px 8px; border-radius:4px; background:rgba(239,68,68,0.15); color:#f87171; font-weight:600;">
                        <i class="fa-solid fa-lock"></i> Đã khóa
                    </span>
                @endif
            </div>
            <div class="user-email">{{ $item->email ?? '' }}</div>
            <div class="user-phone">
                @if($item->so_dien_thoai)
                    <i class="fa-solid fa-phone" style="width:14px;"></i> {{ $item->so_dien_thoai }}
                @endif
                @if($item->dia_chi)
                    <span style="margin-left:12px;"><i class="fa-solid fa-location-dot" style="width:14px;"></i> {{ $item->dia_chi }}</span>
                @endif
            </div>
        </div>

        <div class="user-actions">
            {{-- Role toggle --}}
            @if((int) $item->is_admin === 1)
                <form action="/api/admin/cap-nhat-role-nguoi-dung/{{ $item->id }}" method="POST" onsubmit="return confirm('Hạ cấp tài khoản này xuống User?');" style="display:inline;">
                    @csrf
                    <input type="hidden" name="is_admin" value="0">
                    <button type="submit" class="btn btn-ghost btn-sm" title="Hạ cấp thành User">
                        <i class="fa-solid fa-user-minus"></i> Hạ thành User
                    </button>
                </form>
            @else
                
            @endif

            {{-- Lock / Unlock --}}
            @if((int) $item->tinh_trang === 1)
                <form action="/api/admin/khoa-nguoi-dung/{{ $item->id }}" method="POST" onsubmit="return confirm('Khóa tài khoản này?');" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-lock"></i> Khóa
                    </button>
                </form>
            @else
                <form action="/api/admin/mo-khoa-nguoi-dung/{{ $item->id }}" method="POST" onsubmit="return confirm('Mở khóa tài khoản này?');" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa-solid fa-unlock"></i> Mở khóa
                    </button>
                </form>
            @endif

            {{-- Delete --}}
            @if((int) $item->is_admin !== 1)
                <form action="/api/admin/xoa-nguoi-dung/{{ $item->id }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn người dùng này? Hành động không thể hoàn tác.');" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="color:#f87171; border-color:rgba(239,68,68,0.3);">
                        <i class="fa-solid fa-trash"></i> Xóa
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endforeach
    @endif
</div>
@endsection
