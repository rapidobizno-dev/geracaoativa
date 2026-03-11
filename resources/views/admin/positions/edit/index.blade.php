@extends('layouts.merge.dash')

@section('content')
<form action="{{ route('admin.positions.update', ['position' => $position]) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

     @include('form._formPositions.index')

</form>

@endsection
