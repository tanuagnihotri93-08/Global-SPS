@extends('admin.layouts.app')

@section('title', 'Add Product | GLOBAL SPS CMS')
@section('page-title', 'Add product')

@section('admin-content')
<section class="cms-editor-heading">
    <div><p class="cms-eyebrow">PRODUCT CATALOG</p><h2>Add product</h2><p>Enter the product details and choose its publication status.</p></div>
    <a class="cms-button cms-button-filter" href="{{ route('admin.products.index') }}">Back to products</a>
</section>
@include('admin.products._form', ['product' => $product])
@endsection
