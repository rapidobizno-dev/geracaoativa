@if(session('success'))
<div class="alert alert-dismissible fade show" style="background-color:rgba(0, 255, 13, 0.253) " role="alert">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-dismissible fade show" style="background-color:rgba(255, 0, 0, 0.253) " role="alert">
    {{ session('error') }}
</div>
@endif
