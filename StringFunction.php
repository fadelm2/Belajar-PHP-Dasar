<?php

// Menggabungkan semua elemen array menjadi satu string
// dengan pemisah koma (,)
var_dump(join(",", [10, 11, 12, 13, 14, 15]));
// Output: string(17) "10,11,12,13,14,15"


// Memecah string berdasarkan spasi (" ")
// Hasilnya berupa array
var_dump(explode(" ", "Fadel Muhammad AM"));
// Output:
// array(3) {
//   [0]=> "Fadel"
//   [1]=> "Muhammad"
//   [2]=> "AM"
// }


// Mengubah semua huruf menjadi huruf kecil (lowercase)
var_dump(strtolower("FADEL MUHAMMAD AM"));
// Output: "fadel muhammad am"


// Mengubah semua huruf menjadi huruf besar (uppercase)
var_dump(strtoupper("fadel muhammad am"));
// Output: "FADEL MUHAMMAD AM"


// Menghapus spasi di awal dan di akhir string
// Spasi di tengah TIDAK akan dihapus
var_dump(trim("        Fadel      Muhammad AM       "));
// Output: "Fadel      Muhammad AM"


// Mengambil sebagian string
// Parameter:
// 1. String asal
// 2. Posisi mulai (0 = karakter pertama)
// 3. Panjang karakter yang diambil
var_dump(substr("Fadel Muhammad AM", 0, 5));
// Output: "Fadel"