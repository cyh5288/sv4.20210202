<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function getData(Request $request) {
        if($request->session()->has('my_name')) {
           echo $request->session()->get('my_name');
//           echo $request->session()->get('ss_name');
           echo "<br><a href='del'>刪除 Session</a><br>";
           $id = $request->session()->getId('my_name');
           echo "Session ID: ".$id."<br>";
//           $id2 = $request->session()->getId('ss_name');
//           echo "Session ID: ".$id2;
        }   
        else {
           echo '尚未設定 session';
           echo "<br><a href='set'>設定 Session</a>";
        }   
     }
     public function setData(Request $request) {
        $request->session()->put('my_name','This is sv4.bolcc.taipei Laravel session.');
//        $request->session()->put('ss_name','使愚人靈明，使少年人有知識和謀略');
        echo "<br>已經設定好 Session 資料<BR>";
        echo "<br><a href='get'>顯示 Session</a>";
     }
     public function delData(Request $request) {
        $request->session()->forget('my_name');
        echo "<br>Session 資訊已經刪除";
        echo "<br><a href='get'>顯示 Session</a>";
        echo "<br><a href='set'>設定 Session</a>";
     }

     public function allData(Request $request) {
         $data = $request->session()->all();
         dd($data);
     }
}
