@extends('admin.layouts.app')

@section('title', 'Edit Product | GLOBAL SPS CMS')
@section('page-title', 'Edit product')

@section('admin-content')
<section class="cms-editor-heading">
    <div><p class="cms-eyebrow">PRODUCT CATALOG</p><h2>Edit product</h2><p>Update details for {{ $product->name }}.</p></div>
    <a class="cms-button cms-button-filter" href="{{ route('admin.products.index') }}">Back to products</a>
</section>
@include('admin.products._form', ['product' => $product])
@endsection
