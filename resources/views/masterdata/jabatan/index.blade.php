@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                    <div class="float-right">
                        <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-md"> Tambah Jabatan</a>
                        <a href="{{ route('print.jabatan') }}" class="btn btn-success btn-md"> Print Jabatan</a>
                        <a href="{{ route('grafik.jabatan') }}" class="btn btn-danger btn-md"> Grafik Jabatan</a>
                        <a href="{{ route('export.excel') }}" class="btn btn-info btn-md"> Export Excel</a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Form Pencarian -->
                    <form method="GET" action="{{ route('jabatan.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama jabatan, gapok, tunjangan, atau uang makan..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        @if(request('search'))
                                            <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Reset
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>NO.</th>
                                <th>NAMA JABATAN</th>
                                <th>GAPOK JABATAN</th>
                                <th>TUNJANGAN JABATAN</th>
                                <th>UANG MAKAN PERHARI</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($jabatan as $jab)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $jab->nama_jabatan }}</td>
                                    <td>{{ number_format($jab->gapok_jabatan, 0, ',', '.') }}</td>
                                    <td>{{ number_format($jab->tunjangan_jabatan, 0, ',', '.') }}</td>
                                    <td>{{ number_format($jab->uang_makan_perhari, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                    <form action="{{ route('jabatan.destroy', $jab->id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <a href="{{ route('jabatan.edit', $jab->id) }}" class="btn btn-md btn-warning">EDIT</a>
                                        <button type="submit" class="btn btn-md btn-danger">HAPUS</button>
                                    </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
