// ambil elemen yang dibutuhkan
const search = document.getElementById('search');
const tombolcari = document.getElementById('tombol-cari');
const container = document.getElementById('container');

// Tambahkan event ketika search diketik
search.addEventListener('keyup', function() {
    // buat object ajax
    const xhr = new XMLHttpRequest();
    // cek kesiapan ajax
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            container.innerHTML = xhr.responseText;
        }
    }
    // eksekusi ajax
    xhr.open('GET', 'mahasiswa.php?keyword=' + search.value, true);
    xhr.send();
});