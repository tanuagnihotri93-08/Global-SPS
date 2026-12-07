@extends('admin.layouts.app')
@section('title', 'Edit Category | GLOBAL SPS CMS')
@section('page-title', 'Edit category')
@section('admin-content')
<section class="cms-editor-heading"><div><p class="cms-eyebrow">PRODUCT CATALOG</p><h2>Edit category</h2><p>Update {{ $category->name }} and its availability.</p></div><a class="cms-button cms-button-filter" href="{{ route('admin.categories.index') }}">Back to categories</a></section>
@include('admin.categories._form', ['category' => $category])
@endsection
