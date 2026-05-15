<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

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

                {{-- FORM EDIT --}}
                <form action="{{ route('admin.products.update', $product->slug) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @method('PUT')

                    {{-- INCLUDE FORM --}}
                    @include('products._form', [
                        'product' => $product
                    ])

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
