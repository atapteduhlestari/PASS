<x-app-layout>

<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Edit Master Type Doc
</h2>
</x-slot>

<div class="py-12 px-4">
<div class="bg-white shadow rounded-lg p-6">

<form method="POST" action="{{ route('admin.master-type-doc.update',$masterTypeDoc->slug) }}">

@method('PUT')

@include('master_type_doc._form')

</form>

</div>
</div>

</x-app-layout>