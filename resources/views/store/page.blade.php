@extends('layouts.store')
@section('title', $page->meta_title ?: $page->title . ' | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:900px;">
    @include('partials.breadcrumb', ['items' => [['label' => $page->title]]])
    <div class="eyebrow mb-2">Aurelia Atelier</div>
    <h1 class="section-title mb-4">{{ $page->title }}</h1>
    <div class="admin-card p-4 p-md-5 prose">{!! $page->content !!}</div>
</div>
@endsection
