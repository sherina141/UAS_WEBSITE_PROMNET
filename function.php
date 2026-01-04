<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(session_status()===PHP_SESSION_NONE) session_start();

$conn = mysqli_connect("localhost","root","","toko_sepatu");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

function query($sql){
    global $conn;
    $res = mysqli_query($conn,$sql);
    $rows = [];
    while($row = mysqli_fetch_assoc($res)){
        $rows[] = $row;
    }
    return $rows;
}

function login($data){
    global $conn;
    $email = mysqli_real_escape_string($conn,trim($data['email']));
    $password = $data['password'];

    $user = query("SELECT * FROM users WHERE email='$email'");
    if(count($user)!==1) return false;

    $u = $user[0];
    if($u['role']==='admin'){
        if($password!==$u['password']) return false;
    }else{
        if(!password_verify($password,$u['password'])) return false;
    }
    return $u;
}
function register($data){
    global $conn;
    $nama = htmlspecialchars($data['nama']);
    $email = htmlspecialchars($data['email']);
    $password = $data['password'];
    $password_confirm = $data['password_confirm'];

    if($password !== $password_confirm) return 0;

    $stmt = mysqli_prepare($conn,"SELECT email FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt)>0) return -1;

    $password_hash = password_hash($password,PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (nama,email,password,role) VALUES (?,?,?,'user')"
    );
    mysqli_stmt_bind_param($stmt,"sss",$nama,$email,$password_hash);
    mysqli_stmt_execute($stmt);

    return mysqli_stmt_affected_rows($stmt);
}
function getProduk(){ return query("SELECT * FROM produk"); }

function get_produk_lengkap(){
    $produk = getProduk();
    foreach($produk as &$p){
        $p['ukuran'] = query("SELECT * FROM produk_ukuran WHERE id_produk=".(int)$p['id_produk']);
    }
    return $produk;
}

function upload_gambar_admin(){
    if(!isset($_FILES['gambar'])) return false;
    $file = $_FILES['gambar'];
    if($file['error']===4) return false;

    $extValid = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    if(!in_array($ext,$extValid)) return false;
    if($file['size']>2000000) return false;

    $folder = __DIR__.'/assets/img/produk/';
    if(!is_dir($folder)) mkdir($folder,0755,true);
    $namaBaru = uniqid().'.'.$ext;
    move_uploaded_file($file['tmp_name'],$folder.$namaBaru);
    return $namaBaru;
}

function tambah_produk_admin($data){
    global $conn;
    $nama = htmlspecialchars($data['nama_produk']);
    $deskripsi = htmlspecialchars($data['deskripsi']);
    $harga = (int)$data['harga'];
    $kategori = (int)$data['id_kategori'];
    $gambar = upload_gambar_admin();
    if(!$gambar) return 0;

    $stmt = mysqli_prepare($conn,
        "INSERT INTO produk (nama_produk,deskripsi,harga,id_kategori,gambar) VALUES (?,?,?,?,?)"
    );
    mysqli_stmt_bind_param($stmt,"sssis",$nama,$deskripsi,$harga,$kategori,$gambar);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt);
}

function tambahPesanan($id_user, $cart, $metode) {
    global $conn;

    if (empty($cart)) {
        return false;
    }

    $id_user = (int)$id_user;
    $total_harga = 0;

    $conn->begin_transaction();

    try {
        foreach($cart as $item){
            $total_harga += ((int)$item['harga'] * (int)$item['qty']);
        }

        $status_transaksi = ($metode === 'Transfer') ? 'menunggu_pembayaran' : 'diproses';

        $stmt = $conn->prepare("INSERT INTO transaksi (id_user, total_harga, status, tanggal) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $id_user, $total_harga, $status_transaksi);
        $stmt->execute();
        $id_transaksi = $conn->insert_id;
        $stmt->close();

        foreach($cart as $item){
            $id_produk = (int)$item['id_produk'];
            $jumlah    = (int)$item['qty'];
            $harga     = (int)$item['harga'];
            
            $id_ukuran = isset($item['id_ukuran']) ? (int)$item['id_ukuran'] : 0;
            if($id_ukuran == 0){
                $check_ukuran = $conn->query("SELECT id_ukuran FROM produk_ukuran WHERE id_produk = $id_produk LIMIT 1");
                $uk = $check_ukuran->fetch_assoc();
                $id_ukuran = $uk['id_ukuran'] ?? 1;
            }

            $stmt2 = $conn->prepare("INSERT INTO detail_transaksi (id_transaksi, id_produk, id_ukuran, jumlah, harga) VALUES (?, ?, ?, ?, ?)");
            $stmt2->bind_param("iiiii", $id_transaksi, $id_produk, $id_ukuran, $jumlah, $harga);
            $stmt2->execute();
            $stmt2->close();
        }

        $status_pembayaran = ($metode === 'Transfer') ? 'Pending' : 'cod';
        $stmt3 = $conn->prepare("INSERT INTO pembayaran (id_pesanan, metode, status, tanggal) VALUES (?, ?, ?, NOW())");
        $stmt3->bind_param("iss", $id_transaksi, $metode, $status_pembayaran);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        return $id_transaksi;

    } catch (Exception $e) {
        $conn->rollback();
        die("Terjadi Kesalahan: " . $e->getMessage());
    }
}
function get_admin_orders() {
    global $conn;
    $sql = "
        SELECT 
            t.id_transaksi, t.status AS status_transaksi, t.tanggal,
            u.nama AS nama_pelanggan,
            dt.id_produk, dt.jumlah, dt.harga,
            pr.nama_produk,
            COALESCE(pb.metode, 'Belum Pilih') AS metode,
            COALESCE(pb.status, 'Pending') AS status_pembayaran
        FROM transaksi t
        JOIN users u ON u.id_user = t.id_user
        LEFT JOIN detail_transaksi dt ON dt.id_transaksi = t.id_transaksi -- GUNAKAN LEFT JOIN
        LEFT JOIN produk pr ON pr.id_produk = dt.id_produk
        LEFT JOIN pembayaran pb ON pb.id_pesanan = t.id_transaksi
        ORDER BY t.id_transaksi DESC
    ";

    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        die("Error pada Query: " . mysqli_error($conn));
    }

    $orders = [];
    while($row = mysqli_fetch_assoc($result)){
        $id = $row['id_transaksi'];
        if (!isset($orders[$id])) {
            $orders[$id] = [
                'id_transaksi' => $id,
                'nama_pelanggan' => $row['nama_pelanggan'],
                'status' => $row['status_transaksi'],
                'tanggal' => $row['tanggal'],
                'metode' => $row['metode'],
                'status_pembayaran' => $row['status_pembayaran'],
                'produk' => []
            ];
        }
        $orders[$id]['produk'][] = $row;
    }
    return array_values($orders);
}

function add_review($user_id,$produk_id,$rating,$komentar){
    global $conn;
    $rating=(int)$rating;
    $komentar=mysqli_real_escape_string($conn,$komentar);
    $conn->query("INSERT INTO review (id_user,id_produk,rating,komentar,tanggal) VALUES ($user_id,$produk_id,$rating,'$komentar',NOW())");
}
function get_reviews($produk_id){
    global $conn;
    $sql = "SELECT r.rating, r.komentar, u.nama AS nama_user 
            FROM review r 
            JOIN users u ON r.id_user = u.id_user 
            WHERE r.id_produk = " . (int)$produk_id . " 
            ORDER BY r.tanggal DESC";
    
    $res = $conn->query($sql);
    return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];
}
function get_total_terjual($id_produk){
    global $conn;
    $sql = "SELECT SUM(dt.jumlah) AS terjual 
            FROM detail_transaksi dt
            JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
            WHERE dt.id_produk = " . (int)$id_produk . " 
            AND t.status = 'selesai'";
            
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    return $row['terjual'] ?? 0;
}
function get_total_terjual_all(){
    $row = query("SELECT SUM(jumlah) AS total_terjual FROM detail_transaksi WHERE status='selesai'");
    return $row[0]['total_terjual']??0;
}

function hapus_produk($id) {
    global $conn;

    $cek = mysqli_query($conn, "
        SELECT id_produk 
        FROM detail_transaksi 
        WHERE id_produk = $id
        LIMIT 1
    ");

    if (mysqli_num_rows($cek) > 0) {
        return false;
    }

    mysqli_query($conn, "DELETE FROM produk WHERE id_produk = $id");

    return mysqli_affected_rows($conn) > 0;
}
?>
