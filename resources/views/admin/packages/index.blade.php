@extends('admin.layouts.app')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="margin: 0; color: #111827; font-size: 26px; font-weight: 700;">Manajemen Paket Photobooth</h2>
        <p style="margin: 5px 0 0 0; color: #6b7280; font-size: 14px;">Kelola daftar harga, durasi, dan layanan photobooth Anda</p>
    </div>
    
    <a href="/packages/create" style="background: #6D4AFF; color: white; padding: 12px 22px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(109, 74, 255, 0.2); transition: all 0.2s;">
        + Tambah Paket Baru
    </a>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); border: 1px solid #e5e7eb; overflow: hidden;">
    
    <table width="100%" style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; width: 80px;">ID</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase;">Nama Paket</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase;">Harga Resmi</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; width: 150px;">Durasi Sewa</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; text-align: center; width: 180px;">Aksi Manajemen</th>
            </tr>
        </thead>
        <tbody style="background-color: white;">
            @forelse($packages as $package)
            <tr style="border-bottom: 1px solid #f3f4f6; transition: background-color 0.2s;">
                <td style="padding: 18px 24px; color: #6b7280; font-size: 14px;">#{{ $package->id }}</td>
                <td style="padding: 18px 24px;">
                    <span style="color: #111827; font-weight: 600; font-size: 15px; display: block;">{{ $package->name }}</span>
                </td>
                <td style="padding: 18px 24px;">
                    <span style="color: #6D4AFF; font-weight: 700; font-size: 15px;">
                        Rp {{ number_format($package->price, 0, ',', '.') }}
                    </span>
                </td>
                <td style="padding: 18px 24px;">
                    <span style="background: #eff6ff; color: #1e40af; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">
                        {{ $package->duration }} Jam Sesi
                    </span>
                </td>
                <td style="padding: 18px 24px; text-align: center;">
                    <div style="display: flex; gap: 10px; justify-content: center;">
                        
                        <a href="/packages/{{ $package->id }}/edit" style="background: #f3f4f6; color: #374151; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-block; transition: all 0.2s; border: 1px solid #d1d5db;">
                            Edit
                        </a>
                        
                        <a href="/packages/{{ $package->id }}/delete" onclick="return confirm('Apakah Anda yakin ingin menghapus paket ini?')" style="background: #fef2f2; color: #dc2626; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-block; transition: all 0.2s; border: 1px solid #fee2e2;">
                            Hapus
                        </a>
                        
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #9ca3af; padding: 40px; font-size: 14px;">
                    Belum ada data paket tersedia. Silakan tambah paket baru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection