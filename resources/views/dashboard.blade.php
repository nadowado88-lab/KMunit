@extends('layouts.DocVault')

@section('content')
<div class="container">

    @include('partials.sidebar')

    <div class="main">
        @include('partials.topbar')
        @include('partials.stats-cards')
        @include('partials.documents-grid')
    </div>

</div>

{{-- MODALS --}}
@include('modals.rename')
@include('modals.move-folder')
@include('modals.duplicate')
@include('modals.download')
@include('modals.share')
@include('modals.delete')
@include('modals.upload')
@include('modals.create-folder')
@include('modals.settings')
@include('modals.logout')

@endsection
