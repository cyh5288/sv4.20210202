@extends('TDD3.default')
 
@section('header','2021 TDD3')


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
                <span class="btn btn-primary">最後資料 2021/02/03</span>
            </div>
            <div class="pull-right">
                <a class="btn btn-danger" href="https://sv4.bolcc.taipei/tdd2021/tdd3">
                    已轉移至新版位置 tdd2021
                </a>
            </div>
            
        </div>
    </div>


    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif


    {{ $tdds->links() }}   

    <table class="table table-bordered">

        <tr class="bg-info">
            <th class="text-center"><a class="btn btn-success" href="{{ route('tdd3.create') }}">新增</a></th>
            
            <th>車資</th>
            <th>上車</th>
            <th>下車</th>
            <th>時間</th>
            <th>刪除</th>
        </tr>
    @foreach ($tdds as $item)
    <tr>
        <td class="text-center"> <a class="btn btn-primary" href="{{ route('tdd3.edit',$item->id) }}">
            {{ $item->id }} </a> </td>
        
        <td>{{ $item->fare }}</td>
        <td>{{ $item->start }}</td>
        <td>{{ $item->end }}</td>
       
        <td>{{ substr($item->created_at,0,4) }}
            {{ str_replace('-','/',substr($item->created_at,5,11)) }}
            <br>~ {{ str_replace('-','/',substr($item->updated_at,5,11)) }}</td>
        <td>
        <button type="button" class="btn btn-warning btn-sm" onclick="del_user({{ $item->id }})" data-toggle="modal" data-target="#delModal">DEL</button>
 
        </td>
    </tr>
    @endforeach
    </table>

<table class="table table-bordered">
    <tr class="bg-info">
        <th class="text-right">日期</th>
        <th class="text-right">趟數</th>
        <th class="text-right">小計</th>
    </tr>
    
    @foreach ($daily_sum as $dm)
    <tr>
        <td class="text-right">{{ $dm->ddate }}</td>
        <td class="text-right">{{ $dm->cnt }}</td>
        <td class="text-right">{{ $dm->dsum }}</td>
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
<!-- The Modal -->

@endsection