@extends('auth.layouts.master')
@section('title', 'Замовлення')
@isset($user)
@section('user', $user->name)
@else
@section('user', 'Адміністратор')
@endisset
@section('content')
<div class="col-md-12">
    @admin
    <h1>Замовлення</h1>
    @else
    <h1>@lang('main.orders')</h1>
    @endadmin

    <table class="table">
        <tbody>
            @admin
            <tr>
                <th>#</th>
                <th>Ім'я</th>
                <th>Телефон</th>
                <th>Коли відправлений</th>
                <th>Сума</th>
                <th>Дії</th>
            </tr>
            @else
            <tr>
                <th>#</th>
                <th>@lang('main.name')</th>
                <th>@lang('main.phone')</th>
                <th>@lang('main.sent')</th>
                <th>@lang('main.order_sum')</th>
                <th>@lang('main.actions')</th>
            </tr>
            @endadmin
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->created_at->format('H:i d/m/Y') }}</td>
                <td>{{ $order->sum}} {{ $order->currency->symbol }}</td>
                <td>
                    <div class="btn-group" role="group">

                        <a class="btn btn-success" type="button"
                            @admin
                            href="{{ route('orders.show', $order) }}"
                            @else
                            href="{{ route('person.orders.show', $order) }}"
                            @endadmin>@admin
                            Відкрити
                            @else
                            @lang('main.open')
                            @endadmin</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection