{{-- Tabel Metadata Kegiatan --}}
<table class="table table-sm table-bordered table-hover table-striped align-middle small">
    <thead class="table-light text-center align-middle">
        <tr>
            <th scope="col" style="width: 40px;">No</th>
            <th scope="col">Nama Kegiatan</th>
            <th scope="col" style="width: 100px;">Tahun</th>
            <th scope="col">Sektor Kegiatan</th>
            <th scope="col">Jenis Statistik</th>
            <th scope="col">Produsen Data</th>
            <th scope="col">Identitas Rekomendasi</th>
            <th scope="col" style="width: 80px;" class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kegiatan as $index => $d)
        <tr>
            <td class="text-center">{{ ($kegiatan->currentPage() - 1) * $kegiatan->perPage() + $loop->iteration }}</td>
            <td>{{ $d->judul_kegiatan ?? '-' }}</td>
            <td class="text-center">{{ $d->tahun ?? '-' }}</td>
            <td>{{ $d->sektor_kegiatan ?? '-' }}</td>
            <td>{{ $d->jenis_statistik ?? '-' }}</td>
            <td>{{ $d->instansi_penyelanggara ?? '-' }}</td>
            <td class="text-center">{{ $d->identitas_rekomendasi ?? '-' }}</td>
            <td class="text-center">
                <a href="{{ route('metadata.kegiatan.show', $d->id) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-eye-fill"></i>
    Detail
                </a>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data kegiatan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
@if ($kegiatan->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Menampilkan {{ $kegiatan->firstItem() }} sampai {{ $kegiatan->lastItem() }} dari total {{ $kegiatan->total() }} data
        </div>
        <div class="custom-pagination-wrapper mt-3">
            {{ $kegiatan->appends(request()->except('kegiatan_page') + ['tab' => 'kegiatan'])->links('vendor.pagination.custom') }}
        </div>
    </div>
@endif