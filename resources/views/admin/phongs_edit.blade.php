@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-pen-to-square"></i>
        Chỉnh sửa phòng #{{ $phong->id }}
    </div>
    <div style="display:flex;gap:8px;align-items:center">
        <a href="/admin/phongs" class="btn btn-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Danh sách
        </a>
        {{-- Nút xóa phòng với confirm --}}
        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
            <i class="fa-solid fa-trash"></i>
            Xóa phòng
        </button>
    </div>
</div>

<div class="content">

    {{-- Alert success --}}
    @if(session('success'))
        <div class="alert alert-success" id="alertBox">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert errors --}}
    @if($errors->any())
        <div class="alert alert-danger" id="alertBox">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Vui lòng kiểm tra lại thông tin:</strong>
                <ul style="margin:6px 0 0 16px;padding:0">
                    @foreach($errors->all() as $e)
                        <li style="margin-top:2px">{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Room info summary card --}}
    <div style="display:flex;gap:16px;margin-bottom:20px;flex-wrap:wrap">
        <div class="card" style="flex:1;min-width:260px;padding:18px;display:flex;gap:14px;align-items:center">
            <img src="{{ str_starts_with($phong->hinh_anh, '/storage') ? asset($phong->hinh_anh) : ($phong->hinh_anh ?: 'https://placehold.co/80x60/1e293b/475569?text=No+Img') }}"
                 style="width:90px;height:64px;border-radius:10px;object-fit:cover;border:1px solid var(--border)"
                 onerror="this.src='https://placehold.co/80x60/1e293b/475569?text=No+Img'"
                 alt="room">
            <div>
                <div style="font-size:16px;font-weight:700;color:var(--text)">{{ $phong->ten_phong }}</div>
                <div style="margin-top:4px">
                    <span class="badge badge-info" style="font-size:11px">{{ $phong->ten_loai_phong }}</span>
                    @if((int)$phong->tinh_trang === 1)
                        <span class="badge badge-success" style="font-size:11px;margin-left:4px">Còn phòng</span>
                    @else
                        <span class="badge badge-danger" style="font-size:11px;margin-left:4px">Hết phòng</span>
                    @endif
                </div>
                <div style="margin-top:6px;font-size:13px;color:#34d399;font-weight:700">
                    {{ number_format($phong->gia_phong, 0, ',', '.') }}đ / đêm
                    @if($phong->gia_khuyen_mai > 0)
                        <span style="color:#94a3b8;font-weight:400;text-decoration:line-through;margin-left:6px;font-size:12px">
                            KM: {{ number_format($phong->gia_khuyen_mai, 0, ',', '.') }}đ
                        </span>
                    @endif
                </div>
                <div style="margin-top:4px;font-size:12px;color:var(--text-muted)">
                    <i class="fa-solid fa-ruler-combined" style="margin-right:4px;color:#818cf8"></i>{{ $phong->dien_tich }}m²
                    &nbsp;·&nbsp;
                    <i class="fa-solid fa-building" style="margin-right:4px;color:#818cf8"></i>Tầng {{ $phong->vi_tri ?? '—' }}
                </div>
            </div>
        </div>

        {{-- Quick actions card --}}
        <div class="card" style="padding:18px;display:flex;flex-direction:column;gap:10px;min-width:200px">
            <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px">Thao tác nhanh</div>

            {{-- Toggle tình trạng --}}
            <form method="POST" action="/admin/phongs/{{ $phong->id }}/tinh-trang">
                @csrf
                @if((int)$phong->tinh_trang === 1)
                    <input type="hidden" name="tinh_trang" value="0">
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%">
                        <i class="fa-solid fa-toggle-off"></i> Tắt phòng
                    </button>
                @else
                    <input type="hidden" name="tinh_trang" value="1">
                    <button type="submit" class="btn btn-success btn-sm" style="width:100%">
                        <i class="fa-solid fa-toggle-on"></i> Mở phòng
                    </button>
                @endif
            </form>

            {{-- Xem chi tiết --}}
            <a href="#" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center" target="_blank">
                <i class="fa-solid fa-eye"></i> Xem trước
            </a>
        </div>
    </div>

    {{-- ── MAIN EDIT FORM ── --}}
    <form method="POST" action="/admin/phongs/{{ $phong->id }}/update" id="editForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="tabs">
            <button type="button" class="tab-btn active" data-tab="tab1">
                <i class="fa-solid fa-circle-info"></i> Thông tin cơ bản
            </button>
            <button type="button" class="tab-btn" data-tab="tab2">
                <i class="fa-solid fa-tag"></i> Giá & Khuyến mãi
            </button>
            <button type="button" class="tab-btn" data-tab="tab3">
                <i class="fa-solid fa-image"></i> Mô tả & Hình ảnh
            </button>
        </div>

        {{-- ── TAB 1: Thông tin cơ bản ── --}}
        <div id="tab1" class="tab-panel active">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fa-solid fa-circle-info" style="color:#818cf8"></i>
                        Thông tin cơ bản
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Tên phòng <span style="color:#f87171">*</span></label>
                            <input name="ten_phong"
                                   value="{{ old('ten_phong', $phong->ten_phong) }}"
                                   placeholder="VD: Phòng Deluxe 101"
                                   required />
                            @error('ten_phong')
                                <div style="color:#f87171;font-size:12px;margin-top:4px">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Loại phòng <span style="color:#f87171">*</span></label>
                            <select name="loai_phong_id" required>
                                <option value="">-- Chọn loại phòng --</option>
                                @foreach($list_loai_phong as $lp)
                                    <option value="{{ $lp->id }}"
                                        {{ old('loai_phong_id', $phong->loai_phong_id) == $lp->id ? 'selected' : '' }}>
                                        {{ $lp->ten_loai_phong }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loai_phong_id')
                                <div style="color:#f87171;font-size:12px;margin-top:4px">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tình trạng <span style="color:#f87171">*</span></label>
                            <select name="tinh_trang" required>
                                <option value="1" {{ old('tinh_trang', $phong->tinh_trang) == '1' ? 'selected' : '' }}>
                                    ✅ Còn phòng
                                </option>
                                <option value="0" {{ old('tinh_trang', $phong->tinh_trang) == '0' ? 'selected' : '' }}>
                                    ❌ Hết phòng
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Vị trí (Tầng)</label>
                            <input name="vi_tri" type="number" min="0"
                                   placeholder="VD: 1, 2, 3..."
                                   value="{{ old('vi_tri', $phong->vi_tri) }}" />
                        </div>

                        <div class="form-group">
                            <label>Diện tích (m²)</label>
                            <input name="dien_tich" type="number" min="0" step="0.5"
                                   placeholder="VD: 35"
                                   value="{{ old('dien_tich', $phong->dien_tich) }}" />
                        </div>

                        <div class="form-group">
                            <label>Dịch vụ tóm tắt</label>
                            <input name="dich_vu"
                                   placeholder="VD: Wifi, Điều hòa, TV..."
                                   value="{{ old('dich_vu', $phong->dich_vu) }}" />
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <i class="fa-solid fa-circle-info" style="color:#818cf8"></i>
                                Mô tả ngắn; dịch vụ chi tiết quản lý theo loại phòng.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── TAB 2: Giá ── --}}
        <div id="tab2" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fa-solid fa-tag" style="color:#818cf8"></i>
                        Giá & Khuyến mãi
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Giá phòng (VND) <span style="color:#f87171">*</span></label>
                            <input name="gia_phong" type="number" min="0" required
                                   placeholder="VD: 500000"
                                   id="giaPhong"
                                   value="{{ old('gia_phong', $phong->gia_phong) }}"
                                   oninput="calcDiscount()" />
                            @error('gia_phong')
                                <div style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Giá khuyến mãi (VND)</label>
                            <input name="gia_khuyen_mai" type="number" min="0"
                                   placeholder="VD: 450000"
                                   id="giaKhuyenMai"
                                   value="{{ old('gia_khuyen_mai', $phong->gia_khuyen_mai) }}"
                                   oninput="calcDiscount()" />
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                Để trống nếu không có khuyến mãi.
                            </div>
                        </div>
                    </div>

                    {{-- Discount preview --}}
                    <div id="discountPreview" style="display:none;margin-top:12px;padding:14px 18px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);border-radius:12px">
                        <div style="font-size:13px;color:#6ee7b7;font-weight:600">
                            <i class="fa-solid fa-percent"></i>
                            Giảm <span id="discountPct" style="font-size:16px">0</span>% so với giá gốc
                        </div>
                        <div style="margin-top:4px;font-size:12px;color:var(--text-muted)">
                            Tiết kiệm: <span id="discountAmt" style="color:#34d399;font-weight:600">0đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── TAB 3: Mô tả & Hình ảnh ── --}}
        <div id="tab3" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fa-solid fa-image" style="color:#818cf8"></i>
                        Mô tả & Hình ảnh
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Chọn hình ảnh từ máy</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="hinh_anh_file" id="hinhAnhFile" accept="image/*" onchange="previewUploadImg(this)" />
                            <label for="hinhAnhFile" class="file-upload-label">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Chọn hình ảnh từ máy tính</span>
                            </label>
                        </div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:8px">
                            <i class="fa-solid fa-circle-info" style="color:#818cf8"></i>
                            Hỗ trợ: JPG, PNG, GIF, WEBP. Kích thước tối đa: 5MB
                        </div>
                        <div id="uploadPreviewWrap" style="margin-top:12px;display:none">
                            <img id="uploadPreview" style="max-width:300px;max-height:200px;border-radius:12px;border:2px solid var(--primary);object-fit:cover" alt="Preview">
                            <button type="button" onclick="removeUploadImg()" style="margin-top:8px;background:#fee2e2;color:#dc2626;border:1px solid #fecaca;padding:6px 12px;border-radius:6px;cursor:pointer">
                                <i class="fa-solid fa-trash"></i> Xóa ảnh
                            </button>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:16px">
                        <label>Hoặc nhập URL hình ảnh</label>
                        <div style="display:flex;gap:8px">
                            <input name="hinh_anh" id="imgUrl"
                                   placeholder="https://..."
                                   value="{{ old('hinh_anh', $phong->hinh_anh) }}"
                                   style="flex:1"
                                   oninput="previewImg(this.value)" />
                            <button type="button" class="btn btn-ghost btn-sm" onclick="previewImg(document.getElementById('imgUrl').value)">
                                <i class="fa-solid fa-eye"></i> Xem
                            </button>
                        </div>
                        <div style="margin-top:14px;position:relative" id="previewWrap">
                            <img id="imgPreview"
                                 src="{{ str_starts_with($phong->hinh_anh, '/storage') ? asset($phong->hinh_anh) : $phong->hinh_anh }}"
                                 style="max-width:360px;width:100%;border-radius:12px;border:1px solid var(--border);{{ $phong->hinh_anh ? '' : 'display:none' }}"
                                 alt="Preview"
                                 onerror="this.style.display='none'">
                            <button type="button" id="clearImgBtn"
                                    onclick="clearImg()"
                                    style="display:{{ $phong->hinh_anh ? 'flex' : 'none' }};position:absolute;top:8px;right:8px;background:rgba(0,0,0,0.6);border:none;border-radius:50%;width:28px;height:28px;align-items:center;justify-content:center;cursor:pointer;color:#fff">
                                <i class="fa-solid fa-xmark" style="font-size:12px"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Mô tả phòng</label>
                        <textarea name="mo_ta"
                                  placeholder="Nhập mô tả chi tiết về phòng..."
                                  style="min-height:150px">{{ old('mo_ta', $phong->mo_ta) }}</textarea>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:4px" id="charCount">
                            <span id="charNum">{{ strlen(old('mo_ta', $phong->mo_ta ?? '')) }}</span> ký tự
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── ACTION BUTTONS ── --}}
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:20px;flex-wrap:wrap">
            {{-- Trái: Xóa --}}
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                <i class="fa-solid fa-trash"></i>
                Xóa phòng này
            </button>

            {{-- Phải: Hủy + Lưu --}}
            <div style="display:flex;gap:8px">
                <a href="/admin/phongs" class="btn btn-ghost">
                    <i class="fa-solid fa-xmark"></i> Hủy
                </a>
                <button type="button" class="btn btn-ghost" onclick="resetForm()">
                    <i class="fa-solid fa-rotate-left"></i> Đặt lại
                </button>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </form>

    {{-- Hidden delete form --}}
    <form method="POST" action="/admin/phongs/{{ $phong->id }}/delete" id="deleteForm" style="display:none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Delete Confirm Modal --}}
    <div id="deleteModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:999;align-items:center;justify-content:center">
        <div style="background:#1e293b;border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:28px 32px;max-width:400px;width:90%;box-shadow:0 24px 60px rgba(0,0,0,0.5)">
            <div style="width:52px;height:52px;background:rgba(239,68,68,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <i class="fa-solid fa-trash" style="font-size:22px;color:#f87171"></i>
            </div>
            <h3 style="text-align:center;font-size:18px;font-weight:700;color:var(--text);margin-bottom:8px">Xác nhận xóa phòng</h3>
            <p style="text-align:center;color:var(--text-muted);font-size:14px;margin-bottom:20px">
                Bạn có chắc muốn xóa <strong style="color:var(--text)">{{ $phong->ten_phong }}</strong>?<br>
                Hành động này <span style="color:#f87171;font-weight:600">không thể hoàn tác</span>.
            </p>
            <div style="display:flex;gap:10px;justify-content:center">
                <button type="button" class="btn btn-ghost" onclick="closeDeleteModal()">
                    <i class="fa-solid fa-xmark"></i> Hủy bỏ
                </button>
                <button type="button" class="btn btn-danger" onclick="submitDelete()">
                    <i class="fa-solid fa-trash"></i> Xóa ngay
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Tab switching ──────────────────────────────────────────────
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');
        });
    });

    // Auto-jump to tab with validation error
    @if($errors->any())
    (function() {
        const errorFields = {
            tab1: ['ten_phong','loai_phong_id','tinh_trang','vi_tri','dien_tich','dich_vu'],
            tab2: ['gia_phong','gia_khuyen_mai'],
            tab3: ['hinh_anh','mo_ta'],
        };
        const errorKeys = @json($errors->keys());
        for (const [tab, fields] of Object.entries(errorFields)) {
            if (fields.some(f => errorKeys.includes(f))) {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
                document.querySelector('[data-tab="' + tab + '"]').classList.add('active');
                document.getElementById(tab).classList.add('active');
                break;
            }
        }
    })();
    @endif

    // ── Image preview ──────────────────────────────────────────────
    function previewImg(url) {
        const img = document.getElementById('imgPreview');
        const btn = document.getElementById('clearImgBtn');
        if (!url) { img.style.display = 'none'; btn.style.display = 'none'; return; }
        img.onload  = () => { img.style.display = 'block'; btn.style.display = 'flex'; };
        img.onerror = () => { img.style.display = 'none'; btn.style.display = 'none'; };
        img.src = url;
    }

    function clearImg() {
        document.getElementById('imgUrl').value = '';
        const img = document.getElementById('imgPreview');
        img.style.display = 'none';
        document.getElementById('clearImgBtn').style.display = 'none';
    }

    // ── Discount calculator ────────────────────────────────────────
    function calcDiscount() {
        const gia    = parseFloat(document.getElementById('giaPhong').value) || 0;
        const km     = parseFloat(document.getElementById('giaKhuyenMai').value) || 0;
        const wrap   = document.getElementById('discountPreview');
        if (km > 0 && km < gia) {
            const pct = Math.round((1 - km / gia) * 100);
            const amt = (gia - km).toLocaleString('vi-VN');
            document.getElementById('discountPct').textContent = pct;
            document.getElementById('discountAmt').textContent = amt + 'đ';
            wrap.style.display = 'block';
        } else {
            wrap.style.display = 'none';
        }
    }
    calcDiscount(); // run on load

    // ── Character counter for textarea ────────────────────────────
    const ta = document.querySelector('textarea[name="mo_ta"]');
    const cn = document.getElementById('charNum');
    if (ta && cn) {
        ta.addEventListener('input', () => { cn.textContent = ta.value.length; });
    }

    // ── Submit with loading state ──────────────────────────────────
    document.getElementById('editForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang lưu...';
    });

    // ── Reset form ────────────────────────────────────────────────
    function resetForm() {
        if (!confirm('Bạn có chắc muốn hoàn tác các thay đổi chưa lưu?')) return;
        document.getElementById('editForm').reset();
        const imgSrc = '{{ str_starts_with($phong->hinh_anh, '/storage') ? asset($phong->hinh_anh) : $phong->hinh_anh }}';
        previewImg(imgSrc);
        calcDiscount();
    }

    // ── Delete confirm modal ───────────────────────────────────────
    function confirmDelete() {
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    function submitDelete() {
        document.getElementById('deleteForm').submit();
    }

    // Close modal on backdrop click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // Auto-dismiss alert after 4s
    setTimeout(() => {
        const a = document.getElementById('alertBox');
        if (a) { a.style.transition = 'opacity 0.5s'; a.style.opacity = '0'; setTimeout(() => a.remove(), 500); }
    }, 4000);

    // ── Upload Image ─────────────────────────────────────────────────
    function previewUploadImg(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                alert('Vui lòng chọn file hình ảnh (JPG, PNG, GIF, WEBP)');
                input.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Kích thước file không được vượt quá 5MB');
                input.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('uploadPreview').src = e.target.result;
                document.getElementById('uploadPreviewWrap').style.display = 'block';
            };
            reader.readAsDataURL(file);
            document.getElementById('imgUrl').value = '';
            document.getElementById('imgPreview').style.display = 'none';
        }
    }

    function removeUploadImg() {
        document.getElementById('hinhAnhFile').value = '';
        document.getElementById('uploadPreview').src = '';
        document.getElementById('uploadPreviewWrap').style.display = 'none';
    }

    // Update phongUpdate controller
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const fileInput = document.getElementById('hinhAnhFile');
        const urlInput = document.getElementById('imgUrl').value;
        if (fileInput.files && fileInput.files[0]) {
            return true;
        }
    });
</script>

<style>
.file-upload-wrapper { position: relative; }
.file-upload-wrapper input[type="file"] {
    position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden;
}
.file-upload-label {
    display: flex; align-items: center; justify-content: center; gap: 10px;
    padding: 20px; border: 2px dashed var(--border); border-radius: 12px;
    background: var(--bg-secondary); cursor: pointer; transition: all 0.3s ease;
    font-size: 15px; color: var(--text-secondary);
}
.file-upload-label:hover {
    border-color: var(--primary); background: rgba(129, 140, 248, 0.1); color: var(--primary);
}
.file-upload-label i { font-size: 24px; }
</style>
@endsection
