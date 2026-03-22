@extends('auth.layouts.master')
@section('title', 'Слайди')
@section('content')
<div class="col-md-12">
  <h1>Слайди</h1>
  <table class="table">
    <tbody>
      <tr>
        <th>#</th>
        <th>Назва</th>
        <th>Зображення</th>
        <th>Дії</th>
      </tr>
      @foreach($sliders as $slider)
      <tr>
        <td>{{ $slider->id}} </td>
        <td>{{ $slider->name }}</td>
        <td>{{ $slider->image }}</td>
        <td>
          <div class="btn-group" role="group">
            <form action="{{ route('sliders.destroy', $slider) }}" method="POST">
              <a class="btn btn-success" type="button" href="{{ route('sliders.show', $slider) }}">Відкрити</a>
              <a class="btn btn-warning" type="button" href="{{ route('sliders.edit', $slider) }}">Редагувати</a>
              @csrf
              @method('DELETE')
              <input class="btn btn-danger" type="submit" value="Видалити">
            </form>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $sliders->links() }}
  <a class="btn btn-success" type="button"
    href="{{ route('sliders.create') }}">Додати слайд</a>
</div>
@endsection