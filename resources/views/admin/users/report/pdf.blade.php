@extends('layouts.merge.pdf')

@section('pdfTitle', 'Relatório de Utilizadores')

@section('titleSection')
    <h4>Relatório de Utilizadores</h4>
    <p style="text-align: center;">
        <strong>Total de Utilizadores:</strong> <ins>{{ $users->count() }}</ins>
    </p>
@endsection

@section('contentTable')
    @if ($users->count())
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Função</th>
                    <th>Data de Criação</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center;">Nenhum utilizador encontrado.</p>
    @endif
@endsection
