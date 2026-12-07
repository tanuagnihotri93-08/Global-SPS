@extends('admin.layouts.app')
@section('title', 'Add Category | GLOBAL SPS CMS')
@section('page-title', 'Add category')
@section('admin-content')
<section class="cms-editor-heading"><div><p class="cms-eyebrow">PRODUCT CATALOG</p><h2>Add category</h2><p>Create a reusable category for your product catalog.</p></div><a class="cms-button cms-button-filter" href="{{ route('admin.categories.index') }}">Back to categories</a></section>
@include('admin.categories._form', ['category' => $category])
@endsection
