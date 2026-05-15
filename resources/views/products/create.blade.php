<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Produk - FORM') }}
        </h2>
    </x-slot>
    <style>
    .select2-container--default .select2-selection--single {
        border-radius: 0.5rem;
        border-color: #d1d5db;
        height: 42px;
        padding: 4px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px;
    }
    .select2-dropdown {
        border-radius: 0.5rem;
        border-color: #d1d5db;
    }
</style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                {{-- ALERT VALIDASI --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM CREATE --}}
                <form action="{{ route('admin.products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    {{-- INCLUDE FORM --}}
                    @include('products._form', [
                        'product' => null
                    ])

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
