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
use Illuminate\Support\Facades\Mail;


use Carbon\Carbon;

class  FrontendController extends Controller
{
    
    protected $custom;
    protected $setting;
    protected $static_view;
    protected $blogs;
    protected $blogs_home;
    protected $blogs_recent;
    
    public function __construct()
    {
        $this->custom = DB::table('customer_view')->first();
        $this->setting = DB::table('setting')->first();
        $this->static_view = DB::table('static_view')->first();
        $this->blogs = DB::table('blogs')->where('status','1')->get();
        $this->blogs_home= DB::table('blogs')->where('status','1')->where('show_in_other','1')->get();
        $this->blogs_recent= DB::table('blogs')->where('status','1')->orderBy('id','desc')->limit(10)->get();
       
        View::share('custom', $this->custom);
        View::share('setting', $this->setting);
        View::share('static_view', $this->static_view);
        View::share('blogs', $this->blogs);
        View::share('blogs_home', $this->blogs_home);
        View::share('blogs_recent', $this->blogs_recent);
	
    }
    
    
    
    public function Homegetintouch(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        date_default_timezone_set('Asia/Kolkata');
        $details = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (DB::table('get_in_touch')->insert($details)) {
            $details['subject']='Get In Touch(HomePage)';
              Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
              
               $details['subject']='Innovision Get In Touch';
            
              
           
            Mail::mailer('contact_mail')->to($details['email'])->send(new \App\Mail\MyTestMail($details));
            
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function skill_taning_from(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
        ];
    
        if (DB::table('skill_traning_from')->insert($data)) {
            
             $data['subject']='Innovision Get In Touch(Skill Training)';
            $details=$data;
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
            
             $details['subject']='Thank You for Reaching Out to Us!';

            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function Hireus(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (DB::table('hire_us')->insert($data)) {
            
            
             $data['subject']='Hire Us Training';
            $details=$data;
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
              $details['subject']='Innovision Hiring';
            
              
           
            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function Manpowerjoinus(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (DB::table('manpower_join_us')->insert($data)) {
               $data['subject']='Innovision Join Us(Manpower)';
            $details=$data;
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
            
             $details['subject']='Thank You for Reaching Out to Us!';

            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function Projectjoinus(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (DB::table('placement_get_in_touch')->insert($data)) {
            
            $data['subject']='Innovision Get In Touch(Placement)';
            $details=$data;
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
            
             $details['subject']='Thank You for Reaching Out to Us!';

            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function Uploadresume(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'bio' => $request->message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $color_image ='';
        if ($request->file('career_file')) {
            $file = $request->file('career_file');
            $destinationpath= public_path('/uploads/career/');
            $fnn = rand().'.'.$file->getClientOriginalExtension();
            $file->move($destinationpath,$fnn);
            $pic = '/uploads/career/' . $fnn;
            $data['resume'] = $pic;
            $color_image = $pic;
        }
        
//         $details = [
//             'title'=> $this->setting->title,
//             'name' => $request->name,
//             'email' => $request->email, 
//             'phone' => $request->phone,
//             'bio' => $request->message,
// 			'resume' => $color_image,
// 			'subject' => 'New Career Request From Innovision',
// 		];
       
        if (DB::table('careers_resume')->insert($data)) {
            $data['subject']='New Career Request From Innovision';
            
            $details=$data;
           
        Mail::mailer('hr_mail')->to('hr@innovision.co.in')->send(new \App\Mail\MyTestMail($details));        
        
            $details['subject']='Innovision Careers';
            
        Mail::mailer('hr_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));        
           
            Session::flash('success', "Resume submitted successfully.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function head(Request $request){
        return view('head')   ; 
        
    }
    
  
    
    public function Contactus(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required'
        ]);
    
        if ($validator->fails()) {
            Session::flash('error', $validator->errors()->first());
            return back();
        }  
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'message' => $request->message,
            'services'=> $request->services,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
    //   dd($data);
        if (DB::table('contact_us_form')->insert($data)) {
            $details=$data;
             $details['subject']='New Contact Form Submission';
            
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
           
            $details['subject']='Innovision Contact';

            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            Session::flash('success', "Form submitted successfully.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function Tolloperationservices(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = 6; 
    
        $data['section4'] = DB::table('toll_section4')
                            ->where('status', '1')
                            ->skip(($page - 1) * $perPage)
                            ->take($perPage)
                            ->get();
    
       
        return response()->json($data['section4']); 
    }
    
    public function MoreCertificates(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = 4; 
    
        $data['certificates'] = DB::table('certificate')
                            ->where('status', '1')
                            ->skip(($page - 1) * $perPage)
                            ->take($perPage)
                            ->get();
    
        return response()->json($data['certificates']); 
    }
    
    
    public function gallery()
    {
        $data['banner'] = DB::table('banner')->where('page','GALLERY')->first();
        $data['category'] =DB::table('gallery_category')->orderby('id','ASC')->get();
        return view('gallery')->with('data',$data);
    }
    public function gallery_image(Request $request,$id)
    {   
        $data['banner'] = DB::table('banner')->where('page','GALLERY')->first();
        
        
        $data['gallery_category_name'] = DB::table('gallery_category')->where('id', $id)->first();
       
        $data['gallery_category_image'] = DB::table('gallery_category_image')->where('cat_id',$id)->get();
        
        return view('securitygallery')->with('data',$data);
    }
    
    public function certificates(Request $request)
    {   
        $data['banner'] = DB::table('banner')->where('page','CERTIFICATES AND LICENSE')->first();
        $data['certificate'] = DB::table('certificate_type')->where('status','1')->get();
        $data['certificates'] = DB::table('certificate')->where('status','1')->limit(4)->get();
       
        return view('certificates', compact('data'));
    }   
    public function search($categoryId) {
        $data['certificate_data'] = DB::table('certificate')
                            ->where('status', '1')
                            ->where('type', $categoryId)
                            ->get();
        return response()->json($data['certificate_data']); 
    }
    public function Filtersearch(Request $request,$id) {
        $data['certificate_datas'] = DB::table('certificate')
                ->where('certificate.id', $id)
                ->leftJoin('certificate_type', 'certificate.type', '=', 'certificate_type.id')
                ->select('certificate.*', 'certificate_type.name as type_name')
                ->first();
            
        return view('certificates', compact('data'));
    }
    
    
    public function FaqPost(Request $request)
    { 
    
        date_default_timezone_set('Asia/Kolkata');
        $data = [
            'questions' => $request->fname,
            'email' => $request->email, 
            'subject' => $request->subject,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (DB::table('faq_post')->insert($data)) {
             $data['subject']='Innovision FAQs Form';
            $details=$data;
           
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
            
             $details['subject']='Innovision FAQs';

            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            Session::flash('success', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function drone_flying_training(Request $request){
      $testimonial = DB::table('banner')->where('page','TESTIMONIALS')->first();
          $testimonials = DB::table('testimonials')->where('status','1')->get();
        return view('droneflyingtraining',compact('testimonial','testimonials'));
    }
    public function overseas_recruitment(Request $request){
      $testimonial = DB::table('banner')->where('page','TESTIMONIALS')->first();
          $testimonials = DB::table('testimonials')->where('status','1')->get();
        return view('overseasrecruitment',compact('testimonial','testimonials'));
    }
}