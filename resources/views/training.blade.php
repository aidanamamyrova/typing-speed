{{-- resources/views/training.blade.php --}}
@extends('layouts.app')

@section('title', 'Тренировка')

@section('content')
    <script>
        window.location.href = "{{ route('training') }}";
    </script>
@endsection
