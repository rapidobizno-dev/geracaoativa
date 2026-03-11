@extends('layouts.merge.dash')

@section('content')
    <form action="{{ route('admin.positions.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('form._formPositions.index')
    </form>
@endsection
