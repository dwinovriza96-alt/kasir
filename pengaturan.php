<?php
$current_page = 'pengaturan';
$page_title = 'Pengaturan Aplikasi';
include_once '../includes/header.php';
include_once '../includes/sidebar.php';
include_once '../includes/navitop.php';

// Ambil data pengaturan
$query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id = 1");
$pengaturan = mysqli_fetch_assoc($query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_pengaturan'])) {
    $nama_aplikasi = anti_injection($_POST['nama_aplikasi']);
    $nama_bisnis = anti_injection($_POST['nama_bisnis']);
    $alamat_bisnis = anti_injection($_POST['alamat_bisnis']);
    $telepon_bisnis = anti_injection($_POST['telepon_bisnis']);
    $footer_text = anti_injection($_POST['footer_text']);
    
    // Handle upload logo
    $logo_aplikasi = $pengaturan['logo_aplikasi'];
    
    if (!empty($_FILES['logo_aplikasi']['name'])) {
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($_FILES["logo_aplikasi"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["logo_aplikasi"]["tmp_name"]);
        if ($check !== false) {
            // Generate unique filename
            $new_filename = "logo_" . time() . "." . $imageFileType;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["logo_aplikasi"]["tmp_name"], $target_file)) {
                $logo_aplikasi = $new_filename;
                // Hapus logo lama jika bukan logo default
                if ($pengaturan['logo_aplikasi'] != 'logo.png') {
                    @unlink($target_dir . $pengaturan['logo_aplikasi']);
                }
                $_SESSION['success'] = "Logo berhasil diupload";
            } else {
                $_SESSION['error'] = "Maaf, terjadi error saat upload logo";
            }
        } else {
            $_SESSION['error'] = "File yang diupload bukan gambar";
        }
    }
    
    // Update data pengaturan
    $query_update = "UPDATE pengaturan SET 
                    nama_aplikasi = '$nama_aplikasi', 
                    logo_aplikasi = '$logo_aplikasi', 
                    nama_bisnis = '$nama_bisnis', 
                    alamat_bisnis = '$alamat_bisnis', 
                    telepon_bisnis = '$telepon_bisnis', 
                    footer_text = '$footer_text' 
                    WHERE id = 1";
    
    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['success'] = "Pengaturan berhasil diupdate";
        // Refresh data
        header("Location: pengaturan.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Aplikasi</h1>
        <div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="resetPengaturan()">
                <i class="fas fa-undo fa-sm"></i> Reset Default
            </button>
            <button type="submit" form="pengaturanForm" class="btn btn-primary btn-sm">
                <i class="fas fa-save fa-sm"></i> Simpan Pengaturan
            </button>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengaturan Umum</h6>
                </div>
                <div class="card-body">
                    <form id="pengaturanForm" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_aplikasi" class="font-weight-bold">Nama Aplikasi</label>
                                    <input type="text" class="form-control" id="nama_aplikasi" name="nama_aplikasi" 
                                           value="<?php echo htmlspecialchars($pengaturan['nama_aplikasi']); ?>" 
                                           required placeholder="Masukkan nama aplikasi">
                                    <small class="form-text text-muted">Nama yang ditampilkan di title browser</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="nama_bisnis" class="font-weight-bold">Nama Bisnis/Perusahaan</label>
                                    <input type="text" class="form-control" id="nama_bisnis" name="nama_bisnis" 
                                           value="<?php echo htmlspecialchars($pengaturan['nama_bisnis']); ?>" 
                                           required placeholder="Masukkan nama bisnis">
                                    <small class="form-text text-muted">Nama bisnis yang dicetak di invoice</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="telepon_bisnis" class="font-weight-bold">Telepon Bisnis</label>
                                    <input type="text" class="form-control" id="telepon_bisnis" name="telepon_bisnis" 
                                           value="<?php echo htmlspecialchars($pengaturan['telepon_bisnis']); ?>" 
                                           placeholder="Masukkan nomor telepon">
                                    <small class="form-text text-muted">Nomor telepon customer service</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="logo_aplikasi" class="font-weight-bold">Logo Aplikasi</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="logo_aplikasi" name="logo_aplikasi" 
                                               accept="image/*" onchange="previewLogo(this)">
                                        <label class="custom-file-label" for="logo_aplikasi">Pilih file logo...</label>
                                    </div>
                                    <small class="form-text text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
                                    <div class="mt-2" id="logo-preview-container"></div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="font-weight-bold">Logo Saat Ini</label>
                                    <div class="text-center">
                                        <img src="../assets/images/<?php echo $pengaturan['logo_aplikasi']; ?>?v=<?php echo time(); ?>" 
                                             alt="Logo Aplikasi" id="currentLogo" 
                                             class="img-thumbnail" style="max-height: 120px;">
                                        <div class="mt-2">
                                            <small class="text-muted"><?php echo $pengaturan['logo_aplikasi']; ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="alamat_bisnis" class="font-weight-bold">Alamat Bisnis</label>
                                    <textarea class="form-control" id="alamat_bisnis" name="alamat_bisnis" 
                                              rows="3" placeholder="Masukkan alamat lengkap bisnis"><?php echo htmlspecialchars($pengaturan['alamat_bisnis']); ?></textarea>
                                    <small class="form-text text-muted">Alamat lengkap yang dicetak di invoice</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="footer_text" class="font-weight-bold">Footer Text</label>
                                    <input type="text" class="form-control" id="footer_text" name="footer_text" 
                                           value="<?php echo htmlspecialchars($pengaturan['footer_text']); ?>" 
                                           placeholder="Masukkan teks footer">
                                    <small class="form-text text-muted">Teks yang ditampilkan di footer aplikasi</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-4">
                            <button type="submit" name="update_pengaturan" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Simpan Pengaturan
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-lg" onclick="resetForm()">
                                <i class="fas fa-times me-2"></i>Reset Form
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Preview Aplikasi</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="../assets/images/<?php echo $pengaturan['logo_aplikasi']; ?>?v=<?php echo time(); ?>" 
                             alt="Logo Preview" id="logoPreview" class="img-fluid" style="max-height: 80px;">
                        <h5 class="mt-2" id="namaAplikasiPreview"><?php echo $pengaturan['nama_aplikasi']; ?></h5>
                    </div>
                    
                    <div class="border p-3 mb-3">
                        <h6 class="font-weight-bold">Invoice Preview:</h6>
                        <div class="small">
                            <strong><?php echo $pengaturan['nama_bisnis']; ?></strong><br>
                            <span id="alamatPreview"><?php echo nl2br($pengaturan['alamat_bisnis']); ?></span><br>
                            Telp: <?php echo $pengaturan['telepon_bisnis']; ?>
                        </div>
                    </div>
                    
                    <div class="border p-3">
                        <h6 class="font-weight-bold">Footer Preview:</h6>
                        <div class="text-center small text-muted">
                            <?php echo $pengaturan['footer_text']; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span>PHP Version:</span>
                            <span><?php echo phpversion(); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Database:</span>
                            <span>MySQL</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Server:</span>
                            <span><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Update:</span>
                            <span><?php echo date('d/m/Y H:i:s'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>

<script>
// Preview logo sebelum upload
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (input.files[0].size > maxSize) {
            alert('Ukuran file terlalu besar. Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        reader.onload = function(e) {
            $('#logo-preview-container').html(`
                <div class="alert alert-info p-2">
                    <small>Preview Logo Baru:</small>
                    <img src="${e.target.result}" class="img-thumbnail mt-2" style="max-height: 80px;">
                    <div class="mt-1">
                        <small class="text-muted">${input.files[0].name} (${formatFileSize(input.files[0].size)})</small>
                    </div>
                </div>
            `);
        }
        reader.readAsDataURL(input.files[0]);
        
        // Update filename label
        const fileName = input.files[0].name;
        $(input).next('.custom-file-label').html(fileName);
    }
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Reset form ke nilai semula
function resetForm() {
    if (confirm('Yakin ingin mengembalikan nilai form ke semula?')) {
        document.getElementById('pengaturanForm').reset();
        $('#logo-preview-container').empty();
        $('.custom-file-label').html('Pilih file logo...');
    }
}

// Reset pengaturan ke default
function resetPengaturan() {
    if (confirm('Yakin ingin mengembalikan semua pengaturan ke nilai default?\\n\\nTindakan ini tidak dapat dibatalkan!')) {
        // Show loading
        const button = $(this);
        const originalText = button.html();
        button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
        
        // Send AJAX request
        $.ajax({
            url: '../actions/pengaturan_actions.php?action=reset',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    showNotification(response.message, 'error');
                    button.html(originalText);
                }
            },
            error: function() {
                showNotification('Terjadi kesalahan saat reset pengaturan', 'error');
                button.html(originalText);
            }
        });
    }
}

// Real-time preview
$(document).ready(function() {
    // Nama aplikasi preview
    $('#nama_aplikasi').on('input', function() {
        $('#namaAplikasiPreview').text($(this).val());
    });
    
    // Alamat preview
    $('#alamat_bisnis').on('input', function() {
        $('#alamatPreview').text($(this).val());
    });
    
    // Footer text preview
    $('#footer_text').on('input', function() {
        $('.card-footer .text-center').html($(this).val());
    });
    
    // Form validation
    $('#pengaturanForm').on('submit', function(e) {
        const namaAplikasi = $('#nama_aplikasi').val().trim();
        const namaBisnis = $('#nama_bisnis').val().trim();
        
        if (!namaAplikasi || !namaBisnis) {
            e.preventDefault();
            showNotification('Nama aplikasi dan nama bisnis harus diisi', 'error');
            return false;
        }
        
        // Show loading
        $('button[type="submit"]').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...');
    });
});

// Show notification function
function showNotification(message, type = 'success') {
    const toast = $(`
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `);
    
    $('.toast-container').append(toast);
    const bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    // Remove toast after hidden
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}
</script>

<!-- Toast container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999"></div>