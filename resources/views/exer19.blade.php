@extends('layout')
@section('titulo', 'Exercicio 19')
@section('conteudo')
        <h1>Exercício 19</h1>
        <form method="post" action="\exer19resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe um período em dias:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($milha)
            <p> {{ $horas }} horas, {{ $minutos }} minutos, {{ $segundos }} segundos </p>
        @endisset
@endsection