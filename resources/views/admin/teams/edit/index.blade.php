@extends('layouts.merge.dash')

@section('content')
<form action="{{ route('admin.teams.update', ['teamMember' => $teamMember]) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

     @include('form._formTeams.index')

</form>

@endsection
