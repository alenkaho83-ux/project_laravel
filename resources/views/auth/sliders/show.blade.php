@extends('auth.layouts.master')
@section('title', 'Слайд ' . $slider->name)
@section('content')
<div class="col-md-12">
  <h1>Слайд <b>{{ $slider->name }}</b></h1>
  <table class="table">
    <tbody>
      <tr>
        <th>Поле</th>
        <th>Значення</th>
      </tr>
      <tr>
        <td>ID</td>
        <td>{{ $slider->id }}</td>
      </tr>
      <tr>
        <td>Назва</td>
        <td>{{ $slider->name }}</td>
      </tr>
      <tr>
        <td>Назва en</td>
        <td>{{ $slider->name_en }}</td>
      </tr>
      <tr>
        <td>Зображення</td>
        <td><img src="{{ Storage::url($slider->image) }}" alt="" height="50px" /></td>
      </tr>
    </tbody>
  </table>
</div>
@endsection