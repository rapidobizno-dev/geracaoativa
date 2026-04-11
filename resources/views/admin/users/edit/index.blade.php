@extends('layouts.merge.dash')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Novo Utilizador</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                {{-- form user --}}
                @include('form._formUsers.index')
            </form>
        </div>
    </div>
@endsection
