<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\P55;
use App\Models\daily_sum;

//use App\summary;
//use App\msum;
//use App\cost_mosum_2020;
//use App\cost_oil_2020;
//use App\i2020_month;
//use App\c2020_month;

//use App\fare_2020_all;
//use App\fare_2021_all;

class Tdd3Controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
                 
        $tdds = P55::orderBy('created_at','DESC')->paginate(10);

        $today_count = P55::whereDate('created_at', today())->count();
        $today_sum = P55::whereDate('created_at', today())->pluck('fare')->sum();

        $daily_sum = daily_sum::whereDate('ddate','>','2021-01-01')->orderBy('ddate','DESC')->get();

        return view('TDD3.index_dev',compact('tdds','today_count','today_sum','daily_sum'));
               
            
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('TDD3.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'fare' => 'required',
        ]);

        P55::create($request->all());
        return redirect()->route('tdd3.index')
                         ->with('success','新增成功 !!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $item = P55::find($id);
        return view('TDD3.edit',compact('item'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'fare' => 'required',
        ]);

        P55::find($id)->update($request->all());
        return redirect()->route('tdd3.index')
                         ->with('success','修改成功 !!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        P55::find($id)->delete();
        return redirect()->route('tdd3.index')
                        ->with('success','刪除成功 !!');
    }

    public function cost()
    {
        $tdds = P55::where('ctype','<>','income')->get();
        return view('TDD3.Cost',compact('tdds'));
    }

    public function store3(Request $request)
    {
        P55::create($request->all());
        return redirect()->route('tdd3.index')
                         ->with('success','新增成功 !!');
    }
}
