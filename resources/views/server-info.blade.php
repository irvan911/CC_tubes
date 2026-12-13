@extends('layouts.app')
@section('title', 'Server Info')
@section('content')
<section>
    <div class="container">
        <h2 class="title">Informasi Server (untuk pengujian Load Balancer)</h2>
        <p style="margin-bottom:14px">Refresh halaman ini beberapa kali. Jika load balancer bekerja, <strong>Hostname server</strong> akan berganti antar web server.</p>
        <table>
            @foreach($info as $k => $v)
            <tr><th style="width:280px">{{ $k }}</th><td>{{ $v }}</td></tr>
            @endforeach
        </table>
    </div>
</section>
@endsection
