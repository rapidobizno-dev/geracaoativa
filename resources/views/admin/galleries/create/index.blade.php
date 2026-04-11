@extends('layouts.merge.dash')

@section('content')
    <form action="{{ route('admin.galleries.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('form._formGalleries.index')
    </form>
@endsection
