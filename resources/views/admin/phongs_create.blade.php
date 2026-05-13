@extends('admin.layouts.app')

@section('content')
<div class="topbar">
    <div class="page-title">
        <i class="fa-solid fa-plus-circle"></i>
        Thêm phòng mới
    </div>
    <a href="/admin/phongs" class="btn btn-ghost">
        <i class="fa-solid fa-arrow-left"></i>
        Quay lại danh sách
    </a>
</div>

<div class="content">
    <form method="POST" action="/admin/phongs/store" id="createForm" enctype="multipart/form-data">
        @csrf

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

        {{-- TAB 1: Thông tin cơ bản --}}
        <div id="tab1" class="tab-panel active">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-circle-info" style="color:#818cf8"></i> Thông tin cơ bản</div>
                </div>
                <div class="card-body">
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Tên phòng <span style="color:#f87171">*</span></label>
                            <input name="ten_phong" placeholder="VD: Phòng Deluxe 101"
                                   value="{{ old('ten_phong') }}" required />
                            @error('ten_phong')
                                <div style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Loại phòng <span style="color:#f87171">*</span></label>
                            <select name="loai_phong_id" required>
                                <option value="">-- Chọn loại phòng --</option>
                                @foreach($list_loai_phong as $lp)
                                    <option value="{{ $lp->id }}" {{ old('loai_phong_id') == $lp->id ? 'selected' : '' }}>
                                        {{ $lp->ten_loai_phong }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tình trạng <span style="color:#f87171">*</span></label>
                            <select name="tinh_trang" required>
                                <option value="1" {{ old('tinh_trang', '1') == '1' ? 'selected' : '' }}>✅ Còn phòng</option>
                                <option value="0" {{ old('tinh_trang') == '0' ? 'selected' : '' }}>❌ Hết phòng</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Vị trí (Tầng)</label>
                            <input name="vi_tri" type="number" min="0"
                                   placeholder="VD: 1, 2, 3..."
                                   value="{{ old('vi_tri') }}" />
                        </div>

                        <div class="form-group">
                            <label>Diện tích (m²)</label>
                            <input name="dien_tich" type="number" min="0" step="0.5"
                                   placeholder="VD: 35"
                                   value="{{ old('dien_tich') }}" />
                        </div>

                        <div class="form-group">
                            <label>Dịch vụ tóm tắt</label>
                            <input name="dich_vu" placeholder="VD: Wifi, Điều hòa, TV..."
                                   value="{{ old('dich_vu') }}" />
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <i class="fa-solid fa-circle-info" style="color:#818cf8"></i>
                                Đây là mô tả ngắn, dịch vụ chi tiết theo loại phòng.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: Giá --}}
        <div id="tab2" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-tag" style="color:#818cf8"></i> Giá & Khuyến mãi</div>
                </div>
                <div class="card-body">
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Giá phòng (VND) <span style="color:#f87171">*</span></label>
                            <input name="gia_phong" type="number" min="0"
                                   placeholder="VD: 500000"
                                   value="{{ old('gia_phong') }}" required />
                        </div>
                        <div class="form-group">
                            <label>Giá khuyến mãi (VND)</label>
                            <input name="gia_khuyen_mai" type="number" min="0"
                                   placeholder="VD: 450000"
                                   value="{{ old('gia_khuyen_mai') }}" />
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <i class="fa-solid fa-circle-info" style="color:#818cf8"></i>
                                Để trống nếu không có khuyến mãi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: Mô tả & Hình ảnh --}}
        <div id="tab3" class="tab-panel">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-image" style="color:#818cf8"></i> Mô tả & Hình ảnh</div>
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
                        <input name="hinh_anh" id="imgUrl"
                               placeholder="https://..."
                               value="{{ old('hinh_anh') }}"
                               oninput="previewImg(this.value)" />
                        <div id="imgPreviewWrap" style="margin-top:12px;display:none">
                            <img id="imgPreview" style="max-width:300px;border-radius:12px;border:1px solid var(--border);display:none" alt="Preview">
                        </div>
                    </div>
                    <div class="form-group" style="margin-top:16px">
                        <label>Mô tả phòng</label>
                        <textarea name="mo_ta" placeholder="Nhập mô tả chi tiết về phòng...">{{ old('mo_ta') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px">
            <a href="/admin/phongs" class="btn btn-ghost">
                <i class="fa-solid fa-xmark"></i> Hủy
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fa-solid fa-floppy-disk"></i> Lưu phòng
            </button>
        </div>
    </form>
</div>

<style>
.file-upload-wrapper {
    position: relative;
}
.file-upload-wrapper input[type="file"] {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    overflow: hidden;
}
.file-upload-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 20px;
    border: 2px dashed var(--border);
    border-radius: 12px;
    background: var(--bg-secondary);
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 15px;
    color: var(--text-secondary);
}
.file-upload-label:hover {
    border-color: var(--primary);
    background: rgba(129, 140, 248, 0.1);
    color: var(--primary);
}
.file-upload-label i {
    font-size: 24px;
}
</style>

<script>
    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');
        });
    });

    // Upload image preview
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

            // Clear URL input when file is selected
            document.getElementById('imgUrl').value = '';
            document.getElementById('imgPreview').style.display = 'none';
        }
    }

    // Remove uploaded image
    function removeUploadImg() {
        document.getElementById('hinhAnhFile').value = '';
        document.getElementById('uploadPreview').src = '';
        document.getElementById('uploadPreviewWrap').style.display = 'none';
    }

    // URL image preview
    function previewImg(url) {
        const img = document.getElementById('imgPreview');
        if (!url) { img.style.display = 'none'; return; }
        img.onload  = () => img.style.display = 'block';
        img.onerror = () => { img.style.display = 'none'; alert('URL hình ảnh không hợp lệ'); };
        img.src = url;

        // Clear file input when URL is entered
        document.getElementById('hinhAnhFile').value = '';
        document.getElementById('uploadPreviewWrap').style.display = 'none';
    }

    // Validate before submit
    document.getElementById('createForm').addEventListener('submit', function(e) {
        const fileInput = document.getElementById('hinhAnhFile');
        const urlInput = document.getElementById('imgUrl').value;

        // Nếu có chọn file thì xóa URL input để tránh conflict
        if (fileInput.files && fileInput.files[0]) {
            // File đã được chọn, form sẽ submit với multipart/form-data
            return true;
        }

        // Nếu không có file thì cần có URL
        if (!urlInput.trim()) {
            e.preventDefault();
            alert('Vui lòng chọn hình ảnh từ máy hoặc nhập URL hình ảnh');
            return false;
        }
    });

    // Show errors on the correct tab
    const errorFields = {
        tab1: ['ten_phong', 'loai_phong_id', 'tinh_trang', 'vi_tri', 'dien_tich', 'dich_vu'],
        tab2: ['gia_phong', 'gia_khuyen_mai'],
        tab3: ['hinh_anh', 'mo_ta'],
    };

    @if($errors->any())
        const errorKeys = @json($errors->keys());
        for (const [tab, fields] of Object.entries(errorFields)) {
            if (fields.some(f => errorKeys.includes(f))) {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
                document.querySelector('[data-tab="'+tab+'"]').classList.add('active');
                document.getElementById(tab).classList.add('active');
                break;
            }
        }
    @endif
</script>
@endsection
