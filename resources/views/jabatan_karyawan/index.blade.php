@extends('adminlte::page')

@section('title', 'Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan Karyawan</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>NO.</th>
                                <th>NAMA JABATAN</th>
                                <th>NAMA KARYAWAN</th>
                                <th>TANGGAL MULAI</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($jabatanKaryawan as $jk)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $jk->jabatan ? $jk->jabatan->nama_jabatan : '-' }}</td>
                                    <td>{{ $jk->karyawan ? $jk->karyawan->nama_lengkap : '-' }}</td>
                                    <td>{{ $jk->tanggal_mulai }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('jabatan-karyawan.destroy', $jk->id) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <a href="{{ route('jabatan-karyawan.edit', $jk->id) }}" class="btn btn-md btn-warning">EDIT</a>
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

