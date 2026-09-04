### User / Siswa: 

Notes: 
1. Status: 
- Pending (Menunggu Peminjaman) 
- Loaning (Peminjaman buku berjalan) 
- Loaned (Buku sudah Dikembalikan) 
- Overdue (Buku melebihi batas waktu pinjam)

2. QR Code / Kode Unik yang didapatkan tidak hilang di status Loaning, karena pengembalian buku dilakukan melalui scan QR Code yang sama 
- Pending = Mendapatkan unique QR Pinjam 
- Loaning = Unique QR Pinjam digunakan untuk melakukan pengembalian buku (identifikasi melalui status yang berjalan)

3. 
- [x] Favorites Page 
- [x] Loan Page: Hamburg / Dropdown Menu, with QR code & cancel loan options + modals
- [x] Profile Dropdown: Profile Pict, Name, NIS. and a Log Out CTA. 

### Admin: 

Notes:
1. Verifikasi *Peminjaman Buku*, dilakukan melalui unique Scan QR Code. 
2. Verifikasi *Pengembalian Buku*, juga dilakukan melalui Scan QR Code yang sama. 

*Books Page:* 
- [x] Carousell -> fix: infinite carousell & looping
- [x] Header -> refractor: Header “Recently Added” = “Books”
- [x] Book Table -> feat: Book pagination, max 10 books per pages. 
- [ ] Add New Book -> fix: Author & Publisher into a fillable string, *NOT A DROPDOWN*.

*Requests Page*
- [ ] Page Design -> Header, Searchbar, Table + Pagination, and floating bar.  
- [ ] Book Hamburger / Dropdown -> Loaner Detail 
- [ ] Loaner Detail -> Figma based design. (Return CTA routes to QR Scan)
