    // Tampil daftar pengembalian yang menunggu verifikasi Admin
    public function index()
    {
        $pengembalians = \App\Models\Pengembalian::with(['peminjaman.user', 'peminjaman.detail.barang'])
                            ->where('status', 'Menunggu Verifikasi')
                            ->latest()
                            ->get();
        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    // Proses Verifikasi oleh Admin
    public function verify($id)
    {
        $pengembalian = \App\Models\Pengembalian::findOrFail($id);
        
        // 1. Ubah status pengembalian jadi Selesai
        $pengembalian->update(['status' => 'Selesai']);
        
        // 2. Ubah status peminjaman jadi Selesai
        $pengembalian->peminjaman->update(['status' => 'Selesai']);
        
        // 3. Kembalikan stok barang
        $detail = $pengembalian->peminjaman->detail->first();
        if ($detail) {
            $barang = \App\Models\Barang::find($detail->barang_id);
            if ($barang) {
                $barang->increment('jumlah', $detail->jumlah);
                $barang->update([
                    'status' => 'Tersedia',
                    'kondisi' => $pengembalian->kondisi_barang // Update kondisi barang sesuai laporan pegawai
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pengembalian berhasil diverifikasi. Barang telah masuk kembali ke inventaris.');
    }