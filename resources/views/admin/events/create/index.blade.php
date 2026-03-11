@extends('layouts.merge.dash')

@section('content')
    <form action="{{ route('admin.events.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('form._formEvents.index')
    </form>
@endsection
