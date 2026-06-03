<?php 
namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 

class Produk extends Model 
{ 
    use HasFactory;

    public $timestamps = true; 
    protected $table = "produk"; 

    // --- UBAH DI BAGIAN INI ---
    // Ganti atau tambahkan kolom yang diizinkan untuk di-update/simpan
    protected $fillable = [
        'kategori_id', 
        'user_id', 
        'nama_produk', 
        'detail', 
        'harga', 
        'stok', 
        'berat', 
        'foto', 
        'status'
    ];
    // Jika menggunakan $fillable, hapus baris protected $guarded = ['id'];
    // --------------------------

    public function kategori() 
    { 
        return $this->belongsTo(Kategori::class);
    } 

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    } 

    public function fotoProduk() 
    { 
        return $this->hasMany(FotoProduk::class); 
    } 
}