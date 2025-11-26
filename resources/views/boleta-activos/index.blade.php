@extends('contenido.contenido')

@section('content')
<div id="app">
    <boleta-activos></boleta-activos>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/components/BoletaActivos.js') }}"></script>
@endsection