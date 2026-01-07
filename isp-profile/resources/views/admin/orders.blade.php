@extends('layouts.admin_app')

@section('admin_content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Daftar Pengajuan Pemasangan</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tgl Daftar</th>
                            <th>Nama Pelanggan</th>
                            <th>Paket</th>
                            <th>WhatsApp</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->package->package_name }} ({{ $order->package->speed }})</td>
                            <td>{{ $order->customer_phone }}</td>
                            <td><span class="badge bg-warning">{{ ucfirst($order->status) }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">Detail</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
