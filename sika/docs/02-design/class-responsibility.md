# Class Responsibility Matrix

| Class | Tanggung jawab | Data yang diketahui | Operasi publik |
|---|---|---|---|
| CivitasAkademika | Menyimpan identitas umum | nama, email (protected) | getNama(), getEmail(), labelIdentitas() |
| Mahasiswa | Merepresentasikan mahasiswa | nim, angkatan (private) | getNim(), getAngkatan(), labelIdentitas() |
| Dosen | Merepresentasikan dosen | nidn (private) | getNidn(), labelIdentitas() |
