{{-- Tabel Metadata Variabel --}}
<table class="table table-sm table-bordered table-hover table-striped align-middle small">

    <thead class="table-light text-center align-middle">
        <tr>
            <th scope="col" style="width: 40px;">No</th>
            <th scope="col">Nama Variabel</th>
            <th scope="col">Alias</th>
            <th scope="col">Referensi Waktu</th>
            <th scope="col">Tipe Data</th>
            <th scope="col">Kalimat Pertanyaan</th>
            <th scope="col">Produsen Data</th>
            <th scope="col" style="width: 80px;" class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($variabel as $index => $v)
        <tr>
            <td class="text-center">{{ ($variabel->currentPage() - 1) * $variabel->perPage() + $loop->iteration }}</td>
            <td>{{ $v->nama_variabel ?? '-' }}</td>
            <td>{{ $v->alias ?? '-' }}</td>
            <td>{{ $v->referensi_waktu ?? '-' }}</td>
            <td>{{ $v->tipe_data ?? '-' }}</td>
            <td>{{ $v->kalimat_pertanyaan ?? '-' }}</td>
            <td>{{ $v->produsen_data_name ?? '-' }}</td>
            <td class="text-center">
                <a href="{{ route('metadata.variabel.show', $v->id) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-eye-fill"></i>
    Detail
                </a>
                
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data variabel.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
@if ($variabel->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Menampilkan {{ $variabel->firstItem() }} sampai {{ $variabel->lastItem() }} dari total {{ $variabel->total() }} data
        </div>
        <div class="custom-pagination-wrapper mt-3">
            {{ $variabel->appends(request()->except('variabel_page') + ['tab' => 'variabel'])->links('vendor.pagination.custom') }}
        </div>
    </div>
@endif