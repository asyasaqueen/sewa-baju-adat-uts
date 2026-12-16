# ERD

```mermaid
erDiagram
    users ||--o{ penyewaan : membuat
    kategori ||--o{ baju : memiliki
    penyewaan ||--o{ detail_penyewaan : berisi
    baju ||--o{ detail_penyewaan : disewa
    penyewaan ||--o| pengembalian : diselesaikan
    users { bigint id PK
            string name
            string email
            string password
            string role }
    kategori { bigint id PK
               string nama }
    baju { bigint id PK
           bigint kategori_id FK
           string nama
           string ukuran
           int harga_per_hari
           int stok }
    penyewaan { bigint id PK
                bigint user_id FK
                date tanggal_sewa
                date tanggal_harus_kembali
                int total_harga
                string status }
    detail_penyewaan { bigint id PK
                       bigint penyewaan_id FK
                       bigint baju_id FK
                       int jumlah
                       int subtotal }
    pengembalian { bigint id PK
                   bigint penyewaan_id FK
                   date tanggal_kembali
                   int denda }
```
