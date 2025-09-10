<?php
session_start();
include_once '../config/database.php';

// Handle reset pengaturan
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    // Reset to default values
    $default_values = [
        'nama_aplikasi' => 'Aplikasi Kasir',
        'logo_aplikasi' => 'logo.png',
        'nama_bisnis' => 'Toko Serba Ada',
        'alamat_bisnis' => 'Jl. Merdeka No. 123, Jakarta',
        'telepon_bisnis' => '(021) 1234567',
        'footer_text' => '© 2023 Aplikasi Kasir'
    ];
    
    $query = "UPDATE pengaturan SET 
              nama_aplikasi = '{$default_values['nama_aplikasi']}', 
              logo_aplikasi = '{$default_values['logo_aplikasi']}', 
              nama_bisnis = '{$default_values['nama_bisnis']}', 
              alamat_bisnis = '{$default_values['alamat_bisnis']}', 
              telepon_bisnis = '{$default_values['telepon_bisnis']}', 
              footer_text = '{$default_values['footer_text']}' 
              WHERE id = 1";
    
    if (mysqli_query($koneksi, $query)) {
        // Return JSON response for AJAX
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Pengaturan berhasil direset ke default']);
            exit();
        } else {
            $_SESSION['success'] = "Pengaturan berhasil direset ke default";
        }
    } else {
        $error = "Error: " . mysqli_error($koneksi);
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $error]);
            exit();
        } else {
            $_SESSION['error'] = $error;
        }
    }
    
    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header("Location: ../pages/pengaturan.php");
        exit();
    }
}

if (isset($_POST['update_pengaturan'])) {
    $nama_aplikasi = anti_injection($_POST['nama_aplikasi']);
    $nama_bisnis = anti_injection($_POST['nama_bisnis']);
    $alamat_bisnis = anti_injection($_POST['alamat_bisnis']);
    $telepon_bisnis = anti_injection($_POST['telepon_bisnis']);
    $footer_text = anti_injection($_POST['footer_text']);
    
    // Get current settings first
    $query_current = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id = 1");
    $current = mysqli_fetch_assoc($query_current);
    
    // Handle upload logo
    $logo_aplikasi = $current['logo_aplikasi'];
    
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
            
            // Check file size (max 2MB)
            if ($_FILES["logo_aplikasi"]["size"] > 2097152) {
                $_SESSION['error'] = "Maaf, file terlalu besar. Maksimal 2MB.";
                header("Location: ../pages/pengaturan.php");
                exit();
            }
            
            // Allow certain file formats
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageFileType, $allowed_types)) {
                $_SESSION['error'] = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
                header("Location: ../pages/pengaturan.php");
                exit();
            }
            
            if (move_uploaded_file($_FILES["logo_aplikasi"]["tmp_name"], $target_file)) {
                $logo_aplikasi = $new_filename;
                // Hapus logo lama jika bukan logo default
                if ($current['logo_aplikasi'] != 'logo.png') {
                    @unlink($target_dir . $current['logo_aplikasi']);
                }
            } else {
                $_SESSION['error'] = "Maaf, terjadi error saat upload logo.";
                header("Location: ../pages/pengaturan.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "File yang diupload bukan gambar.";
            header("Location: ../pages/pengaturan.php");
            exit();
        }
    }
    
    // Update data pengaturan
    $query = "UPDATE pengaturan SET 
              nama_aplikasi = '$nama_aplikasi', 
              logo_aplikasi = '$logo_aplikasi', 
              nama_bisnis = '$nama_bisnis', 
              alamat_bisnis = '$alamat_bisnis', 
              telepon_bisnis = '$telepon_bisnis', 
              footer_text = '$footer_text' 
              WHERE id = 1";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Pengaturan berhasil diupdate";
        
        // Update session data if needed
        $_SESSION['app_name'] = $nama_aplikasi;
        
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($koneksi);
    }
    
    header("Location: ../pages/pengaturan.php");
    exit();
}
?>