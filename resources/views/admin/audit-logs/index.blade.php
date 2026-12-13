@extends('layouts.admin')

@section('title', 'Audit Log Sistem — Admin HIMA ASA')
@section('page_title', 'Log Aktivitas & Keamanan')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#FAF7F2] uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aktor</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <tr>
                        <td class="px-4 py-2.5 whitespace-nowrap text-slate-500">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $log->actor_identifier ?? 'system' }}</td>
                        <td class="px-4 py-2.5 font-mono text-[#78350F]">{{ $log->action }}</td>
                        <td class="px-4 py-2.5">{{ $log->description }}</td>
                        <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $logs->links() }}</div>
@endsection
