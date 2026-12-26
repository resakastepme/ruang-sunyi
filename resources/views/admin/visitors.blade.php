@extends('layouts.admin')

@section('title', 'Visitor - Admin Panel | Ruang Sunyi')

@section('content')
<main class="flex-grow-1 py-4">
    <div class="container-fluid px-3 px-md-4">
        {{-- Breadcrumb & title --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 font-mono small text-secondary">
                <li class="breadcrumb-item"><a class="text-secondary text-decoration-none" href="{{ route('admin.index') }}">Writing Space</a></li>
                <li aria-current="page" class="breadcrumb-item active text-light">Visitor</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold text-light mb-1">Visitor</h1>
        <p class="text-secondary small mb-4">Every visit to the public pages. City is an estimate based on the IP address.</p>

        <div class="card card-custom shadow-sm overflow-hidden mb-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0" style="--bs-table-bg: transparent;">
                    <thead>
                        <tr>
                            <th scope="col" class="px-3 py-2.5 font-mono fw-medium text-secondary">IP</th>
                            <th scope="col" class="px-3 py-2.5 font-mono fw-medium text-secondary">Page</th>
                            <th scope="col" class="px-3 py-2.5 font-mono fw-medium text-secondary">City</th>
                            <th scope="col" class="px-3 py-2.5 font-mono fw-medium text-secondary">Date (WIB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visitors as $visitor)
                            <tr>
                                <td class="px-3 py-2.5 font-mono text-nowrap">{{ $visitor->ip }}</td>
                                <td class="px-3 py-2.5 text-nowrap">{{ $visitor->page }}</td>
                                <td class="px-3 py-2.5 text-nowrap">{{ $visitor->location ?? '—' }}</td>
                                <td class="px-3 py-2.5 font-mono text-nowrap text-secondary">{{ $visitor->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-5 text-center text-secondary">
                                    No visits yet. When someone opens a public page, it shows up here.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $visitors->onEachSide(1)->links() }}
    </div>
</main>
@endsection
