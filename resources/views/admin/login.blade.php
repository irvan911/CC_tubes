@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<section>
    <div class="container" style="max-width:420px">
        <div class="box">
            <h2 class="title">Login Admin</h2>
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <label>Password</label>
                <input type="password" name="password" required autofocus>
                <br><br>
                <button class="btn btn-red" type="submit">Masuk</button>
            </form>
        </div>
    </div>
</section>
@endsection
