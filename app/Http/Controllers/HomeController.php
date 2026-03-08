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
use App\DataTables\WithdrawDataTable;

use Carbon\Carbon;

class HomeController extends Controller
{
    
   public $accesss;
    
    public function __construct()
    {
        $this->middleware('auth:admin');
       
    }
    
    
    public function home_banner(Request $request)
    {
        $banner=DB::table('banner')->where('page','home-page')->first();
        
        if($request->ajax()){
               
           
         $data =DB::table('home_banner')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
            ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/home-banner-edit",$row->id).'"></a>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="BannerStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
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
        
       return view('adminpage.banner.home_banner')->with('banner',$banner);
    }
    
    public function home_banner_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('home_banner')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('home_banner')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function home_banner_add(Request $request)
    {
       return view('adminpage.banner.banner_add');
    }
    
    public function home_banner_add_post(Request $request)
    {
      
       $validator = Validator::make($request->all(), [
            'title' => 'required',
            'sub_title' => 'required',
        ]);
        
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        
        $data=array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            'link'=>$request->link,
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/home-banner/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/home-banner/' . $fnn;
            $data['image'] = $color_image;
        }
      
      
        if (DB::table('home_banner')->insert($data)) {
            return redirect()->route('home-banner')->with('success', 'Add Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function home_banner_edit(Request $request , $id)
    {
        $data = DB::table('home_banner')->where('id',$id)->first();
        
        return view('adminpage.banner.banner_edit')->with('data',$data);
    }
    
    public function home_banner_edit_post(Request $request)
    {
      
       $validator = Validator::make($request->all(), [
            'title' => 'required',
            'sub_title' => 'required',
        ]);
        
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
        
        $data=array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            'link'=>$request->link,
            'updated_at'=>Carbon::now(),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/home-banner/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/home-banner/' . $fnn;
            $data['image'] = $color_image;
        }
      
      
        if (DB::table('home_banner')->where('id', $request->id)->update($data)) {
            return redirect()->route('home-banner')->with('success', 'Update Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function post_update_home_banner(Request $request)
    {
      
       $validator = Validator::make($request->all(), [
            'page_name' => 'required',
            'button_title2' => 'required',
            'button_link2' => 'required',
             
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]); 
        }
        $count=DB::table('banner')->where('page',$request->page_name)->count();
        if($count==0){
            return response()->json(['status'=>false,'message'=>'No banner available to update']);
        }
        
        $data=array(
            'page'=>$request->page_name,
            
            // 'button_text1'=>$request->button_title1,
            'button_text2'=>$request->button_title2,
            // 'button_link1'=>$request->button_link1,
            'button_link2'=>$request->button_link2,
            
            'page_title'=>$request->page_title,
            'page_desp'=>$request->page_desp,
            'meta_title'=>$request->meta_title,
            'keywords'=>$request->keywords,
            
            'updated_at'=>Carbon::now(),
            );
         if ($request->file('image')) {
        $file = $request->file('image');
        $destinationpath = public_path('/uploads/home-banner/');
        $fnn = rand() . '.' . $file->getClientOriginalExtension();
        $file->move($destinationpath, $fnn);
        $color_image = 'uploads/home-banner/' . $fnn;
        $data['image'] = $color_image;
        }
      
      
        $update=DB::table('banner')->where('page',$request->page_name)->update($data);
         if($update){
             return response()->json(['status'=>true,'message'=>"Updated Successfully"]);
         }
         else{
             return response()->json(['status'=>false,'message'=>"Something went wrong"]);
         }
    }
    
    public function testimonal(Request $request){
          $testimonials=DB::table('testimonials')->get();
          $config = DB::table('banner')->where('page','TESTIMONIALS')->first(); 
           if($request->ajax()){
               
           
         $data =DB::table('testimonials')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->image) {
                    $image_url = url('/public/'.$row->image);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } else {
                    $image_url = url('public/1142545574.png');
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                }
                return $btn;
            })
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/testimonal-edit",$row->id).'"></a> 
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteTesti(this,'.$row->id.');"></button> ';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="testimonialStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
         
            
           
            ->rawColumns(['action','image','status','description'])
            ->make(true);
        }
       return view('adminpage.testimonial.list_testimonial')->with('testimonials',$testimonials)->with('config',$config);
    }
    
    public function testimonal_add(Request $request){
        return view ('adminpage.testimonial.add_testimonial');
        }
        
    public function testimonal_add_post(Request $request){
           
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'image' => 'required',
            // 'Instagram_link' => 'required',
            // 'twitter_link' => 'required',
            // 'facebook_link' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        $data=array(
            'name'=>$request->name,
            'description'=>$request->description,
            'facebook'=>$request->facebook_link,
            'twitter'=>$request->twitter_link,
            'instagram'=>$request->instagram_link,
            'created_at'=>carbon::now(),
            );
              if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/testimonials/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/testimonials/' . $fnn;
                $data['image'] = $color_image;
                }
            if(DB::table('testimonials')->insert($data)){
                Session::flash('success', "Testimonial Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function testimonal_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('testimonials')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('testimonials')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function testimonal_edit(Request $request,$id){
              $data = DB::table('testimonials')->where('id',$id)->first();
        return view('adminpage.testimonial.edit_testimonial')->with('data',$data);
    }
    
    public function testimonal_edit_post(Request $request){
       
         $validator = Validator::make($request->all(),[
            'name' => 'required',
            'description' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'name' => $request->name,
            'description' => $request->description, 
            'facebook' => $request->facebook_link, 
            'instagram'=>$request->instagram_link,
            'twitter' => $request->twitter_link,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
         if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/testimonials/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/testimonials/' . $fnn;
                $data['image'] = $color_image;
                }
    
        if (DB::table('testimonials')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Testimonial Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function blog(Request $request)
    {
          $blogs=DB::table('blogs')->get();
          $config = DB::table('banner')->where('page','BLOGS')->first();
           
           if($request->ajax()){
               
           
         $data =DB::table('blogs')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
            ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/blog-edit",$row->id).'"></a>  
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteBlog(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="blogStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
         
            
           
            ->rawColumns(['action','status','description'])
            ->make(true);
        }
       return view('adminpage.blogs.list_blogs')->with('blogs',$blogs)->with('config',$config);
    }
    
    public function blog_add(Request $request){
        return view ('adminpage.blogs.add_blog');
        }
        
    public function blog_add_post(Request $request){
           
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'image' => 'required',
            'slug_text'=>'required|unique:blogs',
            // 'Instagram_link' => 'required',
            // 'twitter_link' => 'required',
            // 'fb_link' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        
        $show_in_other='';
        if($request->show_in_other){
            $show_in_other=$request->show_in_other;
        }
        else{
            $show_in_other="0";
        }
        $data=array(
            // 'cat_name'=>$request->cat_name,
            'name'=>$request->name,
            'description'=>$request->description,
            'facebook'=>$request->facebook_link,
            'linkedin'=>$request->linkedin_link,
            'twitter'=>$request->twitter_link,
            'messenger'=>$request->messenger_link,
            'whatsapp'=>$request->whatsapp_link,
            'email'=>$request->email_link,
            'meta_title'=>$request->meta_title,
            'meta_keyword'=>$request->meta_keyword,
            'meta_description'=>$request->meta_description,
            'show_in_other'=>$show_in_other,
            'created_at'=>carbon::now(),
            'created_by'=>auth()->user()->id,
            'slug_text'=>$request->slug_text,
            );
              if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/blogs/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/blogs/' . $fnn;
                $data['image'] = $color_image;
                }
              
            if(DB::table('blogs')->insert($data)){
                Session::flash('success', "Blog Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }    
    
     public function blog_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('blogs')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('blogs')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
      public function blog_edit(Request $request,$id){
          $data=DB::table('blogs')->where('id',$id)->first();
        return view ('adminpage.blogs.edit_blog')->with('data',$data);
        }
        
    public function blog_edit_post(Request $request){
           
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'slug_text'=>'required|unique:blogs,slug_text,'.$request->slug_text,
         
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
          $show_in_other='';
        if($request->show_in_other){
            $show_in_other=$request->show_in_other;
        }
        else{
            $show_in_other="0";
        }
        $data=array(
            // 'cat_name'=>$request->cat_name,
            'name'=>$request->name,
            'description'=>$request->description,
             'slug_text'=>$request->slug_text,
            'facebook'=>$request->facebook_link,
            'linkedin'=>$request->linkedin_link,
            'twitter'=>$request->twitter_link,
            'messenger'=>$request->messenger_link,
            'whatsapp'=>$request->whatsapp_link,
            'email'=>$request->email_link,
            'meta_title'=>$request->meta_title,
            'meta_keyword'=>$request->meta_keyword,
            'meta_description'=>$request->meta_description,
            'show_in_other'=>$show_in_other,
            'updated_at'=>carbon::now(),
            
            );
              if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/blogs/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/blogs/' . $fnn;
                $data['image'] = $color_image;
                }
                
               
            if(DB::table('blogs')->where('id',$request->id)->update($data)){
                Session::flash('success', "Blog Updated Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }    
    
    public function board_of_director(Request $request){
          $board_of_director=DB::table('board_of_director')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('board_of_director')->orderby('serial_number','ASC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/edit-board-of-director",$row->id).'"></a>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="boardofdirectorStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
          
         
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        return view('adminpage.board-of-director.list_board_of_director')->with('board_of_director',$board_of_director);
    }
    
    public function add_board_of_director(Request $request){
        return view('adminpage.board-of-director.add_board_of_director');
    }
    
    public function post_add_board_of_director(Request $request){
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'serial_number' =>'required',
           
            
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        $data=array(
            'name'=>$request->name,
            'position'=>$request->position,
            'description'=>$request->description,
             'serial_number'=>$request->serial_number,
             'link'=>$request->link,
            'created_at'=>carbon::now(),
            );
               if ($request->file('image')) {
                $file = $request->file('image');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['image'] = $color_image;
                }else{
                    session::flash('error','Image Required');
                    return back();
                }
                
            if(DB::table('board_of_director')->insert($data)){
                Session::flash('success', "Board of Director Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function board_of_director_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('board_of_director')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('board_of_director')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function edit_board_of_director(Request $request,$id){
              $data = DB::table('board_of_director')->where('id',$id)->first();
        return view('adminpage.board-of-director.edit_board_of_director')->with('data',$data);
    }
    
    public function post_edit_board_of_director(Request $request){
       
         $validator = Validator::make($request->all(),[
            'name' => 'required',
            'description' =>  'required',
            'serial_number' =>  'required',
             'position'=>'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'name' => $request->name,
            'description' => $request->description, 
           'position'=>$request->position,
           'link'=>$request->link,
           'serial_number'=>$request->serial_number,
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
     
    
        if (DB::table('board_of_director')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Board of Director Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function committee_board_of_director(Request $request){
         $committee_board_of_director=DB::table('committee_board_of_director')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('committee_board_of_director')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/edit-committee-board-of-director",$row->id).'"></a>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="committeeboardofdirectorStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        return view('adminpage.committee-board-of-director.list_committee_board_of_director')->with('committee_board_of_director',$committee_board_of_director);
    }
    
    public function add_committee_board_of_director(Request $request){
          return view('adminpage.committee-board-of-director.add_committee_board_of_director');
    }
    
    public function post_add_committee_board_of_director(Request $request){
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'position'=>'required',
            'serial_number' =>'required'
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        $data=array(
            'name'=>$request->name,
            'description'=>$request->description,
             'serial_number'=>$request->serial_number,
             'position'=>$request->position,
             'type_of_committee'=>$request->type_of_committee,
            'created_at'=>carbon::now(),
            );
              
            if(DB::table('committee_board_of_director')->insert($data)){
                Session::flash('success', "Committee of Board of Director Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function edit_committee_board_of_director(Request $request,$id){
         $data = DB::table('committee_board_of_director')->where('id',$id)->first();
          return view('adminpage.committee-board-of-director.edit_committee_board_of_director')->with('data',$data);
    }
    
    public function post_edit_committee_board_of_director(Request $request){
       
         $validator = Validator::make($request->all(),[
            'name' => 'required',
            'description' =>  'required',
            'position' =>  'required',
            'serial_number' =>  'required',
            'type_of_committee' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'name' => $request->name,
            'description' => $request->description, 
            'position' => $request->position, 
            'serial_number'=>$request->serial_number,
            'type_of_committee'=>$request->type_of_committee,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
     
    
        if (DB::table('committee_board_of_director')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Committee of Board of Director Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function committee_board_of_director_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('committee_board_of_director')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('committee_board_of_director')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function financial(Request $request){
          $blogs=DB::table('financial_year')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('financial_year')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/financial-edit",$row->id).'"></a>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="financial_status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
       return view('adminpage.financial.list_financial_year');
    }
    
    public function financial_add(Request $request){
        return view('adminpage.financial.add_financial_year');
    }
    
    public function financial_add_post(Request $request){
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        $data=array(
            'title'=>$request->title,
            'created_at'=>carbon::now(),
            );
              
            if(DB::table('financial_year')->insert($data)){
                Session::flash('success', "Financial Year Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function financial_edit(Request $request,$id){
         $data = DB::table('financial_year')->where('id',$id)->first();
          return view('adminpage.financial.edit_financial_year')->with('data',$data);
    }
    
    public function financial_edit_post(Request $request){
       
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
        
        if (DB::table('financial_year')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Financial Year Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function financial_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('financial_year')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('financial_year')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function client_category(Request $request){
          $blogs=DB::table('client_category')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('client_category')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/edit-client-category",$row->id).'"></a>
                            <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteclientCat(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="clientcategorystatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
       return view('adminpage.client.client_category.list_client_category');
    }
    
    public function add_client_category(Request $request){
        return view('adminpage.client.client_category.add_client_category');
    }
    
    public function post_add_client_category(Request $request){
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        $data=array(
            'title'=>$request->title,
            'created_at'=>carbon::now(),
            );
              
            if(DB::table('client_category')->insert($data)){
                Session::flash('success', "Client Category Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function edit_client_category(Request $request,$id){
         $data = DB::table('client_category')->where('id',$id)->first();
          return view('adminpage.client.client_category.edit_client_category')->with('data',$data);
    }
    
    public function post_edit_client_category(Request $request){
       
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
        
        if (DB::table('client_category')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Client Category Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function client_category_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('client_category')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('client_category')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function client(Request $request)
    {
        $config = DB::table('banner')->where('page','Amazing Clients')->first();
          $blogs=DB::table('client')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('client')->orderby('id','DESC')->get();
            // dd($data);
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/edit-client",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="Deleteclient(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             ->editColumn('category',function($row){
                   $category_id = explode(",",$row->category_id);
                    $category_name = DB::table('client_category')->select('title')->whereIn('id',$category_id)->get();
                    $techskill='';
                    $i=0;
                    foreach($category_name as $cat){
                        if($i==0)
                        {
                            $techskill =$techskill.$cat->title;    
                            $i++;
                        }
                        else{
                                $techskill =$techskill.' | '.$cat->title;                        
                        }
                    }
                    return $techskill;
                    
            })
            
            ->addColumn('image', function ($row) {
                $btn = '';
                if ($row->logo) {
                    $image_url = url('/public/'.$row->logo);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 70px;">';
                } 
                
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="clientstatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['category','action','image','status'])
            ->make(true);
        }
       return view('adminpage.client.list_client')->with('config',$config);
    }
    
    public function add_client(Request $request){
        
        return view('adminpage.client.add_client');
    }
    
    public function post_add_client(Request $request){
       
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'client_category'=>'required',
            'logo'=>'required',
            'link'=>'required',
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
         
        $home_show='';
        if($request->show_in_other){
            $home_show=$request->home_show;
        }
        else{
            $home_show="0";
        }
        $category_id=is_array($request->client_category) ? implode(',', $request->client_category) : $request->client_category;
        $data=array(
            'name'=>$request->name,
            'category_id'=>$category_id,
            'link'=>$request->link,
            'home_show'=>$home_show,
            'created_at'=>carbon::now(),
            );
            
             if ($request->file('logo')) {
                $file = $request->file('logo');
                $destinationpath = public_path('/uploads/client/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/client/' . $fnn;
                $data['logo'] = $color_image;
                }
              
            if(DB::table('client')->insert($data)){
                Session::flash('success', "Client Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function edit_client(Request $request,$id){
         $data = DB::table('client')->where('id',$id)->first();
         $category=DB::table('client_category')->get();
          
          return view('adminpage.client.edit_client')->with('data',$data)->with('category',$category);
    }
    
    public function post_edit_client(Request $request){
       
         $validator = Validator::make($request->all(),[
            'name' => 'required', 
            'client_category'=>'required',
        ]); 
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
         
        $home_show='';
        if($request->home_show){
            $home_show=$request->home_show;
        }
        else{
            $home_show="0";
        }
        $client_cateogory=is_array($request->client_category) ? implode(',', $request->client_category) : $request->client_category;
        $data = array(
            'name' => $request->name,
            'category_id' => $client_cateogory,
            'link' => $request->link,
            'home_show' => $home_show,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
          if ($request->file('logo')) {
                $file = $request->file('logo');
                $destinationpath = public_path('/uploads/client/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/client/' . $fnn;
                $data['logo'] = $color_image;
                }
        
        
        if (DB::table('client')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Client Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function client_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('client')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('client')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function get_client_category(Request $request){
       $search = $request->search;

      if($search == ''){
         $exper = DB::table('client_category')->where('status','1')->orderBy('id','asc')->get();
        //  dd($exper);
      }else{
         $exper =  DB::table('client_category')->orderby('id','asc')->select('id','title')->where('title', 'like', '%' .$search . '%')->where('status','1')->get();
      }

      $response = array();
      foreach($exper as $experi){
         $response[] = array(
              "id"=>$experi->id,
              "text"=>$experi->title,

         );
      }
      return response()->json($response);
    }
    
    public function security_config(Request $request){
        $data = DB::table('banner')->where('page','SECURITY')->first();
        return view('adminpage.security_config')->with('data',$data);
    }
    
    public function security_config_post(Request $request){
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
    
    public function security_section1(Request $request){
        $data=DB::table('security_section')->where('section_name','SECTION1')->first();
        
        return view('adminpage.security_section1')->with('data',$data);
    }
    
    public function security_section1_post(Request $request){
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
    
        if (DB::table('security_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_section2(Request $request)
    {
        $config = DB::table('banner')->where('page','Our Services')->first();
          $our_services=DB::table('security_our_service')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('security_our_service')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/security-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteSecurityService(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="securityOurServicesstatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
         
            
           
            ->rawColumns(['action','status','description'])
            ->make(true);
        }
       return view('adminpage.security_section2')->with('our_services',$our_services)->with('config',$config);
    }
    public function delete_security_section2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('security_our_service')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function security_section2_add(Request $request){
        return view('adminpage.security_section2_add');
    }
    
    public function security_section2_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description'=>'required',
            'logo'=>'required',
            'bg_image'=>'required',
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
            
             if ($request->file('logo')) {
                $file = $request->file('logo');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['logo'] = $color_image;
                }
             if ($request->file('bg_image')) {
                $file = $request->file('bg_image');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['bg_image'] = $color_image;
                }
              
            if(DB::table('security_our_service')->insert($data)){
                Session::flash('success', "Our Service Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function security_section2_edit(Request $request,$id){
         $data = DB::table('security_our_service')->where('id',$id)->first();
          return view('adminpage.security_section2_edit')->with('data',$data);
    }
    
    public function security_section2_edit_post(Request $request){
       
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
        
         if ($request->file('bg_image')) {
                $file = $request->file('bg_image');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['bg_image'] = $color_image;
                }
         if ($request->file('logo')) {
                $file = $request->file('logo');
                $destinationpath = public_path('/uploads/');
                $fnn = rand() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationpath, $fnn);
                $color_image = 'uploads/' . $fnn;
                $data['logo'] = $color_image;
                }
    
        if (DB::table('security_our_service')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Our Service Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }

    public function security_section2_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('security_our_service')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('security_our_service')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function security_section3(Request $request)
    {
        $config = DB::table('banner')->where('page','Why Choose Innovision')->first();
          $our_services=DB::table('security_why_choose')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('security_why_choose')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/security-section3-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteSecuritysection3(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="securityWhyChoosestatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
            
            ->addColumn('icon', function ($row) {
                $btn = '';
                if ($row->icon) {
                    $image_url = url('/public/'.$row->icon);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;background:#000;">';
                } 
                
                return $btn;
            })
         
            
           
            ->rawColumns(['action','status','description','icon'])
            ->make(true);
        }
       return view('adminpage.security_section3')->with('config',$config);
    }
    public function delete_security_section3(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('security_why_choose')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function security_section3_add(Request $request){
        return view('adminpage.security_section3_add');
    }
    
    public function security_section3_add_post(Request $request){
      
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description'=>'required',
             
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
            
             
            if(DB::table('security_why_choose')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function security_section3_edit(Request $request,$id){
         $data = DB::table('security_why_choose')->where('id',$id)->first();
          return view('adminpage.security_section3_edit')->with('data',$data);
    }
    
    public function security_section3_edit_post(Request $request){
       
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
        
         
    
        if (DB::table('security_why_choose')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_section3_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('security_why_choose')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('security_why_choose')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function security_section4(Request $request){
        $data=db::table('security_section')->where('section_name','SECTION4')->first();
        return view('adminpage.security_section4')->with('data',$data);
    }
    
    public function security_section4_post(Request $request){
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
        if ($request->file('image4')) {
            $file = $request->file('image4');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image4'] = $color_image;
        }
    
        if (DB::table('security_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_section5(Request $request){
        $data=db::table('security_section')->where('section_name','SECTION5')->first();
        return view('adminpage.security_section5')->with('data',$data);
    }
    
    public function security_section5_post(Request $request){
        $validator = Validator::make($request->all(),[
            'description' =>  'required',
            'btn_text' =>  'required',
            'btn_link' =>  'required',
            
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
          
            'description' => $request->description, 
            'button_text' => $request->btn_text, 
            'button_link' => $request->btn_link, 
            
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        
    
        if (DB::table('security_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_section6(Request $request){
        $data=db::table('security_section')->where('section_name','SECTION6')->first();
        return view('adminpage.security_section6')->with('data',$data);
    }
    
    public function security_section6_post(Request $request){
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
        
    
        if (DB::table('security_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_training_config(Request $request)
    { 
        $data = DB::table('banner')->where('page','TRAINING')->first();
        return view('adminpage.security_training_config')->with('data',$data);
        
    }
    
    public function security_training_config_post(Request $request)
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
    
    public function security_training_section1(Request $request)
    {
         $data=DB::table('training_section')->where('section_name','SECTION1')->first();
        return view('adminpage.security_training_section1')->with("data",$data);
    }
    
    public function security_training_section1_post(Request $request)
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
        
       
    
        if (DB::table('training_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_training_section2(Request $request)
    {
         $security_training_section2=DB::table('training_section2')->get();
           $data=db::table('banner')->where('page',"TRAINING_TITLE")->first();
        //   if($request->ajax()){
               
           
        //  $data =DB::table('training_section2')->orderby('id','DESC')->get();
            
        //     return Datatables::of($data)
        //     ->addIndexColumn()
            
              
        //      ->addColumn('action', function($row){
        //         $btn='';
               
        //         $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/security-training-section2-edit",$row->id).'"></a>';
        //         return $btn;
        //     })
            
            
             
             
        //     ->editColumn('status',function($row){
        //       $checked='';
        //           if($row->status && $row->status=='1'){
        //             $checked='checked';
        //       }
        //       return '<div class="fcustom-control custom-switch">
        //                     <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="securitytraining2status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
        //                     <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
        //                 </div>';
        //     })
         
            
           
        //     ->rawColumns(['action','status'])
        //     ->make(true);
        // }
        return view('adminpage.security_training_section2')->with('data',$data)->with('security_training_section2',$security_training_section2);
    }
    
    public function security_training_section2_add(Request $request)
    {
        return view('adminpage.security_training_section2_add');
    }
    
    public function security_training_section2_add_post(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'title' => 'required',
           
             
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'title'=>$request->title,
          
            'created_at'=>carbon::now(),
            );
            
             
            if(DB::table('training_section2')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function security_training_section2_edit(Request $request , $id)
    {
         $data = DB::table('training_section2')->where('id',$id)->first();
        return view('adminpage.security_training_section2_edit')->with('data',$data);
    }
    
    public function security_training_section2_edit_post(Request $request)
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
        
         
    
        if (DB::table('training_section2')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
     public function security_training_section2_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('training_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('training_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    public function security_training_section3(Request $request)
    {
         $data=DB::table('training_section')->where('section_name','SECTION3')->first();
        return view('adminpage.security_training_section3')->with("data",$data);
       
    }
    
    public function security_training_section3_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title'=>'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             'title'=> $request->title,
            'description' => $request->description, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
    
        if (DB::table('training_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function security_training_section4(Request $request)
    {
         $security_training_section4=DB::table('training_methods')->get();
           $data=DB::table('banner')->where('page','TRAINING_TITLE')->first();
           if($request->ajax()){
               
           
         $data =DB::table('training_methods')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/security-training-section4-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletetraining4(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="securitytraining4status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        return view('adminpage.security_training_section4')->with('data',$data)->with('security_training_section4',$security_training_section4);
        
    }
    public function delete_security_training_section4(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('training_methods')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function security_training_section4_add(Request $request)
    {
        return view('adminpage.security_training_section4_add');
    }
    
    public function security_training_section4_add_post(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'sub_description' => 'required',
           
             
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'sub_description'=>$request->sub_description,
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
             
            if(DB::table('training_methods')->insert($data)){
                Session::flash('success', "Added Successfully..");
                return back();
                } else {
                Session::flash('error', "Failed and try again..");
                return back();
        
                }
    }
    
    public function security_training_section4_edit(Request $request , $id)
    {  
        $data = DB::table('training_methods')->where('id',$id)->first();
        return view('adminpage.security_training_section4_edit')->with('data',$data);
      
    }
    
    public function security_training_section4_edit_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'sub_description' => 'required',
          
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'sub_description' => $request->sub_description,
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
         
    
        if (DB::table('training_methods')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_training_section4_status(Request $request){
         $response=[];
        if($request->id){
            $get_data = DB::table('training_methods')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('training_methods')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    public function security_training_section5(Request $request)
    {
        $data=DB::table('training_section')->where('section_name','SECTION5')->first();
        return view('adminpage.security_training_section5')->with("data",$data);
      
    }
    
    public function security_training_section5_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title'=>'required',
            'description' =>  'required'
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             'title'=> $request->title,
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
       
    
        if (DB::table('training_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_training_section6(Request $request)
    {
          $data=DB::table('training_section6')->first();
        return view('adminpage.security_training_section6')->with("data",$data);
       
    }
    
    public function security_training_section6_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title'=>'required',
            'description' =>  'required',
            'sub_title1' =>  'required',
            'sub_title2' =>  'required',
            'sub_title3' =>  'required',
            'heading1' =>  'required',
            'heading2' =>  'required',
            'heading3' =>  'required',
            'heading4' =>  'required',
            'sub_desc1' =>  'required',
            'sub_desc2' =>  'required',
            'sub_desc3' =>  'required',
            'sub_desc4' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             'title'=> $request->title,
            'description' => $request->description, 
            'sub_title1' => $request->sub_title1, 
            'sub_title2' => $request->sub_title2, 
            'sub_title3' => $request->sub_title3, 
            'heading1' => $request->heading1, 
            'heading2' => $request->heading2, 
            'heading3' => $request->heading3, 
            'heading4' => $request->heading4, 
            'sub_desc1' => $request->sub_desc1, 
            'sub_desc2' => $request->sub_desc2, 
            'sub_desc3' => $request->sub_desc3, 
            'sub_desc4' => $request->sub_desc4, 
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
       
    
        if (DB::table('training_section6')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function security_training_section7(Request $request)
    {
      $data=DB::table('training_section')->where('section_name','SECTION7')->first();
        return view('adminpage.security_training_section7')->with("data",$data);
    }
    
    public function security_training_section7_post(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'title'=>'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             'title'=> $request->title,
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
       
    
        if (DB::table('training_section')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function facility_management_config(Request $request)
    {
          $data = DB::table('banner')->where('page','FACILITY MANAGEMENT')->first();
        return view('adminpage.facility_management.facility_management_config')->with('data',$data);
    }
    
    public function facility_management_config_post(Request $request)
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
    
      public function facility_management_section1(Request $request)
     {
         $data=DB::table('facility_management')->where('section_name','SECTION1')->first();
          
        return view('adminpage.facility_management.facility_management_section1')->with("data",$data);
        }
    
       public function facility_management_section1_post(Request $request)
    {
        
        
        $data = array(
             
            'title' => $request->title, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
        public function facility_management_section2(Request $request)
    {
         $data=DB::table('facility_management')->where('section_name','SECTION2')->first();
          
        return view('adminpage.facility_management.facility_management_section2')->with("data",$data);
    }
    
    public function facility_management_section2_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            'description' =>  'required',
            'title2' =>  'required',
            'description2' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title, 
            'title2' => $request->title2, 
            'description' => $request->description, 
            'description2' => $request->description2, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/profiles/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/profiles/' . $fnn;
            $data['icon1'] = $color_image;
        }
        if ($request->file('image2')) {
            $file = $request->file('image2');
            $destinationpath = public_path('/uploads/profiles/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/profiles/' . $fnn;
            $data['icon3'] = $color_image;
        }
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
     public function facility_management_section3(Request $request)
    {
         $data=DB::table('facility_management')->where('section_name','SECTION3')->first();
          
        return view('adminpage.facility_management.facility_management_section3')->with("data",$data);
    }
    
    
     public function facility_management_section3_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            'description' =>  'required',
            'heading1' =>  'required',
            'heading2' =>  'required',
            'heading3' =>  'required',
            'heading4' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
            'description' => $request->description, 
            'heading1' => $request->heading1, 
            'heading2' => $request->heading2, 
            'heading3' => $request->heading3, 
            'heading4' => $request->heading4, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/profiles/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/profiles/' . $fnn;
            $data['icon2'] = $color_image;
        }
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
     public function facility_management_section4(Request $request)
     {
         $data=DB::table('facility_management')->where('section_name','SECTION4')->first();
          
        return view('adminpage.facility_management.facility_management_section4')->with("data",$data);
    }
    
    public function facility_management_section4_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
           
            'heading1' =>  'required',
            'heading2' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
             
            'heading1' => $request->heading1, 
            'heading2' => $request->heading2, 
             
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
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function facility_management_section5(Request $request)
     {
         $data=DB::table('facility_management')->where('section_name','SECTION5')->first();
          
        return view('adminpage.facility_management.facility_management_section5')->with("data",$data);
    }
     public function facility_management_section5_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            'heading1' =>  'required',
            'heading2' =>  'required',
            'sub_description1' =>  'required',
            'sub_description2' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
            'sub_description1' => $request->sub_description1,
            'sub_description2' => $request->sub_description2,
             
            'heading1' => $request->heading1, 
            'heading2' => $request->heading2, 
             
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
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function facility_management_section6(Request $request)
    {
         $data=DB::table('facility_management')->where('section_name','SECTION6')->first();
          
        return view('adminpage.facility_management.facility_management_section6')->with("data",$data);
    }
    
    public function facility_management_section6_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            'heading1' =>  'required',
            'heading2' =>  'required',
            'sub_description1' =>  'required',
            'sub_description2' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
            'sub_description1' => $request->sub_description1,
            'sub_description2' => $request->sub_description2,
             
            'heading1' => $request->heading1, 
            'heading2' => $request->heading2, 
             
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
        
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function facility_management_section7(Request $request)
     {
         $data=DB::table('facility_management')->where('section_name','SECTION7')->first();
          
        return view('adminpage.facility_management.facility_management_section7')->with("data",$data);
    }
    
     public function facility_management_section7_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            
            'description' =>  'required',
            'btn_link' =>  'required',
            'btn_text' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
            'description' => $request->description,
            'btn_text' => $request->btn_text,
             
            'btn_link' => $request->btn_link, 
            
             
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function facility_management_section9(Request $request)
     {
         $data=DB::table('facility_management')->where('section_name','SECTION9')->first();
          
        return view('adminpage.facility_management.facility_management_section9')->with("data",$data);
    }
    
     public function facility_management_section9_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            
            'title' =>  'required',
            
            'description' =>  'required',
            'btn_link' =>  'required',
            'btn_text' =>  'required',
             
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
             
            'title' => $request->title,
            'description' => $request->description,
            'btn_text' => $request->btn_text,
             
            'btn_link' => $request->btn_link, 
            
             
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
       
    
        if (DB::table('facility_management')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function facility_management_section8(Request $request){
          $facility_management_section8=DB::table('facility_management_why_choose')->get();
           
           if($request->ajax()){
               
           
         $data =DB::table('facility_management_why_choose')->orderby('id','DESC')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/facility-management-section8-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteSection8(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
             
             
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="facilitysection8_status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('description', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->description, 50)));
            })
            
            ->addColumn('icon', function ($row) {
                $btn = '';
                if ($row->icon) {
                    $image_url = url('/public/'.$row->icon);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px;">';
                } 
                
                return $btn;
            })
         
            
           
            ->rawColumns(['action','status','description','icon'])
            ->make(true);
        }
       return view('adminpage.facility_management.facility_management_section8')->with('facility_management_section8',$facility_management_section8);
    }
    public function delete_facility_management_section8(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('facility_management_why_choose')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    public function facility_management_section8_add(Request $request){
        return view('adminpage.facility_management.facility_management_section8_add');
    }
    
    public function facility_management_section8_add_post(Request $request)
      {
         
         $validator = Validator::make($request->all(), [
            'heading' => 'required',
            'description' => 'required',
           
             
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }
      
        $data=array(
            'heading'=>$request->heading,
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
            
            
        if(DB::table('facility_management_why_choose')->insert($data)){
        Session::flash('success', "Added Successfully..");
        return back();
        } else {
        Session::flash('error', "Failed and try again..");
        return back();

        }
    }
    
     public function facility_management_section8_edit(Request $request , $id)
     {  
        $data = DB::table('facility_management_why_choose')->where('id',$id)->first();
        return view('adminpage.facility_management.facility_management_section8_edit')->with('data',$data);
      
    }
    
    public function facility_management_section8_edit_post(Request $request)
     {
         $validator = Validator::make($request->all(),[
            'heading' => 'required',
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
       
        
        $data = array(
            'heading' => $request->heading,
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
         
    
        if (DB::table('facility_management_why_choose')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function facility_management_section8_status(Request $request){
         $response=[];
        if($request->id){
            $get_data = DB::table('facility_management_why_choose')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('facility_management_why_choose')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
    
    
    public function skill_development_config(Request $request)
    {
          $data = DB::table('banner')->where('page','SKILL DEVELOPMENT')->first();
        return view('adminpage.skill_development.skill_development_config')->with('data',$data);
    }
    
    public function skill_development_config_post(Request $request)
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
     public function skill_development_section1(Request $request)
    {
          $data = DB::table('skill_development')->where('section_name','SECTION1')->first();
          
        return view('adminpage.skill_development.skill_development_section1')->with('data',$data);
    }
    
    public function skill_development_section1_post(Request $request)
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
        
       
    
        if (DB::table('skill_development')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function skill_development_section2(Request $request)
    {
          $data = DB::table('skill_development')->where('section_name','SECTION2')->first();
          
        return view('adminpage.skill_development.skill_development_section2')->with('data',$data);
    }
    
     public function skill_development_section2_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'heading1' => 'required',
            'heading2' => 'required',
            'heading3' => 'required',
            'heading4' => 'required',
            'heading5' => 'required',
            'heading6' => 'required',
            'heading7' => 'required',
          
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'heading1' => $request->heading1,
            'heading2' => $request->heading2, 
            'heading3' => $request->heading3, 
            'heading4' => $request->heading4, 
            'heading5' => $request->heading5, 
            'heading6' => $request->heading6, 
            'heading7' => $request->heading7, 
            'updated_at' =>date('Y-m-d H:i:s'),
        );
             if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image1'] = $color_image;
        }
       
    
        if (DB::table('skill_development')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function skill_development_section4(Request $request)
    {
        $data = DB::table('skill_development')->where('section_name','SECTION4')->first();
          
        return view('adminpage.skill_development.skill_development_section4')->with('data',$data);
    }
    
    public function skill_development_section4_post(Request $request)
    { 
        $validator = Validator::make($request->all(),[
            'heading2' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'heading2' => $request->heading2, 
            'description' => $request->description,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
        if ($request->file('image1')) {
            $file = $request->file('image1');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image1'] = $color_image;
        }
             if ($request->file('image2')) {
            $file = $request->file('image2');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image2'] = $color_image;
        }
       
    
        if (DB::table('skill_development')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    public function certificate(Request $request )
    {
        $config = DB::table('banner')->where('page','CERTIFICATES AND LICENSE')->first();
         $data_type = DB::table('certificate_type')->where('status','1')->get();
        
          $data = DB::table('certificate')->leftjoin('certificate_type','certificate_type.id','=','certificate.type')
                ->select('certificate.*','certificate_type.name as cername')->orderBy('certificate.id','DESC')->get();
        
           if ($request->ajax()) {
             
             $data = DB::table('certificate')->leftjoin('certificate_type','certificate_type.id','=','certificate.type')
                ->select('certificate.*','certificate_type.name as cername')->where('certificate.status','1')->orderBy('certificate.id','DESC')->get();
        
          
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/certificate-edit",$row->id).'"></a> 
                 <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteCerti(this,'.$row->id.');"></button>
                 ';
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
            
            ->addColumn('file_d', function ($row) {
                $btn = '';
                if ($row->file) {
                    $a = $row->file;
                   
                    $btn .= '<a href="'.url("/public/".$a).'" download>Download</a>';
                } 
                return $btn;
            })
           
         
            ->rawColumns(['action','status','file_d'])
            ->make(true);
        }

        return view('adminpage.certificate.certificate_document')->with('data_type',$data_type)->with('config',$config);
        
    }
    
    
    public function certificate_status(Request $request)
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
    
    public function certificate_add(Request $request)
    {
       $data_type = DB::table('certificate_type')->where('status','1')->get();
        
        
        return view('adminpage.certificate.certificate_add')->with('data_type',$data_type);
        
    }
    
    
    public function certificate_add_post(Request $request)
    {
        
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'type' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
      
        $data = array(
            'name' => $request->title,
            'type' => $request->type,
            // 'service_type' => $request->service_type,
        
        );
        
        if ($request->file('file')) {
            $file = $request->file('file');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
          
    
        if (DB::table('certificate')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function certificate_edit(Request $request , $id )
    {
         $data_type = DB::table('certificate_type')->where('status',1)->get();
         $data = DB::table('certificate')->where('id',$id)->first();
        
        
        return view('adminpage.certificate.certificate_edit')->with('data_type',$data_type)->with('data',$data);
       
        
    }
    
    public function certificate_edit_post(Request $request)
    {
        
        $validator = Validator::make($request->all(),[
            'title'=> 'required',
            'type' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        } 
        
       $data = array(
            'name' => $request->title,
            'type' => $request->type,
            // 'service_type' => $request->service_type,
            'updated_at'=>Carbon::now(),
        );
        
        if ($request->file('file')) {
            $file = $request->file('file');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['file'] = $color_image;
        }
         
        if (DB::table('certificate')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function skill_development_section3(Request $request)
    {
        if ($request->ajax()) {
            
            $data = DB::table('skill_development_section3')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/skill-development-section3-edit",$row->id).'"></a>
                            <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteSkill3(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="SkillSection3Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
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
        
        return view('adminpage.skill_development.skill_develop_section3');
    }
    
    public function skill_development_section3_status(Request $request)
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
    
    public function skill_development_section3_add(Request $request)
    {
        return view('adminpage.skill_development.skill_develop_section3_add');
    }
    
    public function skill_development_section3_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'image' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }

        
        if (DB::table('skill_development_section3')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function skill_development_section3_edit(Request $request , $id)
    {
        $data = DB::table('skill_development_section3')->where('id', $id)->first();
        return view('adminpage.skill_development.skill_develop_section3_edit')->with('data',$data);
    }
    
    public function skill_development_section3_edit_post(Request $request)
    {
        $data = array(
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

        
        if (DB::table('skill_development_section3')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function project_config(Request $request)
    {
          $data = DB::table('banner')->where('page','PROJECTS')->first();
        return view('adminpage.project.project_config')->with('data',$data);
    }
    
    public function project_config_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'title' => 'required',
            'sub_title' =>  'required',
            'page_heading' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title,
            'sub_title' => $request->sub_title, 
            'page_heading' => $request->page_heading,
            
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
    
    public function rpl_eligibility(Request $request)
    {
        $data = DB::table('rpl')->where('section_name','Eligibility')->first();
          
        return view('adminpage.project.rpl_eligibility')->with('data',$data);
    }
    
    public function rpl_eligibility_post(Request $request)
    { 
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'title' => $request->title, 
            'description'=>$request->description,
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
            
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function rpl_section1(Request $request)
    {
        $data = DB::table('rpl')->where('section_name','SECTION1')->first();
          
        return view('adminpage.project.rpl_section1')->with('data',$data);
    }
    
    public function rpl_section1_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'heading' => 'required',
            'title' => 'required',
            'description' => 'required',
            
          
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'heading' => $request->heading,
            'title' => $request->title, 
            'description'=>$request->description,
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
            
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function rpl_section2(Request $request)
    {
          $data = DB::table('rpl')->where('section_name','SECTION2')->first();
          
        return view('adminpage.project.rpl_section2')->with('data',$data);
    }
    
     public function rpl_section2_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            
            'title' => 'required',
            'description' => 'required',
            
          
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            
            'title' => $request->title, 
            'description'=>$request->description,
            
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
            
       
    
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
     public function rpl_section3(Request $request)
    {
          $data = DB::table('rpl')->where('section_name','SECTION3')->first();
          
        return view('adminpage.project.rpl_section3')->with('data',$data);
    }
    
     public function rpl_section3_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            
            'title' => 'required',
            'description' => 'required',
            
          
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            
            'title' => $request->title, 
            'description'=>$request->description,
            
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
            
       
    
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
     public function rpl_section5(Request $request)
    {
          $data = DB::table('rpl')->where('section_name','SECTION5')->first();
          
        return view('adminpage.project.rpl_section5')->with('data',$data);
    }
    
     public function rpl_section5_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'heading' => 'required',
            'title' => 'required',
            'title2' => 'required',
            'title3' => 'required',
            'description' => 'required',
            'description2' => 'required',
            'description3' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            
            'heading' => $request->heading, 
            'title' => $request->title, 
            'description'=>$request->description,
            'title2' => $request->title2, 
            'description2'=>$request->description2,
            'title3' => $request->title3, 
            'description3'=>$request->description3,
            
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
            
       
    
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
     public function rpl_section6(Request $request)
    {
          $data = DB::table('rpl')->where('section_name','SECTION6')->first();
          
        return view('adminpage.project.rpl_section6')->with('data',$data);
    }
    
     public function rpl_section6_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            
            'title' => 'required',
            
            'btn_text'=> 'required',
            'btn_link'=> 'required',
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            
            
            'description' => $request->description, 
            'title' => $request->title, 
            'btn_text' => $request->btn_text, 
            'btn_link' => $request->btn_link, 
            
            
            'updated_at' =>Carbon::now(),
        );
             if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
             
       
    
        if (DB::table('rpl')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function rpl_section4(Request $request)
    {
        $data=DB::table('banner')->where('page','RPL')->first();
        if ($request->ajax()) {
            
            $data = DB::table('rpl_section4')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/rpl-section4-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deleterpl4(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="rplSection4Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.project.rpl_section4')->with('data',$data);
    }
    
    public function rpl_section4_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('rpl_section4')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('rpl_section4')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function rpl_section4_add(Request $request)
    {
        return view('adminpage.project.rpl_section4_add');
    }
    
    public function rpl_section4_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'serial_number' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
       $data=array('title'=>$request->title,'serial_number'=>$request->serial_number,);
        
        if (DB::table('rpl_section4')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function rpl_section4_edit(Request $request , $id)
    {
        $data = DB::table('rpl_section4')->where('id', $id)->first();
        return view('adminpage.project.rpl_section4_edit')->with('data',$data);
    }
    
    public function rpl_section4_edit_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'serial_number'=>$request->serial_number,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
        
       
        
        if (DB::table('rpl_section4')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    public function rpl_section4_title_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            
        );
        
       
        
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function stt_section1(Request $request)
    {
          $data = DB::table('stt')->where('section_name','SECTION1')->first();
          
        return view('adminpage.project.stt_section1')->with('data',$data);
    }
    
     public function stt_section1_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            
            'title' => 'required',
            
            
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            
            
            'description' => $request->description, 
            'title' => $request->title, 
            
            
            
            'updated_at' =>Carbon::now(),
        );
             if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
             
       
    
        if (DB::table('stt')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function stt_section2(Request $request)
    {
        $data = DB::table('stt')->where('section_name','SECTION2')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('stt_section2')->orderBy('id','asc')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/stt-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeletSstsection2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="SttStatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            ->addColumn('icon', function ($row) {
                $btn = '';
                if ($row->icon) {
                    $image_url = url('/public/'.$row->icon);
                   
                    $btn .= '<img src="' . $image_url . '" class="img-fluid img-responsive" style="width: 50px; background-color:black;">';
                } 
                
                return $btn;
            })
            
            ->addColumn('desp', function($row){
                return strip_tags(htmlspecialchars_decode( Str::limit($row->desp, 50)));
            })
        
           
            ->rawColumns(['action','status','icon','desp'])
            ->make(true);
        }
          
        return view('adminpage.project.stt_section2')->with('data',$data);
    }
    public function delete_stt2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('stt_section2')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    public function stt_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('stt_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('stt_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function stt_section2_add(Request $request)
    {
        return view('adminpage.project.stt_section2_add');
    }
    
    public function stt_section2_add_post(Request $request)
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
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
    
        if (DB::table('stt_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function stt_section2_edit(Request $request , $id)
    {
        $data = DB::table('stt_section2')->where('id',$id)->first();
          
        return view('adminpage.project.stt_section2_edit')->with('data',$data);
    }
    
    public function stt_section2_edit_post(Request $request)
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
            'updated_at' =>Carbon::now(),
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
    
        if (DB::table('stt_section2')->where('id', $request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function stt_section2_post(Request $request)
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
            'updated_at' =>Carbon::now(),
        );
        
        if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
    
        if (DB::table('stt')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function stt_section4(Request $request)
    {
          $data = DB::table('stt')->where('section_name','SECTION4')->first();
          
        return view('adminpage.project.stt_section4')->with('data',$data);
    }
    
    public function stt_section4_post(Request $request)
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
            'updated_at' =>Carbon::now(),
        );
    
        if (DB::table('stt')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function stt_section3(Request $request)
    {
        
        if ($request->ajax()) {
            
            $data = DB::table('stt_section3')->orderBy('id','DESC')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/stt-section3-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteStt3(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="sttsection3Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.project.stt_section3');
    }
    public function delete_stt3(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('stt_section3')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    public function stt_section3_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('stt_section3')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('stt_section3')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function stt_section3_add(Request $request)
    {
        return view('adminpage.project.stt_section3_add');
    }
    
    public function stt_section3_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
       $data=array(
           'title'=>$request->title,
           'description'=>$request->description,
           );
        
          if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
        if (DB::table('stt_section3')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function stt_section3_edit(Request $request , $id)
    {
        $data = DB::table('stt_section3')->where('id', $id)->first();
        return view('adminpage.project.stt_section3_edit')->with('data',$data);
    }
    
    public function stt_section3_edit_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'description'=>$request->description,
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
       
        
        if (DB::table('stt_section3')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function csr_section1(Request $request)
    {
          $data = DB::table('csr')->where('section_name','SECTION1')->first();
          
        return view('adminpage.project.csr_section1')->with('data',$data);
    }
    
     public function csr_section1_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            
            'title' => 'required',
            
            
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
           'description' => $request->description, 
            'title' => $request->title, 
            'updated_at' =>Carbon::now(),
        );
             if ($request->file('image')) {
            $file = $request->file('image');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['image'] = $color_image;
        }
         if (DB::table('csr')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    
    
   
    public function csr_section2_title_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            
        );
        
       
        
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function csr_section2(Request $request)
    {
        $data=DB::table('banner')->where("page","CSR")->first();
        if ($request->ajax()) {
            
            $data = DB::table('csr_section2')->orderBy('id','DESC')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/csr-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deletecsr2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="csrsection2Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.project.csr_section2')->with('data',$data);
    }
    public function delete_csr2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('csr_section2')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function csr_section2_status(Request $request)
    {
        $response=[];
        if($request->id){
            $get_data = DB::table('csr_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('csr_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);                   
    }
    
    public function csr_section2_add(Request $request)
    {
        return view('adminpage.project.csr_section2_add');
    }
    
    public function csr_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data=array(
           'title'=>$request->title,
           'description'=>$request->description,
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
        
        if (DB::table('csr_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function csr_section2_edit(Request $request , $id)
    {
        $data = DB::table('csr_section2')->where('id', $id)->first();
        return view('adminpage.project.csr_section2_edit')->with('data',$data);
    }
    
    public function csr_section2_edit_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'description'=>$request->description,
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
       
        
        if (DB::table('csr_section2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
     public function placement_config(Request $request)
    {
          $data = DB::table('banner')->where('page','placement')->first();
        return view('adminpage.placement.placement_config')->with('data',$data);
    }
    
    public function placement_config_post(Request $request)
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
    
    
    public function placement_section1(Request $request)
    {
        $data=DB::table('banner')->where('page','PLACEMENT_TITLE')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('placement_section1')->orderBy('id','DESC')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/placement-section1-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deleteplacement1(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="placementsection1Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.placement.placement_section1')->with('data',$data);
    }
    public function delete_placement_section1(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('placement_section1')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function placement_section1_status(Request $request)
    {
            $response=[];
        if($request->id){
            $get_data = DB::table('placement_section1')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('placement_section1')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);              
    }
    
    public function placement_section1_add(Request $request)
    {
        return view('adminpage.placement.placement_section1_add');
    }
    
    public function placement_section1_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data=array(
           'title'=>$request->title,
           'description'=>$request->description,
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
         
       
        if (DB::table('placement_section1')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function placement_section1_edit(Request $request , $id)
    {
        $data = DB::table('placement_section1')->where('id', $id)->first();
        return view('adminpage.placement.placement_section1_edit')->with('data',$data);
    }
    
    public function placement_section1_edit_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'description'=>$request->description,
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
         
        if (DB::table('placement_section1')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function placement_section1_title_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
        );
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function placement_section2(Request $request)
    {
        $data=DB::table('banner')->where('page','PLACEMENT_TITLE')->first();
        
        if ($request->ajax()) {
            
            $data = DB::table('placement_section2')->orderBy('id','DESC')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/placement-section2-edit",$row->id).'"></a>
                <button class="btn btn-primary marg fa fa-trash-o" onclick="Deleteplacement2(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="placementsection2Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.placement.placement_section2')->with('data',$data);
    }
    public function delete_placement_section2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('placement_section2')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function placement_section2_status(Request $request)
    {
            $response=[];
        if($request->id){
            $get_data = DB::table('placement_section2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('placement_section2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);              
    }
    
    public function placement_section2_add(Request $request)
    {
        return view('adminpage.placement.placement_section2_add');
    }
    
    public function placement_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
       $data=array(
           'title'=>$request->title,
           'description'=>$request->description,
        );
        
        if ($request->file('icon')) {
            $file = $request->file('icon');
            $destinationpath = public_path('/uploads/');
            $fnn = rand() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $fnn);
            $color_image = 'uploads/' . $fnn;
            $data['icon'] = $color_image;
        }
        
           
        if (DB::table('placement_section2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function placement_section2_edit(Request $request , $id)
    {
        $data = DB::table('placement_section2')->where('id', $id)->first();
        return view('adminpage.placement.placement_section2_edit')->with('data',$data);
    }
    
    public function placement_section2_edit_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'description'=>$request->description,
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
       
        
        if (DB::table('placement_section2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
     public function placement_section2_title_post(Request $request)
    {
        $data = array(
            'sub_title'=>$request->title,
        );
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
     public function security_training_section2_title_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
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
     public function security_training_section4_title_post(Request $request)
    {
        $data = array(
            'sub_title'=>$request->sub_title,
        );
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
     public function contact_branches_section_title_post(Request $request)
    {
        $data = array(
            
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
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
     public function contact_section1_title_post(Request $request)
    {
 
        $data = array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            'updated_at'=>Carbon::now(),
        );
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function client_home_heading_post(Request $request)
    {
        $data = array(
            'title'=>$request->title,
            'sub_title'=>$request->sub_title,
            'updated_at'=>carbon::now(),
        );
        if (DB::table('banner')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Update Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    
    public function contact_config(Request $request){
        $data = DB::table('banner')->where('page','CONTACT_SECTION1')->first();
        $config = DB::table('banner')->where('page','CONTACT_CONFIG')->first();
        
        return view('adminpage.contact.contact_config')->with('data',$data)->with('config',$config);
    }
    
    public function contact_config_post(Request $request){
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
    
    
    public function client_config(Request $request){
 
        $config = DB::table('banner')->where('page','CLIENTS')->first();
        
        return view('adminpage.client.client_config')->with('config',$config);
    }
    
    public function client_config_post(Request $request){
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
    
    public function client_section1(Request $request)
    {
          $data = DB::table('client_sections1')->where('section_name','SECTION1')->first();
          
        return view('adminpage.client.client_section1')->with('data',$data);
    }
    
     public function client_section1_post(Request $request)
    { 
         $validator = Validator::make($request->all(),[
            'heading' => 'required',
            'title' => 'required',
            'description' => 'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        $data = array(
            'heading' => $request->heading, 
            'title' => $request->title, 
            'description' => $request->description, 
            'updated_at' =>Carbon::now(),
        );
           
         if (DB::table('client_sections1')->where('id', $request->id)->update($data)) {
            
            Session::flash('success', "Update Successfully..");
            return back();
        } 
        else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
   
   
     public function client_section2(Request $request)
    {
        
        
        if ($request->ajax()) {
            
            $data = DB::table('client_sections2')->orderBy('id','DESC')->get();
    
            return Datatables::of($data)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
                $btn='';
              
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/client-section2-edit",$row->id).'"></a>';
                return $btn;
            })
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="client_sections2Status(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
             
        
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
        
        return view('adminpage.client.client_section2');
    }
    
    public function client_section2_status(Request $request)
    {
            $response=[];
        if($request->id){
            $get_data = DB::table('client_sections2')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('client_sections2')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status change successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);              
    }
    
    public function client_section2_add(Request $request)
    {
        return view('adminpage.client.client_section2_add');
    }
    
    public function client_section2_add_post(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'title' =>  'required',
            'description' =>  'required',
        ]);
            
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
       $data=array(
           'title'=>$request->title,
           'desp'=>$request->description,
           );
        
           
        if (DB::table('client_sections2')->insert($data)) {
            Session::flash('success', "Add Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
        
    }
    
    public function client_section2_edit(Request $request , $id)
    {
        $data = DB::table('client_sections2')->where('id', $id)->first();
        return view('adminpage.client.client_section2_edit')->with('data',$data);
    }
    
    public function client_section2_edit_post(Request $request)
    {
        
           
        $data = array(
            'title'=>$request->title,
            'desp'=>$request->description,
            'updated_at' =>date('Y-m-d H:i:s'),
        );
         
       
        
        if (DB::table('client_sections2')->where('id',$request->id)->update($data)) {
            Session::flash('success', "Updated Successfully..");
            return back();
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    // team innvo
    
    
    public function team_invosion(Request $request){
          
           
           if($request->ajax()){
               
           
         $data =DB::table('our_team')->orderby('serial_number','desc')->get();
            
            return Datatables::of($data)
            ->addIndexColumn()
            
              
             ->addColumn('action', function($row){
                $btn='';
               
                $btn= '<a class="btn btn-primary marg fa fa-pencil" href="'.url("/admin/edit-team-invosion",$row->id).'"></a>
                        <button class="btn btn-primary marg fa fa-trash-o" onclick="DeleteTeam(this,'.$row->id.');"></button>';
                return $btn;
            })
            
            
            ->editColumn('status',function($row){
               $checked='';
                  if($row->status && $row->status=='1'){
                    $checked='checked';
              }
               return '<div class="fcustom-control custom-switch">
                            <input class="custom-control-input" type="checkbox" '.$checked.' role="switch"  onclick="clientcategorystatus(this,'.$row->id.')" id="customSwitch'.$row->id.'">
                            <label class="custom-control-label" for="customSwitch'.$row->id.'"></label>
                        </div>';
            })
            
            
         
            
           
            ->rawColumns(['action','status'])
            ->make(true);
        }
       return view('adminpage.leadership.list_team_invosion');
    }
    
    public function delete_our_team(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
           
            DB::table('our_team')->where('id', $request->id)->delete();
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
    public function add_team_invosion(Request $request){
        return view('adminpage.leadership.add_team_invosion');
    }
    
    public function post_add_team_invosion(Request $request){
         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'desi' => 'required',
            
            ]);
         if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
          
        }
        
        
        
        $data=array(
            'name'=>$request->name,
            'desi'=>$request->desi,
            'serial_number'=>$request->serial_number,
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
              
            if(DB::table('our_team')->insert($data)){
                return redirect()->route('team-invosion')->with('success', 'Team innovision Added Successfully..');
            } else {
                Session::flash('error', "Failed and try again..");
                return back();
    
            }
    }
    
    public function edit_team_invosion(Request $request,$id){
         $data = DB::table('our_team')->where('id',$id)->first();
          return view('adminpage.leadership.edit_team_invosion')->with('data',$data);
    }
    
    public function post_edit_team_invosion(Request $request){
       
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'desi' => 'required',
            
            ]); 
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
          $data=array(
            'name'=>$request->name,
            'desi'=>$request->desi,
            'serial_number'=>$request->serial_number,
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
        
        if (DB::table('our_team')->where('id', $request->id)->update($data)) {
            return redirect()->route('team-invosion')->with('success', 'Team innovision Updated Successfully..');
        } else {
            Session::flash('error', "Failed and try again..");
            return back();
        }
    }
    
    public function team_invosion_status(Request $request){
          $response=[];
        if($request->id){
            $get_data = DB::table('our_team')->where('id', $request->id)->first();
                 
            if ($get_data->status == '1') {
                $val = '0';
            } else {
                $val = '1';
            }
            if(DB::table('our_team')->where('id', $request->id)->update(['status' => $val, 'updated_at' => date("Y-m-d")])){
                $response=['status'=>true,'msg'=>'Status Change Successfully'];
            }else{
                $response=['status'=>false,'msg'=>'Something went wrong'];
            }
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);  
    }
     public function delete_home_section2(Request $request)
    {
        $id = $request->id;
        $response=[];
        if($request->id){
            
            DB::table('home_section2')->where('id', $request->id)->delete();
            
            $response=['status'=>true,'msg'=>'Delete Successfully'];
        }else{
            $response=['status'=>false,'msg'=>'Something went wrong'];
        }
        return response()->json($response);
    }
    
}