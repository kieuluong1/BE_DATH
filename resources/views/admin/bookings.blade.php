@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-calendar-check"></i>
        Quản lý đặt phòng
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
            <label>Lọc theo trạng thái</label>
            <select onchange="location.href='/admin/bookings?status=' + this.value">
                <option value="">Tất cả</option>
                <option value="cho_xac_nhan" {{ $status == 'cho_xac_nhan' ? 'selected' : '' }}>Chờ xác nhận đơn</option>
                <option value="cho_xac_nhan_thanh_toan" {{ $status == 'cho_xac_nhan_thanh_toan' ? 'selected' : '' }}>Chờ xác nhận TT</option>
                <option value="da_dat_coc" {{ $status == 'da_dat_coc' ? 'selected' : '' }}>Đã đặt cọc (30%)</option>
                <option value="da_thanh_toan" {{ $status == 'da_thanh_toan' ? 'selected' : '' }}>Đã thanh toán đủ</option>
                <option value="da_huy" {{ $status == 'da_huy' ? 'selected' : '' }}>Đã hủy</option>
            </select>
        </div>
    </div>

    {{-- STATS --}}
    <div style="width: 100%; margin-bottom: 24px;">
        @php
            $tong = $list->count();
            // Đơn chờ xác nhận (chưa đặt cọc, chưa thanh toán, chưa hủy)
            $cho = $list->where('da_huy', 0)->where('thanh_toan', 0)->where('da_dat_coc', 0)->where('trang_thai', '!=', 'cho_xac_nhan_thanh_toan')->count();
            // Đơn chờ xác nhận thanh toán (khách đã quét QR, chờ admin xác nhận)
            $choThanhToan = $list->where('trang_thai', 'cho_xac_nhan_thanh_toan')->count();
            // Đã đặt cọc (30%)
            $datCoc = $list->where('da_dat_coc', 1)->count();
            // Đã thanh toán đủ (100%)
            $thanhToan = $list->where('thanh_toan', 1)->count();
            // Đã hủy
            $huy = $list->where('da_huy', 1)->count();
        @endphp

        {{-- Stats Cards Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; width: 100%;">
            {{-- Tổng đơn --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border:1px solid #4c1d95; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(124,58,237,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#ffffff;">{{ $tong }}</div>
                    <div style="font-size:22px; opacity:0.7;">📋</div>
                </div>
                <div style="font-size:12px; color:#a5b4fc; font-weight:500;">Tổng đơn</div>
            </div>

            {{-- Chờ xác nhận đặt phòng --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #78350f 0%, #92400e 100%); border:1px solid #b45309; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(251,191,36,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#fbbf24;">{{ $cho }}</div>
                    <div style="font-size:22px; opacity:0.7;">⏳</div>
                </div>
                <div style="font-size:12px; color:#fcd34d; font-weight:500;">Chờ xác nhận đơn</div>
            </div>

            {{-- Chờ xác nhận thanh toán --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #854d0e 0%, #a16207 100%); border:1px solid #d97706; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(245,158,11,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#fbbf24;">{{ $choThanhToan }}</div>
                    <div style="font-size:22px; opacity:0.7;">💰</div>
                </div>
                <div style="font-size:12px; color:#fde68a; font-weight:500;">Chờ xác nhận TT</div>
            </div>

            {{-- Đã đặt cọc (30%) --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #164e63 0%, #0e7490 100%); border:1px solid #0891b2; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(34,211,238,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#22d3ee;">{{ $datCoc }}</div>
                    <div style="font-size:22px; opacity:0.7;">💳</div>
                </div>
                <div style="font-size:12px; color:#67e8f9; font-weight:500;">Đã đặt cọc (30%)</div>
            </div>

            {{-- Đã thanh toán đủ (100%) --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #14532d 0%, #166534 100%); border:1px solid #16a34a; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(52,211,153,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#34d399;">{{ $thanhToan }}</div>
                    <div style="font-size:22px; opacity:0.7;">✅</div>
                </div>
                <div style="font-size:12px; color:#6ee7b7; font-weight:500;">Đã thanh toán đủ</div>
            </div>

            {{-- Đã hủy --}}
            <div class="card" style="padding:20px; border-radius:12px; background:linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%); border:1px solid #dc2626; transition:all 0.3s ease; cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(248,113,113,0.3)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-size:28px; font-weight:800; color:#f87171;">{{ $huy }}</div>
                    <div style="font-size:22px; opacity:0.7;">❌</div>
                </div>
                <div style="font-size:12px; color:#fca5a5; font-weight:500;">Đã hủy</div>
            </div>
        </div>
    </div>

    {{-- BOOKING LIST --}}
    @if($list->isEmpty())
    <div class="empty-state">
        <i class="fa-solid fa-calendar-xmark"></i>
        <h3>Không có đơn đặt phòng nào</h3>
        <p>Danh sách trống hoặc không có kết quả phù hợp</p>
    </div>
    @else
    @foreach($list as $item)
    <div class="booking-card">
        <div class="booking-header">
            <div>
                <div class="booking-code">{{ $item->ma_dat_phong ?? '#' . $item->id }}</div>
                <div class="booking-customer" style="margin-top:6px;">{{ $item->khachHang->ho_ten ?? 'N/A' }}</div>
                <div class="booking-contact">{{ $item->khachHang->email ?? '' }} • {{ $item->khachHang->so_dien_thoai ?? '' }}</div>
            </div>
            <div style="text-align:right;">
                @php
                    // Xác định trạng thái chi tiết
                    $rawStatus = null;
                    $statusText = '';
                    $statusClass = '';
                    
                    if ((int) $item->da_huy === 1) {
                        $rawStatus = 'da_huy';
                        $statusText = 'Đã hủy';
                        $statusClass = 'status-da_huy';
                    } elseif ((int) $item->thanh_toan === 1) {
                        $rawStatus = 'da_thanh_toan';
                        $statusText = 'Đã thanh toán';
                        $statusClass = 'status-da_xac_nhan';
                    } elseif ((int) $item->da_dat_coc === 1) {
                        $rawStatus = 'da_dat_coc';
                        $statusText = 'Đã đặt cọc';
                        $statusClass = 'status-da_xac_nhan';
                    } elseif ($item->trang_thai === 'cho_xac_nhan_thanh_toan') {
                        $rawStatus = 'cho_xac_nhan_thanh_toan';
                        $statusText = 'Chờ xác nhận TT';
                        $statusClass = 'status-cho_xac_nhan';
                    } else {
                        $rawStatus = 'cho_xac_nhan';
                        $statusText = 'Chờ xác nhận';
                        $statusClass = 'status-cho_xac_nhan';
                    }
                @endphp
                <span class="{{ $statusClass }}">{{ $statusText }}</span>
                <div style="margin-top:8px; font-size:13px; color:var(--text-muted);">
                    <i class="fa-solid fa-user"></i> {{ $item->id_khach_hang }}
                </div>
            </div>
        </div>

        <div class="booking-dates">
            <div class="booking-date-item">
                <div class="booking-date-label">Ngày đến</div>
                <div class="booking-date-value">{{ $item->ngay_den ?? 'N/A' }}</div>
            </div>
            <div class="booking-date-item">
                <div class="booking-date-label">Ngày đi</div>
                <div class="booking-date-value">{{ $item->ngay_di ?? 'N/A' }}</div>
            </div>
            <div class="booking-date-item">
                <div class="booking-date-label">Người lớn</div>
                <div class="booking-date-value">{{ $item->so_nguoi_lon ?? 0 }}</div>
            </div>
            <div class="booking-date-item">
                <div class="booking-date-label">Trẻ em</div>
                <div class="booking-date-value">{{ $item->so_tre_em ?? 0 }}</div>
            </div>
        </div>

        {{-- Chi tiết phòng đã đặt --}}
        @if($item->chiTietDatPhong && $item->chiTietDatPhong->count() > 0)
        <div style="margin-top:16px; padding:16px; background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius:12px; border:1px solid #e2e8f0;">
            {{-- Header --}}
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; padding-bottom:8px; border-bottom:2px solid #4f46e5;">
                <div style="font-size:15px; font-weight:700; color:#1e293b; display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-door-open" style="color:#4f46e5; font-size:16px;"></i>
                    <span>Phòng đã đặt</span>
                    <span style="background:#4f46e5; color:white; padding:2px 10px; border-radius:20px; font-size:13px;">{{ $item->chiTietDatPhong->count() }} phòng</span>
                </div>
            </div>

            {{-- Danh sách phòng --}}
            @foreach($item->chiTietDatPhong as $chiTiet)
            <div style="display:flex; align-items:center; gap:14px; padding:12px; margin-bottom:8px; background:white; border-radius:10px; border:1px solid #e2e8f0; transition:all 0.2s ease;"
                 onmouseover="this.style.borderColor='#4f46e5'; this.style.boxShadow='0 4px 12px rgba(79,70,229,0.1)';"
                 onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                {{-- Ảnh phòng --}}
                @if($chiTiet->phong && $chiTiet->phong->hinh_anh)
                @php
                    $imgSrc = $chiTiet->phong->hinh_anh;
                    // Nếu là đường dẫn /storage/ thì dùng asset(), ngược lại giữ nguyên
                    if (str_starts_with($imgSrc, '/storage/')) {
                        $imgSrc = asset($imgSrc);
                    } elseif (!str_contains($imgSrc, 'http')) {
                        $imgSrc = asset($imgSrc);
                    }
                @endphp
                <img src="{{ $imgSrc }}"
                     style="width:56px; height:56px; border-radius:8px; object-fit:cover; border:2px solid #e2e8f0; flex-shrink:0; background:#f1f5f9;"
                     onerror="this.onerror=null; this.src='https://placehold.co/56x56/1e293b/475569?text=Room';"
                />
                @else
                <div style="width:56px; height:56px; border-radius:8px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; border:2px solid #e2e8f0; flex-shrink:0;">
                    <i class="fa-solid fa-bed" style="font-size:24px; color:#9ca3af;"></i>
                </div>
                @endif

                {{-- Thông tin phòng --}}
                <div style="flex:1; min-width:0;">
                    {{-- Tên phòng --}}
                    <div style="font-size:15px; font-weight:700; color:#111827; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $chiTiet->phong->ten_phong ?? 'Phòng #' . $chiTiet->id_phong }}
                    </div>

                    {{-- Thông tin chi tiết --}}
                    <div style="display:flex; align-items:center; gap:12px; margin-top:4px; flex-wrap:wrap;">
                        {{-- Vị trí --}}
                        <div style="display:flex; align-items:center; gap:4px; font-size:13px; color:#6b7280;">
                            <i class="fa-solid fa-layer-group" style="font-size:11px; color:#9ca3af;"></i>
                            <span>Tầng {{ $chiTiet->phong->vi_tri ?? '-' }}</span>
                        </div>

                        {{-- Giá --}}
                        <div style="display:flex; align-items:center; gap:4px; font-size:13px; font-weight:600; color:#059669;">
                            <i class="fa-solid fa-dollar-sign" style="font-size:11px;"></i>
                            <span>{{ number_format($chiTiet->gia_phong, 0, ',', '.') }}đ</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; margin-top:14px;">
            @php
                $tongTien = (float)($item->thanh_tien ?? 0);
                $soTienDaThanhToan = (float)($item->so_tien_da_thanh_toan ?? 0);
                $soTienConLai = max($tongTien - $soTienDaThanhToan, 0);
                
                // Lấy trạng thái từ trường trang_thai
                $trangThai = $item->trang_thai ?? 'pending_payment';
                $phuongThuc = $item->phuong_thuc_thanh_toan ?? '';
                $isOnline = in_array($phuongThuc, ['online', 'qr', 'banking']);
                $isCash = in_array($phuongThuc, ['cash', 'cod']);
                
                // Xác định trạng thái hiển thị
                $trangThaiText = '';
                $trangThaiClass = '';
                $trangThaiBg = '';
                
                switch($trangThai) {
                    case 'fully_paid':
                        $trangThaiText = 'Đã thanh toán';
                        $trangThaiClass = 'color:#16a34a;';
                        $trangThaiBg = 'rgba(16,185,129,0.15)';
                        break;
                    case 'deposit_paid':
                        $trangThaiText = 'Đã đặt cọc';
                        $trangThaiClass = 'color:#d97706;';
                        $trangThaiBg = 'rgba(217,119,6,0.15)';
                        break;
                    case 'pending_payment':
                        $trangThaiText = 'Chờ thanh toán';
                        $trangThaiClass = 'color:#dc2626;';
                        $trangThaiBg = 'rgba(220,38,38,0.15)';
                        break;
                    case 'confirmed':
                        $trangThaiText = 'Đã xác nhận';
                        $trangThaiClass = 'color:#2563eb;';
                        $trangThaiBg = 'rgba(37,99,235,0.15)';
                        break;
                    case 'cancelled':
                        $trangThaiText = 'Đã hủy';
                        $trangThaiClass = 'color:#6b7280;';
                        $trangThaiBg = 'rgba(107,114,128,0.15)';
                        break;
                    default:
                        $trangThaiText = 'Không xác định';
                        $trangThaiClass = 'color:#6b7280;';
                        $trangThaiBg = 'rgba(107,114,128,0.15)';
                }
            @endphp
            <div>
                <span style="font-size:12px; color:var(--text-muted);">Tổng tiền phòng:</span>
                <span class="booking-amount" style="margin-left:8px;">{{ number_format($tongTien, 0, ',', '.') }}đ</span>
            </div>
            <span style="font-size:12px; {{ $trangThaiClass }} background:{{ $trangThaiBg }}; padding:4px 10px; border-radius:6px; font-weight:600;">
                <i class="fa-solid fa-circle-check"></i> {{ $trangThaiText }}
            </span>
        </div>

        {{-- Thông tin thanh toán chi tiết --}}
        @if($soTienDaThanhToan > 0 || $trangThai !== 'pending_payment')
        <div style="display:flex; flex-direction:column; gap:8px; margin-top:12px; padding:14px; 
            @if($trangThai === 'fully_paid') 
                background:linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border:1px solid #bbf7d0;
            @elseif($trangThai === 'deposit_paid')
                background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border:1px solid #fde68a;
            @else
                background:linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border:1px solid #bae6fd;
            @endif
            border-radius:10px;">
            
            {{-- Header: Phương thức --}}
            <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:8px; border-bottom:1px dashed #d1d5db;">
                <div style="display:flex; align-items:center; gap:6px;">
                    @if($isOnline)
                        <i class="fa-solid fa-qrcode" style="color:#4f46e5; font-size:16px;"></i>
                        <span style="font-size:13px; font-weight:600; color:#4f46e5;">Thanh toán Online</span>
                    @elseif($isCash)
                        <i class="fa-solid fa-wallet" style="color:#d97706; font-size:16px;"></i>
                        <span style="font-size:13px; font-weight:600; color:#d97706;">Thanh toán Tiền mặt</span>
                    @else
                        <i class="fa-solid fa-credit-card" style="color:#6b7280; font-size:16px;"></i>
                        <span style="font-size:13px; font-weight:600; color:#6b7280;">Chưa chọn thanh toán</span>
                    @endif
                </div>
                @if($trangThai === 'deposit_paid' && $isCash)
                <span style="font-size:11px; color:#d97706; background:rgba(217,119,6,0.2); padding:2px 8px; border-radius:4px; font-weight:600;">
                    <i class="fa-solid fa-percentage"></i> Đặt cọc 30%
                </span>
                @endif
            </div>
            
            {{-- Chi tiết tiền --}}
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:12px; color:#166534; font-weight:600;">
                    <i class="fa-solid fa-money-bill-wave" style="margin-right:4px;"></i>
                    Đã trả
                </span>
                <span style="font-size:15px; color:#16a34a; font-weight:700;">
                    {{ number_format($soTienDaThanhToan, 0, ',', '.') }}đ
                </span>
            </div>
            
            @if($soTienConLai > 0 && $trangThai !== 'fully_paid')
            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:6px; border-top:1px dashed #86efac;">
                <span style="font-size:12px; color:#166534; font-weight:600;">
                    <i class="fa-solid fa-clock-rotate-left" style="margin-right:4px;"></i>
                    Còn lại
                    @if($isCash)
                        <span style="font-size:10px; color:#92400e;">(thanh toán tại Homestay)</span>
                    @else
                        <span style="font-size:10px; color:#92400e;">(chờ xác nhận)</span>
                    @endif
                </span>
                <span style="font-size:15px; color:#d97706; font-weight:700;">
                    {{ number_format($soTienConLai, 0, ',', '.') }}đ
                </span>
            </div>
            @endif
            
            @if($trangThai === 'fully_paid')
            <div style="display:flex; align-items:center; justify-content:center; gap:6px; padding:8px; background:rgba(22,163,74,0.15); border-radius:6px; margin-top:4px;">
                <i class="fa-solid fa-circle-check" style="color:#16a34a;"></i>
                <span style="font-size:13px; font-weight:700; color:#16a34a;">Đã thanh toán đầy đủ!</span>
            </div>
            @elseif($trangThai === 'deposit_paid' && $isCash)
            <div style="display:flex; align-items:center; gap:6px; padding:8px; background:rgba(217,119,6,0.1); border-radius:6px; margin-top:4px;">
                <i class="fa-solid fa-info-circle" style="color:#d97706;"></i>
                <span style="font-size:11px; color:#92400e; line-height:1.4;">
                    Đã đặt cọc ({{ number_format($soTienDaThanhToan, 0, ',', '.') }}đ), 
                    còn {{ number_format($soTienConLai, 0, ',', '.') }}đ thanh toán tại Homestay
                </span>
            </div>
            @endif
        </div>
        @endif

        <div class="booking-actions">
            {{-- ==================== ACTIONS THEO TRẠNG THÁI MỚI ==================== --}}

            {{-- 1. PENDING_PAYMENT + ONLINE: Chờ thanh toán (QR) - Admin xác nhận --}}
            @if($trangThai === 'pending_payment' && $isOnline)
                <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận khách đã thanh toán {{ number_format($tongTien, 0, ',', '.') }}đ qua QR/Online?');">
                    @csrf
                    <input type="hidden" name="trang_thai" value="fully_paid">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa-solid fa-check-double"></i> Xác nhận TT đủ
                    </button>
                </form>
                <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Từ chối thanh toán?');">
                    @csrf
                    <input type="hidden" name="trang_thai" value="cancelled">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-xmark"></i> Từ chối
                    </button>
                </form>
            @endif

            {{-- 1b. PENDING_PAYMENT + CASH: Chờ đặt cọc tiền mặt --}}
            @if($trangThai === 'pending_payment' && $isCash)
                <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận đã nhận đặt cọc tiền mặt?');">
                    @csrf
                    <input type="hidden" name="trang_thai" value="deposit_paid">
                    <button type="submit" class="btn btn-warning btn-sm">
                        <i class="fa-solid fa-wallet"></i> Xác nhận đặt cọc
                    </button>
                </form>
                <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Hủy đơn này?');">
                    @csrf
                    <input type="hidden" name="trang_thai" value="cancelled">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-xmark"></i> Hủy đơn
                    </button>
                </form>
            @endif

            {{-- 1c. PENDING_PAYMENT + KHÔNG CHỌN: Chưa chọn thanh toán --}}
            @if($trangThai === 'pending_payment' && !$isOnline && !$isCash)
                <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Hủy đơn này?');">
                    @csrf
                    <input type="hidden" name="trang_thai" value="cancelled">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-xmark"></i> Hủy đơn
                    </button>
                </form>
            @endif

            {{-- 2. DEPOSIT_PAID: Đã đặt cọc (Cash) - Admin xác nhận TT đủ --}}
            @if($trangThai === 'deposit_paid' && $isCash)
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <span style="font-size:12px; color:#d97706; background:rgba(217,119,6,0.1); padding:4px 10px; border-radius:4px; font-weight:600;">
                        <i class="fa-solid fa-wallet"></i> Đã đặt cọc
                    </span>
                    <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận khách đã thanh toán đủ {{ number_format($tongTien, 0, ',', '.') }}đ tại Homestay?');">
                        @csrf
                        <input type="hidden" name="trang_thai" value="fully_paid">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-flag-checkered"></i> Xác nhận TT đủ
                        </button>
                    </form>
                </div>
            @endif

            {{-- 3. DEPOSIT_PAID: Đã đặt cọc (Online) --}}
            @if($trangThai === 'deposit_paid' && $isOnline)
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <span style="font-size:12px; color:#4f46e5; background:rgba(79,70,229,0.1); padding:4px 10px; border-radius:4px; font-weight:600;">
                        <i class="fa-solid fa-qrcode"></i> Đã đặt cọc Online
                    </span>
                    <form action="/admin/bookings/{{ $item->id }}/trang-thai" method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận thanh toán đầy đủ {{ number_format($tongTien, 0, ',', '.') }}đ?');">
                        @csrf
                        <input type="hidden" name="trang_thai" value="fully_paid">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-check-double"></i> Xác nhận TT đủ
                        </button>
                    </form>
                </div>
            @endif

            {{-- 4. FULLY_PAID: Đã thanh toán đủ --}}
            @if($trangThai === 'fully_paid')
                <span style="font-size:12px; color:#16a34a; background:rgba(16,185,129,0.2); padding:6px 12px; border-radius:6px; font-weight:700;">
                    <i class="fa-solid fa-circle-check"></i> Đã thanh toán đủ
                </span>
            @endif

            {{-- 5. CONFIRMED: Đã xác nhận --}}
            @if($trangThai === 'confirmed')
                <span style="font-size:12px; color:#2563eb; background:rgba(37,99,235,0.2); padding:6px 12px; border-radius:6px; font-weight:700;">
                    <i class="fa-solid fa-check-circle"></i> Đã xác nhận
                </span>
            @endif

            {{-- 6. CANCELLED: Đã hủy --}}
            @if($trangThai === 'cancelled')
                <span style="font-size:12px; color:#6b7280; background:rgba(107,114,128,0.15); padding:6px 12px; border-radius:6px; font-weight:600;">
                    <i class="fa-solid fa-circle-xmark"></i> Đã hủy
                </span>
            @endif

            {{-- Nút xóa (áp dụng cho tất cả trạng thái trừ đã hủy) --}}
            @if($trangThai !== 'cancelled')
            <form action="/admin/bookings/{{ $item->id }}/xoa" method="POST" style="display:inline;" onsubmit="return confirm('Xóa đơn đặt phòng này? Hành động không thể hoàn tác.');">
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
