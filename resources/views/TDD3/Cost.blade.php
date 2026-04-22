@extends('TDD3.default')
 
@section('header','成本登入')

@section('content')

<script type="text/javascript">
    function del_user(uid) {
      $('#user_del').attr('href','/tdd3/delete/'+uid);
      $("#myModal").modal('show');
    }
</script>

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <a class="btn btn-primary" href="{{ route('tdd3.index') }}"> Back</a>
            </div>
            <div class="pull-right">
                <h2>2506 成本登入</h2>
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

    <Form action="{{ route('tdd3.store3') }}" method="POST">
    <div class="row">

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label for="cdate">日期</label>
                <input type="date" name="cdate" id="cdate" value="{{ \Carbon\Carbon::now() }}">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <input type="radio" name="oil" id="oil" checked>
                    <label for="oil">加油</label>
                <input type="radio" name="wash" id="wash">
                    <label for="wash">洗車</label>
                <input type="radio" name="repair" id="repair">
                    <label for="repair">維修保養</label>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label for="cost">金額：</label>
                <input type="text" name="cost" id="cost" placeholder="請輸入金額" class="form-control">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
        </div>

    </div>
    </Form>


       <table class="table table-bordered">
        <tr>
            <th>日期</th>
            <th>種類</th>
            <th>花費</th>
            <th>刪除</th>
        </tr>

<?php
        $chi_type = array(
            "oil"   => "加油",
            "wash"  => "洗車",
            "repair"=> "維修保養"
        );
?>
    @foreach ($tdds as $key => $item)
    <tr>
        <td>{{ $item->cdate }}</td>
        <td>{{ $chi_type[$item->ctype] }}</td>
        <td>{{ $item->cost }}</td>
        <td>
        <button type="button" class="btn btn-warning btn-sm" onclick="del_user({{ $item->id }})" data-toggle="modal" data-target="#delModal">DEL</button>
        </td>
    </tr>
    @endforeach
    </table>


    <!-- The Modal -->
<div class="modal fade" id="delModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">刪除確認</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
          請問您確定要刪除嗎？
        </div>
        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">取消</button>
          <a id="user_del" class="btn btn-primary" >確認</a> <!-- 跳转 -->
        </div>
        
      </div>
    </div>
</div>

@endsection