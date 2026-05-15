{{-- resources/views/daftar_projects/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Daftar Projects
        </h2>
    </x-slot>

    <style>
        .show-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 16px;
        }
        .show-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .show-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .show-title { font-size: 15px; font-weight: 700; color: #1e293b; }
        .show-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }

        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 1.5px solid;
        }
        .status-pill-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }

        .status-invoice      { background:#dbeafe; color:#1e40af; border-color:#bfdbfe; }
        .status-down_payment { background:#fef9c3; color:#854d0e; border-color:#fde68a; }
        .status-full_payment { background:#dcfce7; color:#14532d; border-color:#bbf7d0; }
        .status-packing      { background:#ede9fe; color:#5b21b6; border-color:#ddd6fe; }
        .status-on_shipment  { background:#ffe4e6; color:#9f1239; border-color:#fecdd3; }
        .status-completed    { background:#22c55e; color:#ffffff; border-color:#16a34a; }
        .status-canceled     { background:#fee2e2; color:#7f1d1f; border-color:#fecaca; }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
            border: none;
            cursor: pointer;
        }
        .btn-view    { color: #2563eb; background: #eff6ff; }
        .btn-view:hover { background: #dbeafe; }
        
        .filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
        }

        .form-input-sm {
            height: 36px;
            font-size: 13px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 0 10px;
            background: #fff;
            color: #1e293b;
            width: 100%;
            outline: none;
        }
        .form-input-sm:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .btn-primary {
            height: 36px;
            padding: 0 16px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary:hover { background: #1d4ed8; }
        
        .table-row-hover:hover { background: #f8fafc; }
        
        .customer-chip {
            display: inline-block;
            padding: 4px 10px;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 12px;
            color: #334155;
            margin-right: 6px;
            margin-bottom: 6px;
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Filter Card --}}
            <div class="filter-card">
                <form action="{{ route('partnership.daftar_projects.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari nama project atau kode..." 
                               class="form-input-sm">
                    </div>
                    <div class="w-full md:w-48">
                        <select name="projectreg_type" class="form-input-sm">
                            <option value="">Semua Tipe</option>
                            <option value="B" {{ request('projectreg_type') == 'B' ? 'selected' : '' }}>BCI Asia</option>
                            <option value="O" {{ request('projectreg_type') == 'O' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn-primary">Filter</button>
                    </div>
                </form>
            </div>

            {{-- Projects List --}}
            <div class="space-y-4">
                @forelse($projects as $project)
                <div class="show-card">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="flex-1">
                            {{-- Header: Project Code & Collaboration --}}
                            <div class="flex items-center gap-3 mb-3">
                                <span class="text-sm font-semibold bg-gray-100 text-gray-700 px-3 py-1 rounded-lg">
                                    {{ $project->projectreg_code }}
                                </span>
                                
                                @php
                                    $collabClass = match($project->collaboration) {
                                        'C' => 'status-invoice',
                                        'N' => 'status-canceled',
                                        'P' => 'status-down_payment',
                                        default => 'status-default'
                                    };
                                    $collabText = match($project->collaboration) {
                                        'C' => 'Kolaborasi',
                                        'N' => 'Tidak',
                                        'P' => 'Proses',
                                        default => '-'
                                    };
                                @endphp
                                <span class="status-pill {{ $collabClass }}" style="padding: 3px 10px;">
                                    <span class="status-pill-dot"></span>
                                    {{ $collabText }}
                                </span>
                            </div>
                            
                            {{-- Project Name --}}
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $project->projectreg_name }}</h3>
                            
                            {{-- Customers with Partner Wilayah --}}
                            <div class="mt-2">
                                <div class="info-label mb-2">Customer - Partner Wilayah</div>
                                <div class="flex flex-wrap">
                                    @forelse($project->stakeholders as $stakeholder)
                                        <span class="customer-chip">
                                            {{ $stakeholder->customer->customer_name ?? '-' }} 
                                            ({{ $stakeholder->customer->partner->nama_perusahaan ?? '-' }})
                                        </span>
                                    @empty
                                        <span class="text-sm text-gray-500">Tidak ada customer</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        
                        {{-- Action Button --}}
                        <div class="flex flex-col items-end gap-2">
                            <a href="{{ route('partnership.daftar_projects.show', $project->slug) }}" 
                               class="action-btn btn-view">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="mt-4 text-gray-500">Belum ada project yang dikirim ke partner Anda</p>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($projects->hasPages())
            <div class="mt-6">
                {{ $projects->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>