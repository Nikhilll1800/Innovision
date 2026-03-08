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

class BackendController extends Controller
{
    
    public $accesss;
    
    public function __construct()
    {
        $this->middleware('auth:admin');
       
    }
    
    public function career_config(Request $request)
    {
        $data = DB::table('banner')->where('page','CAREERS')->first();
        return view('adminpage.career.career_config')->with('data',$data);
    }
    
    public function career_config_post(Request $request)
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
    
    
      public function career_section1(Request $request)
    {
        $data = DB::table('career_section1')->where('section_name','SECTION1')->first();
          
        return view('adminpage.career.career_section1')->with('data',$data);
    }
    
     public function career_section1_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required',
            'button_text' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'section_name' => 'SECTION1',
            'title' => $request->title,
            'subtitle' => $request->sub_title, 
            'button_text' => $request->button_text, 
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
    
        if (DB::table('career_section1')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function career_section2 (Request $request)
    {
          $data = DB::table('banner')->where('page','careerSection2')->first();
        
          $our_services=DB::table('career_section2')->get();
           
          if($request->ajax()){
               
           
         $data =DB::table('career_section2')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('icon', function($row){
                $btn = '';
                $imageUrl = url('public/' . $row->icon);
                $imageTag = '<img src="' . $imageUrl . '" style="background-color:red;">';
              
                $btn .= $imageTag;
              
                return $btn;
            })


              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/career-section2-edit",$row->id).'"></a>
                    <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteCareer2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="careerstatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
            
           
            ->rawColumns(['action','icon','status','description'])
            ->make(true);
        }
       return view('adminpage.career.career_section2')->with('our_services',$our_services)->with('data',$data);
    }
    public function career_section2_add(Request $request)
    {
        return view('adminpage.career.career_section2_add');
    }
    
    public function career_section2_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description'=>'required',
            'icon'=>'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'title'=>$request->title,
            'description'=>$request->description,
            'created_at'=>carbon::now(),
            );
            
             if ($request->file('icon')) {
                $file = $request->file('icon');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['icon'] = $color_image;
                }
           
            if(DB::table('career_section2')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function career_section2_edit(Request $request,$id){
         $data = DB::table('career_section2')->where('id',$id)->first();
          return view('adminpage.career.carrer_section2_edit')->with('data',$data);
    }
    
    public function career_section2_edit_post(Request $request){
       
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required',
             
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
        
        
         if ($request->file('icon')) {
                $file = $request->file('icon');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['icon'] = $color_image;
                }
    
        if (DB::table('career_section2')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }

    public function career_section2_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('career_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('career_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    
    
    // SECTION3
    
    
     public function career_section3 (Request $request)
     {
         $data = DB::table('banner')->where('page','careerSection3')->first();
          $our_services=DB::table('career_section3')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('career_section3')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('image', function($row){
                $btn = '';
                $imageUrl = url('public/' . $row->image);
                $imageTag = '<img src="' . $imageUrl . '" style="background-color:red;width:50px;">';
              
                $btn .= $imageTag;
              
                return $btn;
            })

              
            ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/career-section3-edit",$row->id).'"></a>
                    <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteCareer3(this,'.$row->id.');"></button>';
                return $btn;
            })
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="careerstatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','image','status'])
            ->make(true);
        }
       return view('adminpage.career.career_section3')->with('our_services',$our_services)->with('data',$data);
    }
    public function career_section3_add(Request $request)
    {
        return view('adminpage.career.career_section3_add');
    }
    
    public function career_section3_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description'=>'required',
            'image'=>'required',
            'empname'=>'required',
            'empdesg'=>'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'title'=>$request->title,
            'description'=>$request->description,
            'employee_name'=>$request->empname,
            'employee_designation'=>$request->empdesg,
            'created_at'=>carbon::now(),
            );
            
             if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['image'] = $color_image;
                }
           
            if(DB::table('career_section3')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function career_section3_edit(Request $request,$id){
         $data = DB::table('career_section3')->where('id',$id)->first();
          return view('adminpage.career.carrer_section3_edit')->with('data',$data);
    }
    
    public function career_section3_edit_post(Request $request){
       
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'title' => $request->title,
            'description' => $request->description, 
            'employee_name'=>$request->empname,
            'employee_designation'=>$request->empdesg,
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
        // dd($data);
        if (DB::table('career_section3')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }

    public function career_section3_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('career_section3')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('career_section3')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function career_section2_heading_post(Request $request)
    {
       
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required',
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
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function career_section3_heading_post(Request $request)
    {
       
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required',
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
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    // Contact Address
      public function address_section (Request $request)
    {
        //   $data = DB::table('contact_address')->where('page','careerSection2')->first();
        $data=DB::table("banner")->where('page','CONTACT_BRANCHES_SECTION')->FIRST();
        
           
          if($request->ajax()){
               
           
         $data =DB::table('contact_address')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            


              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/address-section-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteContact(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="addressstatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
       return view('adminpage.contact.contact_address')->with('data',$data);
    }
    public function address_section_add(Request $request)
    {
        return view('adminpage.contact.contact_address_add');
    }
    
    public function address_section_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'add_1' => 'required',
            'country'=>'required',
            'state'=>'required',
            'city'=>'required',
            'pincode'=>'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'add_1'=>$request->add_1,
            'add_2'=>$request->add_2,
            'add_3'=>$request->add_3,
            'country'=>$request->country,
            'state'=>$request->state,
            'city'=>$request->city,
            'pincode'=>$request->pincode,
            'created_at'=>carbon::now(),
            );
            
           
            if(DB::table('contact_address')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function address_section_edit(Request $request,$id){
         $data = DB::table('contact_address')->where('id',$id)->first();
          return view('adminpage.contact.contact_address_edit')->with('data',$data);
    }
    
    public function address_section_edit_post(Request $request){
       
        $validator = Validator::make($request->all(), [
            'add_1' => 'required',
            'country'=>'required',
            'state'=>'required',
            'city'=>'required',
            'pincode'=>'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'add_1'=>$request->add_1,
            'add_2'=>$request->add_2,
            'add_3'=>$request->add_3,
            'country'=>$request->country,
            'state'=>$request->state,
            'city'=>$request->city,
            'pincode'=>$request->pincode,
            'status'=>'0',
            'created_at'=>carbon::now(),
            );
            
        if (DB::table('contact_address')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }

    public function address_section_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('contact_address')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('contact_address')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    
     public function Homegetintouch(Request $request)
{
    if ($request->ajax()) {
        $dat = DB::table('get_in_touch')->orderBy('id', 'DESC');

        $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('message', function ($row) {
                // $message = substr($row->message, 0, 5000);
                // return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
                 return '<textarea class="form-control" rows="3" readonly>' . $row->message . '</textarea>';
            })
            ->rawColumns(['message'])
            ->make(true);
    }

    return view('adminpage.Form.get_in_touch');
}

    
     public function Hireus (Request $request)
    {
        if($request->ajax()){
               
           
         $dat =DB::table('hire_us')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();

            
            
            return Datatables::of($data)
            ->addIndexColumn()
            
           ->addColumn('message', function ($row) {
                $message = substr($row->message, 0, 20); 
                return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.hire_us');
    }
    
    
     public function Manpowerjoinus (Request $request)
    {
        if($request->ajax()){
               
           
         
            $dat =DB::table('manpower_join_us')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();

           
            
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('message', function ($row) {
                $message = substr($row->message, 0, 20); 
                return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.manpower_join_us');
    }
    
    
     public function Projectjoinus (Request $request)
    {
        if($request->ajax()){
               
           
            
            $dat =DB::table('placement_get_in_touch')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();

            
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('message', function ($row) {
                $message = substr($row->message, 0, 20); 
                return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.placement_join_us');
    }
    
    
    public function Uploadresume(Request $request)
{
    if ($request->ajax()) {
        try {
            $dat =DB::table('careers_resume')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();
        
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('resume', function ($row) {
                    $url = asset('public/' . $row->resume);
                    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" class="btn btn-primary" download>Download</a>';
                })
                ->addColumn('bio', function ($row) {
                    // Using mb_substr to handle multi-byte characters properly
                    $bio = ($row->bio); 
                    return '<textarea class="form-control" rows="3" readonly>' . htmlspecialchars($bio) . '</textarea>';
                })
                ->rawColumns(['resume', 'bio'])
                ->make(true);
        } catch (\Exception $e) {
            // Return the exception message for debugging
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    return view('adminpage.Form.careers');
}

    public function Contactus (Request $request)
    {
        if($request->ajax()){
               
           
             $dat =DB::table('contact_us_form')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
          
            ->addColumn('message', function ($row) {
                $message = ($row->message); 
                return '<textarea class="form-control" rows="3" readonly>' . htmlspecialchars($message) .'</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.contact_us');
    }
    
    
     public function gallery_config(Request $request)
    {
        $data = DB::table('banner')->where('page','GALLERY')->first();
        return view('adminpage.Gallery.gallery_config')->with('data',$data);
    }
    
    public function gallery_config_post(Request $request)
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
    
    public function gallery_category(Request $request)
    {
       
        if($request->ajax()){
               
           
         $data =DB::table('gallery_category')->orderby('id','ASC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            

            ->addColumn('image', function($row){
                    $imageUrl = url('public/' . $row->category_image); // Construct the image URL
                    $imageTag = '<img src="' . $imageUrl . '" style="background-color:red;width:50px;">'; // Create the img tag
                    return $imageTag;
                })

              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/gallery-category-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteUser1(this,'.$row->id.');"></button>';
                return $btn;
            })
            
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="GalleryCategoryStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','image','status'])
            ->make(true);
        }
       return view('adminpage.Gallery.gallery_category');
    }
    

    public function gallery_category_add(Request $request)
    {
        return view('adminpage.Gallery.gallery_category_add');
    }
    
    public function gallery_category_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        date_default_timezone_set('Asia/Kolkata');
        $data=array(
            'category_name'=>$request->category_name,
            'created_at'=>date("Y-m-d"),
            );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['category_image'] = $color_image;
        }    
           
            if(DB::table('gallery_category')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }

    public function gallery_category_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('gallery_category')->where('id', $request->id)->first();
             date_default_timezone_set('Asia/Kolkata');     
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('gallery_category')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Changed Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function gallery_category_edit(Request $request,$id){
         $data = DB::table('gallery_category')->where('id',$id)->first();
          return view('adminpage.Gallery.gallery_category_edit')->with('data',$data);
    }
    
    public function gallery_category_edit_post(Request $request){
       
        $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        date_default_timezone_set('Asia/Kolkata');
        $data=array(
            'category_name'=>$request->category_name,
            'updated_at'=>date("Y-m-d"),
            );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['category_image'] = $color_image;
        }      
        if (DB::table('gallery_category')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function GalleryImage(Request $request)
    {
       
        if($request->ajax()){
               
           
         $data =DB::table('gallery_category_image')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('category_name', function($row) {
                 $category_name = DB::table('gallery_category_image')
                                    ->leftJoin('gallery_category', 'gallery_category_image.cat_id', '=', 'gallery_category.id')
                                    ->where('gallery_category_image.id', $row->id)
                                    ->select('gallery_category.category_name')
                                    ->first();
                return $category_name ? $category_name->category_name : '';
            })



            ->addColumn('image', function($row){
                $imageUrl = url('public/' . $row->image); // Construct the image URL
                $imageTag = '<img src="' . $imageUrl . '" style="background-color:red;width:50px;">'; // Create the img tag
                return $imageTag;
            })

              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/gallery-category-image-edit",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteUser2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="GalleryCategoryImageStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','category_name','image','status'])
            ->make(true);
        }
       return view('adminpage.Gallery.gallery_category_image');
    }
    
    public function delete_category(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
          
            DB::table('gallery_category_image')->whereIn('cat_id', explode(",", $id))->delete();
            
            DB::table('gallery_category')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_gallery_image(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('gallery_category_image')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_client_category(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('client')->whereIn('category_id', explode(",", $id))->delete();
            
            DB::table('client_category')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_client(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('client')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_testi(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('testimonials')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_blog(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('blogs')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_certificate(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('certificate')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_faq(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('faq')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_contact(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('contact_address')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    
    public function delete_career2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('career_section2')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_career3(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('career_section3')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_our_history(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('about_why_chooose')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_our_story(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('our_story_section3')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_skill3(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('skill_development_section3')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function delete_rpl4(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('rpl_section4')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    
    
    public function GalleryImageAdd(Request $request)
    {
        $categories = DB::table('gallery_category')->where('status',1)->get();
        return view('adminpage.Gallery.gallery_category_image_add')->with('categories',$categories);
    }
    
    public function GalleryImageAddPost(Request $request)
    {

         $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        date_default_timezone_set('Asia/Kolkata');
        $data=array(
            'cat_id'=>$request->category_name,
            'created_at'=>date("Y-m-d"),
            );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }    
           
            if(DB::table('gallery_category_image')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function gallery_category_image_status(Request $request)
    {
          $response=[];
        if($request->id){
            $get_data = DB::table('gallery_category_image')->where('id', $request->id)->first();
             date_default_timezone_set('Asia/Kolkata');     
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('gallery_category_image')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Changed Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function gallery_category_image_edit(Request $request, $id){
        $data = DB::table('gallery_category_image')->where('id',$id)->first();
    
        $categories = DB::table('gallery_category')->get();
    
        return view('adminpage.Gallery.gallery_category_image_edit')
            ->with('data', $data)
            ->with('categories', $categories);
    }

    public function gallery_category_image_edit_post(Request $request){
       
        $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        date_default_timezone_set('Asia/Kolkata');
        $data=array(
            'cat_id'=>$request->category_name,
            'updated_at'=>date("Y-m-d"),
            );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }      
        if (DB::table('gallery_category_image')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function faq_client_questions(Request $request)
    {
        if($request->ajax()){
               
           
             $dat =DB::table('faq_post')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
          
            ->addColumn('message', function ($row) {
                $message = substr($row->questions, 0, 20); 
                return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.faq_client_question');
    }
    
    public function skill_traning_form(Request $request)
    {
        if($request->ajax()){
               
           

             $dat =DB::table('skill_traning_from')->orderby('id','DESC');
            
             $from_date = $request->from ? date('Y-m-d', strtotime($request->from)) : null;
        $to_date = $request->to ? date('Y-m-d', strtotime($request->to)) : null;

        if ($from_date && $to_date) {
            $dat = $dat->whereBetween('created_at', [$from_date, $to_date]);
        } elseif ($from_date) {
            $dat = $dat->where('created_at', '>=', $from_date);
        } elseif ($to_date) {
            $dat = $dat->where('created_at', '<=', $to_date);
        }

        $data = $dat->get();
            return Datatables::of($data)
            ->addIndexColumn()
          
            ->addColumn('message', function ($row) {
                $message = substr($row->message, 0, 20); 
                return '<textarea class="form-control" rows="3" readonly>' . $message . '</textarea>';
            })
          
            ->rawColumns(['message'])
            ->make(true);
        }
       return view('adminpage.Form.skill_traning_form');
    }
    
}