@extends('layouts.app')

@section('content')
      @include('colheitas.relatorios.index')
@endsection

@if(session('status_mensagem'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.toast({
                html: "{{ session('status_mensagem') }}",
                classes: 'rounded green darken-2',
                displayLength: 4000
            });
        });
    </script>
@endif
