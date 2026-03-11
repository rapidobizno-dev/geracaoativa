@extends('layouts.merge.dash')

@section('content')
    <form action="{{ route('admin.teams.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('form._formTeams.index')
    </form>
@endsection
