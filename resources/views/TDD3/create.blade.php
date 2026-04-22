@extends('TDD3.default')

@section('header','TDD3 Create')

@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
            <a class="btn btn-primary" href="{{ route('tdd3.index') }}"> Back</a><h2>TDD3 2021</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('tdd3.index') }}"> Back</a>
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

    <Form action="{{ route('tdd3.store') }}" method='POST'>
        @csrf

        <div class="row">

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label for='fare'>車資：</label>
                <input type='text' name='fare' id='fare' value='70' placeholder='請輸入金額' class='form-control'>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label for='start'>上車地點：</label>
                <input type='text' name='start' id='start' placeholder='請輸入上車地點' class='form-control'>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label for='end'>下車地點：</label>
                <input type='text' name='end' id='end' placeholder='請輸入下車地點' class='form-control'>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
        </div>

    </div>
    </Form>

@endsection