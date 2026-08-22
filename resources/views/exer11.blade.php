@extends('layout')
@section('titulo', 'Exercicio 11')
@section('conteudo')
        <h1>Exercício 11</h1>
        <form method="post" action="\exer11resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o Raio do circulo:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($peri)
            <p>O Perímetro do circulo é: {{ $peri }} </p>
        @endisset
@endsection