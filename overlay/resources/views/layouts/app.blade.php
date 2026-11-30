<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>LaundryGo</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-primary mb-4"><div class="container">
<a class="navbar-brand fw-bold" href="/">🧺 LaundryGo</a>
@auth<form method="post" action="/logout" class="d-flex align-items-center gap-2">@csrf<span class="text-white">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span><button class="btn btn-sm btn-light">Logout</button></form>@endauth
</div></nav><div class="container pb-5">
@if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')</div></body></html>
