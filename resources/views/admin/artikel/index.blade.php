@extends('layouts.admin')
@section('title','Kelola Artikel & Berita')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tulis Artikel</a>
</div>

<div class="card card-stat p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Dilihat</th><th></th></tr></thead>
            <tbody>
            @forelse($artikels as $a)
                <tr>
                    <td>{{ $a->judul }}</td>
                    <td>{{ $a->kategori }}</td>
                    <td><span class="badge {{ $a->status=='published' ? 'bg-success':'bg-secondary' }}">{{ ucfirst($a->status) }}</span></td>
                    <td>{{ optional($a->tanggal_publish)->format('d M Y') }}</td>
                    <td>{{ $a->dilihat }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.artikel.edit',$a->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.artikel.destroy',$a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $artikels->links() }}
</div>
@endsection
