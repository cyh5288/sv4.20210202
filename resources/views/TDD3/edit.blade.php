@extends('TDD3.default')
 
@section('header','TDD3 Edit') 
@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <a class="btn btn-primary" href="{{ route('tdd3.index') }}"> Back</a>
            </div>
            <div class="pull-right">
                <h2>Edit {{$item->id}}</h2>
            </div>
        </div>
    </div>

    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <Form action="{{ route('tdd3.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

    <div class="row">

        <div class="col-xs-12 col-sm-12 col-md-6">
            <div class="form-group">
                <label for="fare">車資:</label>
                <input type="text" name="fare" id="fare" value="{{ $item->fare }}" placeholder="車資" class="form-control">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6">
            <div class="form-group">
                <label for="start">上車地點:</label>
                <input type="text" name="start" id="start" value="{{ $item->start }}" placeholder="上車地點" class="form-control">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6">
            <div class="form-group">
                <label for="end">下車地點:</label>
                <input type="text" name="end" id="end" value="{{ $item->end }}" placeholder="下車地點" class="form-control">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
        </div>

    </div>
    </Form>

@endsection