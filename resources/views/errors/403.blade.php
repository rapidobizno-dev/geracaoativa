<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital.ao</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('admin/assets/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{ url('admin/assets/vendors/bootstrap-icons/bootstrap-icons')}}">
    <link rel="stylesheet" href="{{ url('admin/assets/css/app')}}">
    <link rel="stylesheet" href="{{ url('admin/assets/css/pages/error')}}">
</head>

<body>
    <div id="error">


        <div class="error-page container">
            <div class="col-md-8 col-12 offset-md-2">
                <img class="img-error" src="{{ url('admin/assets/images/samples/error-403.png')}}" height="500" alt="Not Found">
                <div class="text-center">
                    <h1 class="error-title">Acesso Restrito</h1>
                    <p class="fs-5 text-gray-600">Não tem autorização para aceder esta página.</p>
                    <a href="/" class="btn btn-lg btn-outline-primary mt-3">Voltar para página inicial</a>
                    <a class="btn btn-lg btn-outline-danger mt-3" href="{{ route('logout') }}"
                                  onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                  {{ __('Terminar Sessão') }}
                              </a>

                              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                  @csrf
                              </form>
                </div>
            </div>
        </div>


    </div>
</body>

</html>