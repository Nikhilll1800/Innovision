<?php
namespace App\Http\Controllers;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use DB;
use View;
use Session;
use DataTables;
use Str;
use Illuminate\Support\Facades\Validator;


use Carbon\Carbon;

class AdminController extends Controller
{
    
    public $accesss;
    
    public function __construct()
    {
        $this->middleware('auth:admin');
       
    }
    

    public function index()
    {
      
        return view('adminpage.dashboard');
    
    } 
    
    public function update_profile(){
        return view('adminpage.profile');
    } 

    public function post_edit_profile(Request $request)
    {
        $this->validate($request, [
            'name'   => 'required',
        ]);
        $data = array(
            'name' => $request->name,
            'updated_at' => date("Y-m-d"),
        );
        if ($request->file('pic')) {
            $file = $request->file('pic');
            $destinationpath = public_path('/uploads/profiles/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/profiles/' . $fnn;
            $data['pic'] = $color_image;
        }
        if (DB::table('admins')
            ->where('id', auth()->user()->id)
            ->update($data)
        ) {
            return back()->with("success", "Profile Updated Successfully");
        } else {
            return back()->with("error", "Having Some Error in Update");
        }
    }

    public function changePassword(Request $request)
    {
       
        $admin = DB::table('admins')->where('id',auth::user()->id)->first();
      
        if (!(Hash::check($request->get('current-password'),$admin->password ))) {
            // The passwords matches
            return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
        }

        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same
            return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
        }
        
        if($request->get('new-password-confirmation')!=$request->get('new-password')){
            //Current password and new password are same
            return redirect()->back()->with("error","New password and confirm Password should be same.");
        }

       
        //Change Password
        $new_password = bcrypt($request->get('new-password'));
       
        
        if(DB::table('admins')
            ->where('id', auth::user()->id)
            ->update(['password'=>$new_password])) {
            return back()->with("success", "Password changed successfully!");
        }
        else{
           return back()->with("error", "Password Not changed !");
        }
        
    }
    
    public function home_section1(Request $request)
    {
        $data = DB::table('home_section1')->first();
        return view('adminpage.home_section1')->with('data',$data);
    }
    
    public function home_section1_post(Request $request)
    {
       
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description, 
            'btn_text'=>$request->button_title,
            'btn_link'=>$request->button_link,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
          if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('home_section1')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function home_section2(Request $request)
    {
        $config = DB::table('banner')->where('page','OUR BEST SERVICES')->first();
        if ($request->ajax()) {
           
            $data = DB::table('home_section2')->orderBy('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/home-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteHomeSection2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="ServiceStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
           
            ->rawColumns(['action','status','description'])
            ->make(true);
        }
        
        return view('adminpage.home_section2')->with('config',$config);
    }
    
    public function home_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('home_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('home_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function home_section2_config_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
          if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function home_section2_add(Request $request)
    {
        return view('adminpage.home_section2_add');
    }
    
    public function home_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'icon' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'link' => $request->link,
            'description' => $request->description, 
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
    
        if (DB::table('home_section2')->insert($data)) {
            Session::flash('success', "Service Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function home_section2_edit(Request $request , $id)
    {
        $data = DB::table('home_section2')->where('id',$id)->first();
        return view('adminpage.home_section2_edit')->with('data',$data);
    }
    
    public function home_section2_edit_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'link' => $request->link,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
    
        if (DB::table('home_section2')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Service Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function home_section3(Request $request)
    {
        $data = DB::table('home_section3')->first();
        return view('adminpage.home_section3')->with('data',$data);
    }
    
    
    
    public function home_section3_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
            'short_desp' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'short_desp' => $request->short_desp,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('home_section3')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function customer_view(Request $request)
    {
        $data = DB::table('customer_view')->first();
        return view('adminpage.customer_view')->with('data',$data);
    }
    
    public function customer_view_post(Request $request)
    {
       
        $validator = Validator::make($request->all(),[
            'title1' => 'required',
            'value1' => 'required',
            'title2' => 'required',
            'value2' => 'required',
            'title3' => 'required',
            'value3' => 'required',
            'title4' => 'required',
            'value4' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title1' => $request->title1,
            'value1' => $request->value1,
            'title2' => $request->title2,
            'value2' => $request->value2,
            'title3' => $request->title3,
            'value3' => $request->value3,
            'title4' => $request->title4,
            'value4' => $request->value4,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('icon1')) {
            $file = $request->file('icon1');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon1'] = $color_image;
        }
        
        if ($request->file('icon2')) {
            $file = $request->file('icon2');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon2'] = $color_image;
        }
        
        if ($request->file('icon3')) {
            $file = $request->file('icon3');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon3'] = $color_image;
        }
        
        if ($request->file('icon4')) {
            $file = $request->file('icon4');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon4'] = $color_image;
        }
        
        if ($request->file('banner')) {
            $file = $request->file('banner');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['banner'] = $color_image;
        }
    
        if (DB::table('customer_view')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }

    
    public function our_story_banner(Request $request)
    {
        $data = DB::table('banner')->where('page','OUR STORY')->first();
      
       return view('adminpage.our_story')->with('data',$data);
    }

    public function our_story_banner_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Banner Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function our_story_section1(Request $request)
    {
        $data = DB::table('our_story_section1')->first();
        $config = DB::table('banner')->where('page','Our Core Values')->first();
        return view('adminpage.our_story_section1')->with('data',$data)->with('config',$config);
    }
    
    public function our_story_section1_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('our_story_section1')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_story_config_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_story_section2(Request $request)
    {
        $data = DB::table('our_story_section2')->first();
        return view('adminpage.our_story_section2')->with('data',$data);
    }
    
    public function our_story_section2_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
            'mission' =>  'required',
            'mission_desp' =>  'required',
            'vission' =>  'required',
            'vission_desp' =>  'required',
            'value' =>  'required',
            'value_desp' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'description' => $request->description, 
            'mission' => $request->mission, 
            'mission_desp' => $request->mission_desp, 
            'vission' => $request->vission, 
            'vission_desp' => $request->vission_desp, 
            'value' => $request->value, 
            'value_desp' => $request->value_desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('mission_icon')) {
            $file = $request->file('mission_icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['mission_icon'] = $color_image;
        }
        
        if ($request->file('vission_icon')) {
            $file = $request->file('vission_icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['vission_icon'] = $color_image;
        }
        
        if ($request->file('value_icon')) {
            $file = $request->file('value_icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['value_icon'] = $color_image;
        }
    
        if (DB::table('our_story_section2')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_story_section3_title(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_story_section3(Request $request)
    {
        $config = DB::table('banner')->where('page','The Innovision')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('our_story_section3')->orderBy('id','desc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/our-story-section3-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteStory(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="OurStorySection3(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->image) {
                    $image_url = url('/public/'.$row->image);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } 
                
                return $btn;
            })
        
           
            ->rawColumns(['action','status','image'])
            ->make(true);
        }
        
        return view('adminpage.our_story_section3')->with('config',$config);
    }
    
    public function our_story_section3_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('our_story_section3')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('our_story_section3')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function our_story_section3_add(Request $request)
    {
        return view('adminpage.our_story_section3_add');
    }
    
    public function our_story_section3_add_post(Request $request)
    {
       $validator = Validator::make($request->all(),[
            'year' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
            'year' => $request->year,
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
  
    
        if (DB::table('our_story_section3')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_story_section3_edit(Request $request, $id)
    {
        $data = DB::table('our_story_section3')->where('id', $id)->first();
        
        return view('adminpage.our_story_section3_edit')->with('data',$data);
    }
    
    public function our_story_section3_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'year' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
            'year' => $request->year,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
  
    
        if (DB::table('our_story_section3')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function our_history_title(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_history(Request $request)
    {
        $config = DB::table('banner')->where('page','OUR HISTORY')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('about_why_chooose')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/our-history-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteHistory(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="OurHistory(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->icon) {
                    $image_url = url('/public/'.$row->icon);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } 
                
                return $btn;
            })
        
           
            ->rawColumns(['action','status','image'])
            ->make(true);
        }
        
        return view('adminpage.history')->with('config',$config);
    }
    
    public function our_history_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('about_why_chooose')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('about_why_chooose')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function our_history_add(Request $request)
    {
        return view('adminpage.history_add');
    }
    
    public function our_history_add_post(Request $request)
    {
       $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
  
    
        if (DB::table('about_why_chooose')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function our_history_edit(Request $request, $id)
    {
        $data = DB::table('about_why_chooose')->where('id', $id)->first();
        
        return view('adminpage.history_edit')->with('data',$data);
    }
    
    public function our_history_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
  
    
        if (DB::table('about_why_chooose')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
        
       
    }
    
    
    
    public function document(Request $request , $id)
    {
        $config="";
        $title = "";  
        if($id == 'investor'){
            $title = "Investor Documents";

        }else if($id == 'ipooffer'){
            $title = "IPO Offer Documents";
         
        }else if($id == 'subsidiary'){
            $title = "Subsidiary Financials";
           
        }else if($id == 'financial_info'){
            $title = "Financial Information";
            
        }else if($id == 'financial_statement'){
            $title = "Financial Statement";
            
        }else if($id == 'policies'){
            $title = "Policies And Disclosures";
            
        }else if($id == 'corporate'){
            $title = "Corporate Governance Reports";
            
        }else if($id == 'esop'){
            $title = "ESOP Disclosures";
            
        }else if($id == 'shareholding'){
            $title = "Share Holding";
            
        }else if($id == 'investorcomplaint'){
            $title = "Investor Complaints";
            
        }else if($id == 'annualreport'){
            $title = "Annual Report";
            
        }else if($id == 'group_company'){
            $title = "Group Company Financials";
            
        }else if($id == 'industry_financial'){
            $title = "Industry Financials";
        }
        
        if($id == 'annualreport'){
            $config = DB::table('banner')->where('page','ANNUAL REPORT')->first();
        }
    
       
        
        if ($request->ajax()) {
            
            if($id == 'investor'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','investor')->orderBy('document.s_no','asc')->get();
    
            }else if($id == 'ipooffer'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','ipooffer')->orderBy('document.s_no','asc')->get();
             
            }else if($id == 'subsidiary'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','subsidiary')->orderBy('document.s_no','asc')->get();
               
            }else if($id == 'financial_info'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'financial_statement'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'policies'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','policies')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'corporate'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','corporate')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'esop'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','esop')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'shareholding'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','shareholding')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'investorcomplaint'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','investorcomplaint')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'annualreport'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','annualreport')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'group_company'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','group_company')->orderBy('document.s_no','asc')->get();
                
            }else if($id == 'industry_financial'){
                $data = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','industry_financial')->orderBy('document.s_no','asc')->get();
                
            }
            
        
          
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/document-edit/{$row->type}/{$row->id}").'"></a>
                       <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteUser(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="DocumentStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('file', function ($row) {
                $btn = '';
                if ($row->file) {
                   
                    $btn .= '<a href="'.url("/public",$row->file).'" download>Document</a>';
                } 
                return $btn;
            })
           
            ->addColumn('financial_year', function ($row) {
                $btn = '';
               
                $btn .= '<lable >'.$row->fn.'</lable>';
              
                return $btn;
            })
           
            ->rawColumns(['action','status','file','financial_year'])
            ->make(true);
        }

        return view('adminpage.investor_document')->with('title',$title)->with('config',$config);
        
    }
    
    public function delete_user(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('document')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'User Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    
    public function document_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('document')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('document')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function document_add(Request $request , $id)
    {
        $financial = DB::table('financial_year')->get();
        $title = "";
        
        if($id == 'investor'){
            $title = "Investor Documents";

        }else if($id == 'ipooffer'){
            $title = "IPO Offer Documents";
         
        }else if($id == 'subsidiary'){
            $title = "Subsidiary Financials";
           
        }else if($id == 'financial_info'){
            $title = "Financial Information";
            
        }else if($id == 'financial_statement'){
            $title = "Financial Statement";
            
        }else if($id == 'policies'){
            $title = "Policies And Disclosures";
            
        }else if($id == 'corporate'){
            $title = "Corporate Governance Reports";
            
        }else if($id == 'esop'){
            $title = "ESOP Disclosures";
            
        }else if($id == 'shareholding'){
            $title = "Share Holding";
            
        }else if($id == 'investorcomplaint'){
            $title = "Investor Complaints";
            
        }else if($id == 'annualreport'){
            $title = "Annual Report";
            
        }else if($id == 'group_company'){
            $title = "Group Company Financials";
            
        }else if($id == 'industry_financial'){
            $title = "Industry Financials";
        }
        
        
        return view('adminpage.investor_add')->with('financial',$financial)->with('id',$id)->with('title',$title);
        
    }
    
    
    public function document_add_post(Request $request)
    {
        
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'financial_year' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        $type = '';
        if($request->title1 == 'Investor Documents'){
            $type = 'investor';
        }else if($request->title1 == 'IPO Offer Documents'){
            $type = 'ipooffer';
        }else if($request->title1 == 'Subsidiary Financials'){
            $type = 'subsidiary';
        }else if($request->title1 == 'Financial Information'){
            $type = 'financial_info';
        }else if($request->title1 == 'Financial Statement'){
            $type = 'financial_statement';
        }else if($request->title1 == 'Policies And Disclosures'){
            $type = 'policies';
        }else if($request->title1 == 'Corporate Governance Reports'){
            $type = 'corporate';
        }else if($request->title1 == 'ESOP Disclosures'){
            $type = 'esop';
        }else if($request->title1 == 'Share Holding'){
            $type = 'shareholding';
            
        }else if($request->title1 == 'Investor Complaints'){
            $type = 'investorcomplaint';
            
        }else if($request->title1 == 'Annual Report'){
            $type = 'annualreport';
            
        }else if($request->title1 == 'Group Company Financials'){
            $type = 'group_company';
            
        }else if($request->title1 == 'Industry Financials'){
            $type = 'industry_financial';
        }
        
    
        $data = array(
            'title' => $request->title,
            'financial_year' => $request->financial_year,
            'type' => $type,
            's_no' => $request->s_no,
            'quarter' => $request->quarter,
            'title1' => $request->title2,
            'office_name' => $request->office_name,
            'email' => $request->email,
            'phone' => $request->phone,
        );
        
        if ($request->file('document')) {
            $file = $request->file('document');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
  
    
        if (DB::table('document')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function document_edit(Request $request , $id , $id1)
    {
        $financial = DB::table('financial_year')->get();
        $data = DB::table('document')->where('id',$id1)->first();
        
       
        $title = "";
        
        if($id == 'investor'){
            $title = "Investor Documents";

        }else if($id == 'ipooffer'){
            $title = "IPO Offer Documents";
         
        }else if($id == 'subsidiary'){
            $title = "Subsidiary Financials";
           
        }else if($id == 'financial_info'){
            $title = "Financial Information";
            
        }else if($id == 'financial_statement'){
            $title = "Financial Statement";
            
        }else if($id == 'policies'){
            $title = "Policies And Disclosures";
            
        }else if($id == 'corporate'){
            $title = "Corporate Governance Reports";
            
        }else if($id == 'esop'){
            $title = "ESOP Disclosures";
            
        }else if($id == 'shareholding'){
            $title = "Share Holding";
            
        }else if($id == 'investorcomplaint'){
            $title = "Investor Complaints";
            
        }else if($id == 'annualreport'){
            $title = "Annual Report";
            
        }else if($id == 'group_company'){
            $title = "Group Company Financials";
            
        }else if($id == 'industry_financial'){
            $title = "Industry Financials";
        }
        

        return view('adminpage.investor_edit')->with('financial',$financial)->with('title',$title)->with('data',$data);
        
    }
    
    public function document_edit_post(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'financial_year' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
        $type = '';
        if($request->title1 == 'Investor Documents'){
            $type = 'investor';
        }else if($request->title1 == 'IPO Offer Documents'){
            $type = 'ipooffer';
        }else if($request->title1 == 'Subsidiary Financials'){
            $type = 'subsidiary';
        }else if($request->title1 == 'Financial Information'){
            $type = 'financial_info';
        }else if($request->title1 == 'Financial Statement'){
            $type = 'financial_statement';
        }else if($request->title1 == 'Policies And Disclosures'){
            $type = 'policies';
        }else if($request->title1 == 'Corporate Governance Reports'){
            $type = 'corporate';
        }else if($request->title1 == 'ESOP Disclosures'){
            $type = 'esop';
        }else if($request->title1 == 'Share Holding'){
            $type = 'shareholding';
        }else if($request->title1 == 'Investor Complaints'){
            $type = 'investorcomplaint';
        }else if($request->title1 == 'Annual Report'){
            $type = 'annualreport';
        }else if($request->title1 == 'Group Company Financials'){
            $type = 'group_company';
            
        }else if($request->title1 == 'Industry Financials'){
            $type = 'industry_financial';
        }
        
       
        $data = array(
            'title' => $request->title,
            'financial_year' => $request->financial_year,
            'type' => $type,
            's_no' => $request->s_no,
            'quarter' => $request->quarter,
            'title1' => $request->title2,
            'office_name' => $request->office_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('document')) {
            $file = $request->file('document');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
  
    
        if (DB::table('document')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function config(Request $request)
    {
        $data = DB::table('banner')->where('page','INVESTOR')->first();
        return view('adminpage.page_config')->with('data',$data);
    }
    
    public function config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            // 'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'grievance'=>$request->grievance,
            'g_desp'=>$request->g_desp,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function testimonal_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function setting(Request $request)
    {
        $data = DB::table('setting')->first();
        return view('adminpage.setting')->with('data',$data);
    }
    
    public function setting_post(Request $request)
    {
        $data = array(
            'title' => $request->title,
            'whatsapp' => $request->whatsapp, 
            'contact_num' => $request->contact_num, 
            'facebook' => $request->facebook, 
            'insta' => $request->insta, 
            'youtube' => $request->youtube, 
            'twitter' => $request->twitter, 
            'linkedin' => $request->linkedin, 
            'pinterest' => $request->pinterest, 
            'email' => $request->email, 
            'address' => $request->address, 
            'foot_about' => $request->foot_about, 
            'desp' => $request->desp, 
            'meta_title' => $request->meta_title, 
            'keyword' => $request->keyword, 
            'term' => $request->term, 
            'privacy' => $request->privacy, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('brochure')) {
            $file = $request->file('brochure');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['brochure'] = $color_image;
        }
        
        if ($request->file('logo')) {
            $file = $request->file('logo');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['logo'] = $color_image;
        }
        
        if ($request->file('fab_icon')) {
            $file = $request->file('fab_icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['fab_icon'] = $color_image;
        }
    
        if (DB::table('setting')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function why_choose_title(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function our_service_title(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function blog_config(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function brochure(Request $request)
    {
        
        if ($request->ajax()) {
            
            $data = DB::table('download_brochure')->orderBy('id','desc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
           
            ->rawColumns([])
            ->make(true);
        }
        
        return view('adminpage.brochure');
    }
    
    public function term_condition(Request $request)
    {
        $data['config'] = DB::table('banner')->where('page','TERMS')->first();
        $data['data'] = DB::table('setting')->first();
        
        return view('adminpage.term', compact('data'));
    }
    
    public function term_condition_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'term' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'term' => $request->term,
           
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('setting')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function term_condition_config(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function privacy_policy(Request $request)
    {
        $data['config'] = DB::table('banner')->where('page','PRIVACY')->first();
        $data['data'] = DB::table('setting')->first();
        
        return view('adminpage.privacy', compact('data'));
    }
    
    public function privacy_policy_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'privacy' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'privacy' => $request->privacy,
           
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('setting')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }

    
    public function privacy_policy_config(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function annual_config(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    
    public function faq_config(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function faq_heading1(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function faq_heading2(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function faq(Request $request)
    {
        $config = DB::table('banner')->where('page','FAQ')->first();
        $heading1 = DB::table('banner')->where('page','Frequently')->first();
        $heading2 = DB::table('banner')->where('page','FAQSection2')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('faq')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/faq-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteFaq(this,'.$row->id.');"></button>
                ';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="FaqStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
        
           
            ->rawColumns(['action','status','desp'])
            ->make(true);
        }
        
        return view('adminpage.faq',compact('config','heading1','heading2'));
    }
    
    public function faq_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('faq')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('faq')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function faq_add(Request $request)
    {
        return view('adminpage.faq_add');
    }
    
    public function faq_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'desp' => $request->desp, 
        );
        
        if (DB::table('faq')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function faq_edit(Request $request , $id)
    {
        $data = DB::table('faq')->where('id', $id)->first();
        return view('adminpage.faq_edit')->with('data',$data);
    }
    
    public function faq_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('faq')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function manpower_config(Request $request)
    {
        $data = DB::table('banner')->where('page','MANPOWER')->first();
        return view('adminpage.manpower_config')->with('data',$data);
    }
    
    public function manpower_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
        
    public function manpower_section1(Request $request)
    {
        $data = DB::table('manpower')->where('section_name','SECTION1')->first();
        return view('adminpage.manpower_section1')->with('data',$data);
    }
    
    public function manpower_section1_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('manpower')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function manpower_section2(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('manpower_section2')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/manpower-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletesection2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="ManpowerStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
            
            ->addColumn('icon', function ($row) {
                $btn = '';
                if ($row->icon) {
                    $image_url = url('/public/'.$row->icon);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="background:#000;width: 50px;">';
                } 
                
                return $btn;
            })
            
        
           
            ->rawColumns(['action','status','desp','icon'])
            ->make(true);
        }
        
        return view('adminpage.manpower_section2');
    }
    
public function delete_manpower_section2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('manpower_section2')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Section2 Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }

    public function manpower_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('manpower_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('manpower_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function manpower_section2_add(Request $request)
    {
        return view('adminpage.manpower_section2_add');
    }
    
    public function manpower_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }

        
        if (DB::table('manpower_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function manpower_section2_edit(Request $request , $id)
    {
      
        $data = DB::table('manpower_section2')->where('id', $id)->first();
        return view('adminpage.manpower_section2_edit')->with('data',$data);
    }
    
    public function manpower_section2_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }

        
        if (DB::table('manpower_section2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function manpower_section3(Request $request)
    {
        $data = DB::table('manpower')->where('section_name','SECTION3')->first();
        return view('adminpage.manpower_section3')->with('data',$data);
    }
    
    public function manpower_section3_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
        
        if ($request->file('image2')) {
            $file = $request->file('image2');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image2'] = $color_image;
        }
        
        if ($request->file('image3')) {
            $file = $request->file('image3');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image3'] = $color_image;
        }
        
       
        
        if (DB::table('manpower')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function manpower_section4(Request $request)
    {
        $data = DB::table('manpower')->where('section_name','SECTION4')->first();
        return view('adminpage.manpower_section4')->with('data',$data);
    }
    
    public function manpower_section4_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );

        
        if (DB::table('manpower')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_config(Request $request)
    {
        $data = DB::table('banner')->where('page','TOLL')->first();
        return view('adminpage.toll_config')->with('data',$data);
    }
    
    public function toll_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_section1(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('toll_section1')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/toll-section1-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletetollsection1(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="TollSectionStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
          
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->image) {
                    $image_url = url('/public/'.$row->image);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } 
                
                return $btn;
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
        
           
            ->rawColumns(['action','status','image','desp'])
            ->make(true);
        }
        
        return view('adminpage.toll_section1');
    }
    
    public function toll_section1_delete(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('toll_section1')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>' Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }

    
    public function toll_section1_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('toll_section1')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('toll_section1')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function toll_section1_add(Request $request)
    {
        return view('adminpage.toll_section1_add');
    }
    
    public function toll_section1_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('toll_section1')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_section1_edit(Request $request , $id)
    {
      
        $data = DB::table('toll_section1')->where('id', $id)->first();
        return view('adminpage.toll_section1_edit')->with('data',$data);
    }
    
    public function toll_section1_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
        
        if (DB::table('toll_section1')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_section2(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('toll_section2')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/toll-section2-edit",$row->id).'"></a>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="TollSection2Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
        
           
            ->rawColumns(['action','status','desp'])
            ->make(true);
        }
        
        return view('adminpage.toll_section2');
    }
    
    public function toll_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('toll_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('toll_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function toll_section2_add(Request $request)
    {
        return view('adminpage.toll_section2_add');
    }
    
    public function toll_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('toll_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_section2_edit(Request $request , $id)
    {
      
        $data = DB::table('toll_section2')->where('id', $id)->first();
        return view('adminpage.toll_section2_edit')->with('data',$data);
    }
    
    public function toll_section2_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('toll_section2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function toll_section3(Request $request)
    {
        $data = DB::table('banner')->where('page','TOLL SECTION3')->first();
        return view('adminpage.toll_section3')->with('data',$data);
    }
    
    public function toll_section3_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'sub_title' => $request->sub_title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function toll_section4(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('toll_section4')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/toll-section4-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletetollsection4(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="TollSection4Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->image) {
                    $image_url = url('/public/'.$row->image);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } 
                
                return $btn;
            })
        
           
            ->rawColumns(['action','status','image'])
            ->make(true);
        }
        
        return view('adminpage.toll_section4');
    }
    public function delete_toll_section4(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('toll_section4')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>' Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function toll_section4_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('toll_section4')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('toll_section4')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function toll_section4_add(Request $request)
    {
        return view('adminpage.toll_section4_add');
    }
    
    public function toll_section4_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('toll_section4')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function toll_section4_edit(Request $request , $id)
    {
      
        $data = DB::table('toll_section4')->where('id', $id)->first();
        return view('adminpage.toll_section4_edit')->with('data',$data);
    }
    
    public function toll_section4_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'desp' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'desp' => $request->desp, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('toll_section4')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function static_view(Request $request)
    {
        $data = DB::table('static_view')->first();
        return view('adminpage.static_view')->with('data',$data);
    }
    
    public function static_view_post(Request $request)
    {
       
        $validator = Validator::make($request->all(),[
            'title1' => 'required',
            'value1' => 'required',
            'title2' => 'required',
            'value2' => 'required',
            'title3' => 'required',
            'value3' => 'required',
            'title4' => 'required',
            'value4' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title1' => $request->title1,
            'value1' => $request->value1,
            'title2' => $request->title2,
            'value2' => $request->value2,
            'title3' => $request->title3,
            'value3' => $request->value3,
            'title4' => $request->title4,
            'value4' => $request->value4,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('icon1')) {
            $file = $request->file('icon1');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon1'] = $color_image;
        }
        
        if ($request->file('icon2')) {
            $file = $request->file('icon2');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon2'] = $color_image;
        }
        
        if ($request->file('icon3')) {
            $file = $request->file('icon3');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon3'] = $color_image;
        }
        
        if ($request->file('icon4')) {
            $file = $request->file('icon4');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon4'] = $color_image;
        }
        
        if ($request->file('banner')) {
            $file = $request->file('banner');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['banner'] = $color_image;
        }
    
    
        if (DB::table('static_view')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Section Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function straning_config(Request $request)
    {
        $data = DB::table('banner')->where('page','SKILL TRAINING')->first();
        return view('adminpage.straning_config')->with('data',$data);
    }
    
    public function straning_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section1(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION1')->first();
        return view('adminpage.straning_section1')->with('data',$data);
    }
    
    public function straning_section1_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function straning_section3(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION3')->first();
        return view('adminpage.straning_section3')->with('data',$data);
    }
    
    public function straning_section3_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'description' => $request->description,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section4(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION4')->first();
        return view('adminpage.straning_section4')->with('data',$data);
    }
    
    public function straning_section4_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_desp' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_desp' => $request->sub_desp,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section5(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION5')->first();
        return view('adminpage.straning_section5')->with('data',$data);
    }
    
    public function straning_section5_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'heading1' => 'required',
            'heading2' =>  'required',
            'heading3' =>  'required',
            'heading4' =>  'required',
            'heading5' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'heading1' => $request->heading1,
            'heading2' => $request->heading2,
            'heading3' => $request->heading3,
            'heading4' => $request->heading4,
            'heading5' => $request->heading5,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
      
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section6(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION6')->first();
        return view('adminpage.straning_section6')->with('data',$data);
    }
    
    public function straning_section6_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section7(Request $request)
    {
        $data = DB::table('skill_traning')->where('section_name','SECTION7')->first();
        return view('adminpage.straning_section7')->with('data',$data);
    }
    
    public function straning_section7_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
     
        if (DB::table('skill_traning')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function straning_section2(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('skill_section2')->orderBy('s_no','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/straning-section2-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteStraningsec2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="StraningStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.straning_section2');
    }
    
    public function straning_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('straning_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('straning_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function straning_section2_add(Request $request)
    {
        return view('adminpage.straning_section2_add');
    }
    
    public function straning_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            's_no' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            's_no' => $request->s_no,
        );
        
        if (DB::table('skill_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
        
    public function straning_section2_edit(Request $request , $id)
    {
        $data = DB::table('skill_section2')->where('id',$id)->first();
        return view('adminpage.straning_section2_edit')->with('data',$data);
    }
    
    public function straning_section2_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            's_no' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            's_no' => $request->s_no,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if (DB::table('skill_section2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function certificate_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function leadership_config(Request $request)
    {
        $data = DB::table('banner')->where('page','LEADERSHIP')->first();
        return view('adminpage.leadership_config')->with('data',$data);
    }
    
    public function leadership_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function history_config(Request $request)
    {
        $data = DB::table('banner')->where('page','OUR HISTORY')->first();
        return view('adminpage.history_config')->with('data',$data);
    }
    
    public function history_config_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function business(Request $request)
    {
        $config = DB::table('banner')->where('page','Businesses')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('security_businesses')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/business-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletebusiness(this,'.$row->id.');"></button>'; 
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="BusinessStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->image) {
                    $image_url = url('/public/'.$row->image);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px; background-color:black;">';
                } 
                
                return $btn;
            })
        
           
            ->rawColumns(['action','status','image'])
            ->make(true);
        }
        
        return view('adminpage.business')->with('config',$config);
    }
    public function delete_business(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('security_businesses')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function business_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('security_businesses')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('security_businesses')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function business_add(Request $request)
    {
        return view('adminpage.business_add');
    }
    
    public function business_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
  
    
        if (DB::table('security_businesses')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function business_edit(Request $request, $id)
    {
        $data = DB::table('security_businesses')->where('id', $id)->first();
        
        return view('adminpage.business_edit')->with('data',$data);
    }
    
    public function business_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
  
    
        if (DB::table('security_businesses')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
        
       
    }
    
    public function business_heading(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
        
       
    }
    
    
    public function compliance(Request $request)
    {
        $config = DB::table('banner')->where('page','Businesses')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('compliance')->leftjoin('financial_year','compliance.financial_year','=','financial_year.id')
                ->select('compliance.*','financial_year.title as fn')->orderBy('compliance.s_no','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/compliance-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteUser(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="ComplianceStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('file', function ($row) {
                $btn = '';
                if ($row->file) {
                   
                    $btn .= '<a href="'.url("/public",$row->file).'" download>Document</a>';
                } 
                return $btn;
            })
        
           
            ->rawColumns(['action','status','file'])
            ->make(true);
        }
        
        return view('adminpage.compliance')->with('config',$config);
    }
        public function delete_compliance(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('compliance')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Compliance Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    public function compliance_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('compliance')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('compliance')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function compliance_add(Request $request)
    {
        $financial = DB::table('financial_year')->get();
        return view('adminpage.compliance_add')->with('financial',$financial);
    }
    
    public function compliance_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            's_no' => $request->s_no,
            'financial_year' => $request->financial_year,
        );
        
        if ($request->file('file')) {
            $file = $request->file('file');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
  
    
        if (DB::table('compliance')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function compliance_edit(Request $request, $id)
    {
        $data = DB::table('compliance')->where('id', $id)->first();
        $financial = DB::table('financial_year')->get();
        
        return view('adminpage.compliance_edit')->with('data',$data)->with('financial',$financial);
    }
    
    public function compliance_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            's_no' => $request->s_no,
            'financial_year' => $request->financial_year,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('file')) {
            $file = $request->file('file');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
  
    
        if (DB::table('compliance')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
        
       
    }
    
    
    
    public function making(Request $request)
    {
        
        $config = DB::table('skill_development')->where('section_name','SECTION4')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('making')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/making-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteMaking(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="MakingStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.skill_development.making')->with('config',$config);
    }
    
    public function making_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('making')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('making')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function making_add(Request $request)
    {
        return view('adminpage.skill_development.making_add');
    }
    
    public function making_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
        );
        
    
        if (DB::table('making')->insert($data)) {
            return redirect()->route('making')->with('success', 'Added Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function making_edit(Request $request, $id)
    {
        $data = DB::table('making')->where('id', $id)->first();
        
        return view('adminpage.skill_development.making_edit')->with('data',$data);
    }
    
    public function making_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
  
    
        if (DB::table('making')->where('id',$request->id)->update($data)) {
            return redirect()->route('making')->with('success', 'Update Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
        
       
    }

    public function making_heading(Request $request)
    { 
        $validator = Validator::make($request->all(),[
            'heading1' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'heading1' => $request->heading1,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
       
    
        if (DB::table('skill_development')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function delete_making(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('making')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
      public function delete_straning_sec2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('skill_section2')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    
    public function news(Request $request)
    {
        
        $config = DB::table('banner')->where('page','NEWS')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('news')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/news-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o mt-2" onclick="DeleteNews(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="NewsStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
           
            ->rawColumns(['action','status','desp'])
            ->make(true);
        }
        
        return view('adminpage.news')->with('config',$config);
    }
    
    public function news_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('news')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('news')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function news_add(Request $request)
    {
        return view('adminpage.news_add');
    }
    
    public function news_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'link' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
        $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
            'link' => $request->link,
            'fdate' => $request->fdate,
            'channel' => $request->channel,
        );
        
    
        if (DB::table('news')->insert($data)) {
            return redirect()->route('news')->with('success', 'Added Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function news_edit(Request $request, $id)
    {
        $data = DB::table('news')->where('id', $id)->first();
        
        return view('adminpage.news_edit')->with('data',$data);
    }
    
    public function news_edit_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'link' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
         $data = array(
            'title' => $request->title,
            'desp' => $request->desp,
            'link' => $request->link,
            'fdate' => $request->fdate,
            'channel' => $request->channel,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('news')->where('id',$request->id)->update($data)) {
            return redirect()->route('news')->with('success', 'Update Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
       
    }
    
    public function news_heading(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('banner')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function delete_news(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('news')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }

    
    
  
}
