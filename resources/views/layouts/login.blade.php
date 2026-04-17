<!-- memanggil file app.blade.php -->
@extends('layouts.app')

<!-- mengirimkan nilai ke tittle untuk ditampilkan -->
@section('title', 'Ini Halaman Ujicoba')

<!-- batas awal isi kontenn -->
@section('content')

<div class="card text-center position-absolute top-50 start-50 translate-middle style="width: 18rem;">
<h5 class="card-header">Login</h5>
<div class="card-body">
    <form>
<div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
</div>
<div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1">
</div>
<button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
</div>
<!-- batas akhir isi konten -->`
@endsection