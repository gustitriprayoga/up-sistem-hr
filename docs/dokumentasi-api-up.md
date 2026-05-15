Login : https://sains.universitaspahlawan.ac.id/api/login
Membawa Parameter Username dan Password
Hasil :
{
"isSuccess": 200,
"message": "login berhasil!",
"id": 2416,
"username": "1855201011",
"role": "mahasiswa",
"email": "",
"token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiIsImp0aSI6IjRmMWcyM2ExMmFhIn0.eyJpc3MiOiJodHRwczpcL1wvc2FpbnMudW5pdmVyc2l0YXNwYWhsYXdhbi5hYy5pZCIsImF1ZCI6Imh0dHBzOlwvXC9zYWlucy51bml2ZXJzaXRhc3BhaGxhd2FuLmFjLmlkIiwianRpIjoiNGYxZzIzYTEyYWEiLCJpYXQiOjE3NzY0NTc3MDksImV4cCI6MTc3NjUwMDkwOSwidWlkIjoyNDE2fQ.pfDW1SMn85cqWeHjqN_J6_cmmUwkbg4vFgEe1wvFE58"
}

Login Berdasarkan Role Username Mahasiswa :
http://sains.universitaspahlawan.ac.id/api/mahasiswa?username={username}

Hasil :
{
"respon": "true",
"data": {
"nim": "1855201011",
"nama": "GUSTI TRI PRAYOGA",
"semester": null,
"status": null,
"prodi": "TEKNIK INFORMATIKA",
"fakultas": "FAKULTAS TEKNIK",
"sks": null
}
}

Login Berdasarkan Role Username Dosen :
http://sains.universitaspahlawan.ac.id/api/dosen?username{username}
Hasil :
{
"respon": "true",
"data": {
"nidn": "1004069002",
"nama": "RIZKI RAHMAWATI LESTARI, S.KM, M.Kes",
"prodi": "KESEHATAN MASYARAKAT",
"fakutlas": "FAKULTAS ILMU KESEHATAN"
}
}

Login Berdasarkan Role Username Pegawai :
http://sains.universitaspahlawan.ac.id/api/pegawai?username={username}
Hasil :
{
"respon": "true",
"data": {
"nip": "101029074",
"nama": "GUSTI TRI PRAYOGA",
"jabatan_struktural": null,
"jabatan_fungsional": null,
"devisi": "",
"unit_kerja": "Rektorat"
}
}

Cari Master Data :
Dengan Membawa Token Username Login Atau Default Username dan Password "1855201011"
Fakultas : https://sains.universitaspahlawan.ac.id/api/fakultas
Hasil :
{
"respon": "true",
"data": [
{
"id_sms": "FAI",
"nm_lemb": "FAKULTAS AGAMA ISLAM"
},

Program Studi : https://sains.universitaspahlawan.ac.id/api/prodi
Hasil :
{
"respon": "true",
"data": [
{
"id_sms": "13201",
"nm_lemb": "KESEHATAN MASYARAKAT",
"id_induk_sms": "FIK"
},

Pengelompokan :
$mappingJenjang = [
'86122' => 'S2',
'46201' => 'S1',
'61209' => 'S1',
'60206' => 'S1',
'13211' => 'S1',
'74201' => 'S1',
'14201' => 'S1',
'15201' => 'S1',
'13201' => 'S1',
'94202' => 'S1',
'88203' => 'S1',
'86207' => 'S1',
'86206' => 'S1',
'85201' => 'S1',
'84202' => 'S1',
'61212' => 'S1',
'54231' => 'S1',
'26201' => 'S1',
'55201' => 'S1',
'22201' => 'S1',
'15901' => 'Profesi',
'86906' => 'Profesi',
'14901' => 'Profesi',
'15301' => 'D4',
'15401' => 'D3',
'14401' => 'D3'
];

Cari Prodi Berdasarkan KodeFakultas : http://sains.universitaspahlawan.ac.id/api/prodifakultas?kodefakultas=FT

Cari List Pegawai :
http://sains.universitaspahlawan.ac.id/api/listpegawai?page=1

Cari List Dosen :
http://sains.universitaspahlawan.ac.id/api/listdosen?page=1

Cari List Mahasiswa :
http://sains.universitaspahlawan.ac.id/api/listmahasiswa?page=1

Cari List Mahasiswa Angkatan :
http://sains.universitaspahlawan.ac.id/api/listmahasiswa?angkatan=2024&page=2

Cari List Mahasiswa Berdasarkan Nim Dan List :
http://sains.universitaspahlawan.ac.id/api/listmahasiswa?nim={username}
