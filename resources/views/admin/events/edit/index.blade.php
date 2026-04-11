@extends('layouts.merge.dash')

@section('content')
<form action="{{ route('admin.events.update', ['event' => $event]) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

     @include('form._formEvents.index')

</form>

@endsection
