@extends('layouts.merge.dash')

@section('content')
<form action="{{ route('admin.galleries.update', ['gallery' => $gallery]) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

     @include('form._formGalleries.index')

</form>

@endsection
