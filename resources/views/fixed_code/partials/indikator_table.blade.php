{{-- Tabel Metadata Indikator --}}
<table class="table table-sm table-bordered table-hover table-striped align-middle small">

    <thead class="table-light text-center align-middle">
        <tr>
            <th scope="col" style="width: 40px;">No</th>
            <th scope="col">Nama Indikator</th>
            <th scope="col">Interpretasi</th>
            <th scope="col">Ukuran</th>
            <th scope="col">Satuan</th>
            <th scope="col">Level Estimasi</th>
            <th scope="col" style="width: 80px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($indikator as $index => $item)
        <tr>
            <td class="text-center">
                {{ ($indikator->currentPage() - 1) * $indikator->perPage() + $loop->iteration }}
            </td>
            <td>{{ $item->nama_indikator ?? '-' }}</td>
            <td>{{ $item->interpretasi ?? '-' }}</td>
            <td>{{ $item->ukuran ?? '-' }}</td>
            <td>{{ $item->satuan ?? '-' }}</td>
            <td>{{ $item->level_estimasi ?? '-' }}</td>
            <td class="text-center">
                <a href="{{ route('metadata.indikator.show', $item->id) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-eye-fill"></i>
    Detail
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada data indikator.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
@if ($indikator->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Menampilkan {{ $indikator->firstItem() }} sampai {{ $indikator->lastItem() }} dari total {{ $indikator->total() }} data
        </div>
        <div class="custom-pagination-wrapper mt-3">
            {{ $indikator->appends(request()->except('indikator_page') + ['tab' => 'indikator'])->links('vendor.pagination.custom') }}
            
        </div>
    </div>
@endif