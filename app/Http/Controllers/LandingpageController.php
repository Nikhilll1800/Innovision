<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
use View;
use DataTables;
use Str;
use Auth;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use App\Helper\Helper;
use Illuminate\Support\Facades\URL;
use App;
use Illuminate\Support\Facades\Storage;
use Response;



class LandingpageController extends Controller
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
    
    public function compliance(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','COMPLIANCE')->first();
                
        $subsidiary = DB::table('compliance')
                ->leftJoin('financial_year', 'compliance.financial_year', '=', 'financial_year.id')
                ->select('compliance.*', 'financial_year.title as fn')
                ->where('compliance.status', '1')
                ->orderBy('compliance.s_no', 'asc')
                ->get();
            
            // Convert the retrieved data to a collection
            $subsidiary = collect($subsidiary);
            
            // Group the data by financial year
            $groupedSubsidiary = $subsidiary->groupBy('fn');
            
            $results7 = [];
            
            foreach ($groupedSubsidiary as $year => $documents) {
                // Group by title within each financial year
                $groupedByQuarter = $documents->groupBy('title');
                
                $quarterData = [];
                foreach ($groupedByQuarter as $quarter => $docs) {
                    $quarterData[] = [
                        'title1' => $quarter . " " . $year,
                        'data' => $docs->toArray(),
                    ];
                }
                
                $results7[] = [
                    'data' => $quarterData,
                ];
            }
            
            $data['compliance'] = $results7;

        //   dd($data['compliance']);     
        return view('compliance', compact('data'));
    }
    
    public function annual_report(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','ANNUAL REPORT')->first();
        
        $data['annual'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','annualreport')->where('document.status','1')->orderBy('document.s_no','asc')->get();
                
        return view('annual_report', compact('data'));
    }
    
    public function annual_return(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','ANNUAL RETURN')->first();
        
        $data['annual'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','annualreturn')->where('document.status','1')->orderBy('document.s_no','asc')->get();
                
        return view('annual_return', compact('data'));
    }
    
    public function term(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','TERMS')->first();   
        return view('term', compact('data'));
    }
    
    public function privacy(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','PRIVACY')->first();   
        return view('privacy', compact('data'));
    }
    
    public function faq(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','FAQ')->first();
        $data['section1'] = DB::table('faq')->where('status','1')->get();
        $data['heading'] = DB::table('banner')->where('page','Frequently')->first();
        $data['heading1'] = DB::table('banner')->where('page','FAQSection2')->first();
        return view('faq', compact('data'));
    }
    
    public function news(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','NEWS')->first();
        $data['news'] = DB::table('news')->where('status','1')->limit(5)->get();
       
        return view('news', compact('data'));
    }
    
    public function MoreNews(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = 5; 
    
        $data['news'] = DB::table('news')
                            ->where('status', '1')
                            ->skip(($page - 1) * $perPage)
                            ->take($perPage)
                            ->get();
    
        return response()->json($data['news']); 
    }
    
    public function contactus(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','CONTACT_CONFIG')->first();
        $data['title1'] = DB::table('banner')->where('page','CONTACT_SECTION1')->first();
        $data['title2'] = DB::table('banner')->where('page','CONTACT_BRANCHES_SECTION')->first();
        
        $data['title2'] = DB::table('banner')->where('page','CONTACT_BRANCHES_SECTION')->first();
        
        $data['state'] = DB::table('contact_address')->select('state', DB::raw('count(*) as total'))->groupBy('state')->get();
        
        $contactAddresses = DB::table('contact_address')->get();
            
        // Convert the retrieved data to a collection
        $contactAddresses = collect($contactAddresses);
        
        // Group the addresses by state
        $groupedAddresses = $contactAddresses->groupBy('state');
        
        $results = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedAddresses as $state => $addresses) {
            $results[] = [
                'state' => $state,
                'data' => $addresses->toArray()
            ];
        }
            
        $data['results'] = $results;
        
        return view('contactus',compact('data'));
    }
    
    public function client(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','CLIENTS')->first();
        $data['section1'] = DB::table('client_sections1')->where('section_name','SECTION1')->first();
        $data['section3'] = DB::table('client_sections2')->where('status','1')->get();
      
      
       $contactAddresses = DB::table('client')
       ->leftjoin('client_category','client.category_id','=','client_category.id' )
       ->select('client.*','client_category.title as category_name')
       ->orderBy('category_id','ASC')->get();
            
           
        // Convert the retrieved data to a collection
        $contactAddresses = collect($contactAddresses);
        
        // Group the addresses by state
        $groupedAddresses = $contactAddresses->groupBy('category_name');
        
        $results = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedAddresses as $state => $addresses) {
            $results[] = [
                'category_name' => $state,
                'data' => $addresses->toArray()
            ];
        }
            
        $data['category'] = $results;
    // dd($data['category']);
        return view('clients', compact('data'));
    }
    
    public function test(Request $request)
    {
        $banner = DB::table('banner')->where('page','home-page')->first();
        $section1 = DB::table('home_section1')->first();
        $services = DB::table('home_section2')->where('status','1')->get();
        $section3 = DB::table('home_section3')->first();
        $testimonials = DB::table('testimonials')->where('status','1')->get();
        $our_service = DB::table('banner')->where('page','OUR BEST SERVICES')->first();
        $testimonial = DB::table('banner')->where('page','TESTIMONIALS')->first();
        $amazing = DB::table('banner')->where('page','Amazing Clients')->first();
        $client = DB::table('client')->where('home_show','1')->get();
        
        $banner1 = DB::table('home_banner')->where('status','1')->get();
       
        return view('test', compact('banner','section1', 'services','section3','testimonials','our_service','testimonial','amazing','client','banner1'));
    }
    
    public function index(Request $request)
    {
        $banner = DB::table('banner')->where('page','home-page')->first();
        
        $section1 = DB::table('home_section1')->first();
        $services = DB::table('home_section2')->where('status','1')->get();
        $section3 = DB::table('home_section3')->first();
        $testimonials = DB::table('testimonials')->where('status','1')->get();
        $our_service = DB::table('banner')->where('page','OUR BEST SERVICES')->first();
        $testimonial = DB::table('banner')->where('page','TESTIMONIALS')->first();
        $amazing = DB::table('banner')->where('page','Amazing Clients')->first();
        $client = DB::table('client')->where('home_show','1')->get();
         
        $banner1 = DB::table('home_banner')->where('status','1')->get();
       
        return view('index', compact('banner','section1', 'services','section3','testimonials','our_service','testimonial','amazing','client','banner1'));
    }
    
    public function aboutushome(Request $request)
    {
        $banner = DB::table('banner')->where('page','OUR STORY')->first();
        $section1 = DB::table('our_story_section1')->first();
        $section2 = DB::table('our_story_section2')->first();
        $section3 = DB::table('our_story_section3')->where('status','1')->get();
        $title = DB::table('banner')->where('page','The Innovision')->first();
        
        $whychoose = DB::table('about_why_chooose')->where('status','1')->get();
        
      
        return view('aboutushome', compact('banner','section1', 'section2','section3','title','whychoose'));
    }
    
    public function history(Request $request)
    {
        $banner = DB::table('banner')->where('page','OUR HISTORY')->first();
        $section3 = DB::table('our_story_section3')->where('status','1')->get();
        $title = DB::table('banner')->where('page','The Innovision')->first();
        
        return view('history', compact('banner','section3','title'));
    }
    
    public function investor(Request $request)
    {
        $data['financial'] = DB::table('financial_year')->where('status','1')->first();
        $data['banner'] = DB::table('banner')->where('page','INVESTOR')->first();
        
      
        $investor = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','investor')->where('document.status','1')->orderBy('document.s_no','asc')->get();
            
           
        // Convert the retrieved data to a collection
        $investor = collect($investor);
        
        // Group the addresses by state
        $groupedInves = $investor->groupBy('fn');
        
        $results = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedInves as $year => $ins) {
            $results[] = [
                'fn_name' => $year,
                'data' => $ins->toArray()
            ];
        }
            
        $data['investor'] = $results;
        
        
        $financial = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        
        // Convert the retrieved data to a collection
        $financial = collect($financial);
        
        // Group the addresses by state
        $groupedFinal = $financial->groupBy('fn');
        
        $results1 = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedFinal as $year => $ins) {
            $results1[] = [
                'fn_name' => $year,
                'data' => $ins->toArray()
            ];
        }
            
        $data['financial_info0'] = $results1;
               
        $data['ipooffer'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','ipooffer')->where('document.status','1')->orderBy('document.s_no','asc')->get();
                
          
        $subsidiary = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','subsidiary')->where('document.status','1')
                ->orderBy('document.s_no','asc')->get();
                
        // Convert the retrieved data to a collection
        $subsidiary = collect($subsidiary);
        
        // Group the addresses by state
       
        $groupedSubsidiary = $subsidiary->groupBy('fn');
        
        $results7 = [];

        // Further group each financial year by quarter and collect results
        foreach ($groupedSubsidiary as $year => $documents) {
            $groupedByQuarter = $documents->groupBy('quarter');
            
            $quarterData = [];
            foreach ($groupedByQuarter as $quarter => $docs) {
                $quarterData[] = [
                    'title1' => $quarter,
                    'data' => $docs->toArray()
                ];
            }
            
            $results7[] = [
                'fn_name' => $year,
                'data' => $quarterData
            ];
        }
        
        $data['subsidiary'] = $results7;
        
        
        $data['financial_info1'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->where('document.status','1')
                ->where('quarter','1')->orderBy('document.s_no','asc')->get();
        
        $data['financial_info2'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->where('document.status','1')
                ->where('quarter','2')->orderBy('document.s_no','asc')->get();
                
        $data['financial_info3'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->where('document.status','1')
                ->where('quarter','3')->orderBy('document.s_no','asc')->get();
        
        $data['financial_info4'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_info')->where('document.status','1')
                ->where('quarter','4')->orderBy('document.s_no','asc')->get();
                
        $data['financial_state0'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')
                ->where('quarter','0')->orderBy('document.s_no','asc')->get();
        
        $data['financial_state1'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')
                ->where('quarter','1')->orderBy('document.s_no','asc')->get();
                
        $data['financial_state2'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')
                ->where('quarter','2')->orderBy('document.s_no','asc')->get();
                
        $data['financial_state3'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')
                ->where('quarter','3')->orderBy('document.s_no','asc')->get();
                
        $data['financial_state4'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')
                ->where('quarter','4')->orderBy('document.s_no','asc')->get();
        
        $fstate = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','financial_statement')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        // Convert the retrieved data to a collection
        $fstate = collect($fstate);
        
        // Group the addresses by state
        $groupedFstate = $fstate->groupBy('fn');
        
        $results2 = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedFstate as $year => $ins) {
            $results2[] = [
                'fn_name' => $year,
                'data' => $ins->toArray()
            ];
        }
        
        $data['financial_state'] = $results2;
        
        $policies = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','policies')->where('document.status','1')
                ->orderBy('document.s_no','asc')->get();
        // Convert the retrieved data to a collection
        $policies = collect($policies);
        
        // Group the addresses by state
        $groupedPolice = $policies->groupBy('fn');
        
        $results4 = [];
        
        // Collect all data for each state inside an array with the state
        foreach ($groupedPolice as $year => $ins) {
            $results4[] = [
                'fn_name' => $year,
                'data' => $ins->toArray()
            ];
        }
        
        $data['policies'] = $results4;
        
        
        $data['esop'] = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','esop')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        
        $corporate = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','corporate')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        // Convert the retrieved data to a collection
        $corporate = collect($corporate);
        
        // Group the addresses by state
        $groupedCorporate = $corporate->groupBy('fn');
        
        $results5 = [];

        // Further group each financial year by quarter and collect results
        foreach ($groupedCorporate as $year => $documents) {
            $groupedByQuarter = $documents->groupBy('quarter');
            
            $quarterData = [];
            foreach ($groupedByQuarter as $quarter => $docs) {
                $quarterData[] = [
                    'quarter' => $quarter,
                    'data' => $docs->toArray()
                ];
            }
            
            $results5[] = [
                'fn_name' => $year,
                'data' => $quarterData
            ];
        }
        
        $data['corporate'] = $results5;

        
                
        $data['banner1'] = DB::table('banner')->where('page','Investor documents')->first();
        $data['banner2'] = DB::table('banner')->where('page','IPO offer documents')->first();
        $data['banner3'] = DB::table('banner')->where('page','Subsidiary financials')->first();
        $data['banner4'] = DB::table('banner')->where('page','Financial information')->first();
        $data['banner5'] = DB::table('banner')->where('page','Financial Statements')->first();
        $data['banner6'] = DB::table('banner')->where('page','Board of Directors')->first();
        $data['banner7'] = DB::table('banner')->where('page','Policies and disclosures')->first();
        $data['banner8'] = DB::table('banner')->where('page','ESOP disclosures')->first();
        $data['banner9'] = DB::table('banner')->where('page','Corporate governance reports')->first();
        $data['banner10'] = DB::table('banner')->where('page','Share Holding')->first();
        $data['banner11'] = DB::table('banner')->where('page','Investor Complaints')->first();
        $data['banner12'] = DB::table('banner')->where('page','Unpaid Dividend')->first();
        $data['banner13'] = DB::table('banner')->where('page','Group Company Financials')->first();
        $data['board'] = DB::table('board_of_director')->where('status','1')->orderBy('serial_number','asc')->get();
        
        $data['committees'] = DB::table('committee_board_of_director')->where('type_of_committee','Audit Committee')->where('status','1')->get();
        $data['nomination'] = DB::table('committee_board_of_director')->where('type_of_committee','Nomination And Remuneration Committee')->where('status','1')->get();
        $data['stakeholders'] = DB::table('committee_board_of_director')->where('type_of_committee','Stakeholders Relationship Committee')->where('status','1')->get();
        $data['corporate_social'] = DB::table('committee_board_of_director')->where('type_of_committee','Corporate Social Responsibility Committee')->where('status','1')->get();
        $data['risk'] = DB::table('committee_board_of_director')->where('type_of_committee','Risk Management Committee')->where('status','1')->get();
        
        
        $share = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','shareholding')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        // Convert the retrieved data to a collection
        $share = collect($share);
        
        // Group the addresses by state
        $groupedShare = $share->groupBy('fn');
        
        $results6 = [];

        // Further group each financial year by quarter and collect results
        foreach ($groupedShare as $year => $documents) {
            $groupedByQuarter = $documents->groupBy('quarter');
            
            $quarterData = [];
            foreach ($groupedByQuarter as $quarter => $docs) {
                $quarterData[] = [
                    'quarter' => $quarter,
                    'data' => $docs->toArray()
                ];
            }
            
            $results6[] = [
                'fn_name' => $year,
                'data' => $quarterData
            ];
        }
        
        $data['share'] = $results6;
        
        $investorC = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','investorcomplaint')->where('document.status','1')->orderBy('document.s_no','asc')->get();
        // Convert the retrieved data to a collection
        $investorC = collect($investorC);
        
        // Group the addresses by state
        $groupedInvestorC = $investorC->groupBy('fn');
        
        $results7 = [];

        // Further group each financial year by quarter and collect results
        foreach ($groupedInvestorC as $year => $documents) {
            $groupedByQuarter = $documents->groupBy('quarter');
            
            $quarterData = [];
            foreach ($groupedByQuarter as $quarter => $docs) {
                $quarterData[] = [
                    'quarter' => $quarter,
                    'data' => $docs->toArray()
                ];
            }
            
            $results7[] = [
                'fn_name' => $year,
                'data' => $quarterData
            ];
        }
        
        $data['investorC'] = $results7;
        
        
        $group_company = DB::table('document')->leftjoin('financial_year','document.financial_year','=','financial_year.id')
                ->select('document.*','financial_year.title as fn')->where('document.type','group_company')->where('document.status','1')
                ->orderBy('document.s_no','asc')->get();
                
        // Convert the retrieved data to a collection
        $group_company = collect($group_company);
        
        // Group the addresses by state
       
        $group_company1 = $group_company->groupBy('fn');
        
        $results9 = [];

        // Further group each financial year by quarter and collect results
        foreach ($group_company1 as $year => $documents) {
            $groupedByQuarter1 = $documents->groupBy('quarter');
            
            $quarterData = [];
            foreach ($groupedByQuarter1 as $quarter => $docs) {
                $quarterData[] = [
                    'title1' => $quarter,
                    'data' => $docs->toArray()
                ];
            }
            
            $results9[] = [
                'fn_name' => $year,
                'data' => $quarterData
            ];
        }
        
        $data['group_company'] = $results9;
            
        
    
        return view('investor', compact('data'));
    }
    
    public function leadership(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','LEADERSHIP')->first();
        $data['board1'] = DB::table('board_of_director')->where('status','1')->where('position','!=','Independent Director(Non-Executive)')->orderBy('serial_number','asc')->get();
        $data['board2'] = DB::table('board_of_director')->where('status','1')->where('position','Independent Director(Non-Executive)')->orderBy('serial_number','asc')->get();
        $data['board3'] = DB::table('our_team')->where('status','1')->orderBy('serial_number','ASC')->get();
        
        return view('leadership', compact('data'));
    }
    
    public function security(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','SECURITY')->first();
        $data['section1'] = DB::table('security_section')->where('section_name','SECTION1')->first();
        $data['section4'] = DB::table('security_section')->where('section_name','SECTION4')->first();
        $data['section5'] = DB::table('security_section')->where('section_name','SECTION5')->first();
        $data['section6'] = DB::table('security_section')->where('section_name','SECTION6')->first();
        $data['our_service'] = DB::table('security_our_service')->where('status','1')->get();
        $data['why_choose'] = DB::table('security_why_choose')->where('status','1')->get();
        $data['our_services'] = DB::table('banner')->where('page','Our Services')->first();
        $data['why_chooses'] = DB::table('banner')->where('page','Why Choose Innovision')->first();
        $data['businesses'] = DB::table('banner')->where('page','Businesses')->first();
        $data['businesses1'] = DB::table('security_businesses')->where('status','1')->get();
        
        $data['certificates'] = DB::table('certificate')->leftjoin('certificate_type','certificate.type','=','certificate_type.id')
                ->select('certificate.*')->where('certificate.type','2')->where('certificate.status','1')->get();
                
        $data['client'] = DB::table('client')->leftjoin('client_category','client.category_id','=','client_category.id')
                ->select('client.*')->where('client.category_id','2')->where('client.status','1')->get();
       
        return view('security', compact('data'));
    }
    
    public function training(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','TRAINING')->first();
        $data['section1'] = DB::table('training_section')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('training_section2')->where('status','1')->get();
        $data['section3'] = DB::table('training_section')->where('section_name','SECTION3')->first();
        $data['section4'] = DB::table('training_methods')->where('status','1')->get();
        $data['section5'] = DB::table('training_section')->where('section_name','SECTION5')->first();
        $data['section6'] = DB::table('training_section6')->first();
        $data['section7'] = DB::table('training_section')->where('section_name','SECTION7')->first();
        
        $data['title1'] = DB::table('banner')->where('page','TRAINING_TITLE')->first();
       
        
        return view('training', compact('data'));
    }
    
    public function manpower(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','MANPOWER')->first();
        $data['section1'] = DB::table('manpower')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('manpower_section2')->where('status','1')->get();
        $data['section3'] = DB::table('manpower')->where('section_name','SECTION3')->first();
        $data['section4'] = DB::table('manpower')->where('section_name','SECTION4')->first();
        $data['section8'] = DB::table('facility_management_why_choose')->where('status','1')->get();
        
        
        return view('manpower', compact('data'));
    }
    
    
    public function services(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','TOLL')->first();
        $data['section1'] = DB::table('toll_section1')->where('status','1')->get();
        $data['section2'] = DB::table('toll_section2')->where('status','1')->get();
        $data['section3'] = DB::table('banner')->where('page','TOLL SECTION3')->first();
        $data['section4'] = DB::table('toll_section4')->where('status','1')->orderBy('id','desc')->limit(6)->get();
        
        return view('services', compact('data'));
    }
    
    public function facilitymanagement(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','FACILITY MANAGEMENT')->first();
        $data['section1'] = DB::table('facility_management')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('facility_management')->where('section_name','SECTION2')->first();
        $data['section3'] = DB::table('facility_management')->where('section_name','SECTION3')->first();
        $data['section4'] = DB::table('facility_management')->where('section_name','SECTION4')->first();
        $data['section5'] = DB::table('facility_management')->where('section_name','SECTION5')->first();
        $data['section6'] = DB::table('facility_management')->where('section_name','SECTION6')->first();
        $data['section7'] = DB::table('facility_management')->where('section_name','SECTION7')->first();
        
        $data['section8'] = DB::table('facility_management_why_choose')->where('status','1')->get();
        $data['section9'] = DB::table('facility_management')->where('section_name','SECTION9')->first();
        
        $data['whychoose'] = DB::table('banner')->where('page','FACILITY Section6')->first();
        
        return view('facilitymanagement', compact('data'));
    }
    
    public function serviceskill(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','SKILL DEVELOPMENT')->first();
        $data['section1'] = DB::table('skill_development')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('skill_development')->where('section_name','SECTION2')->first();
        $data['section3'] = DB::table('skill_development_section3')->where('status','1')->get();
        $data['section4'] = DB::table('skill_development')->where('section_name','SECTION4')->first();
        $data['section5'] = DB::table('making')->where('status','1')->get();
           $data['section8'] = DB::table('facility_management_why_choose')->where('status','1')->get();
        return view('serviceskill', compact('data'));
    }
    
    
    
    public function skill_training(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','SKILL TRAINING')->first();
        $data['section1'] = DB::table('skill_traning')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('skill_section2')->where('status','1')->orderBy('s_no','asc')->get();
        $data['section3'] = DB::table('skill_traning')->where('section_name','SECTION3')->first();
        $data['section4'] = DB::table('skill_traning')->where('section_name','SECTION4')->first();
        $data['section5'] = DB::table('skill_traning')->where('section_name','SECTION5')->first();
        $data['section6'] = DB::table('skill_traning')->where('section_name','SECTION6')->first();
        $data['section7'] = DB::table('skill_traning')->where('section_name','SECTION7')->first();
        
        return view('skill_training', compact('data'));
    }
    
    
    
    public function carrers(Request $request)
    {  
        $data['banner'] = DB::table('banner')->where('page','CAREERS')->first();
        $data['banner1'] = DB::table('banner')->where('page','careerSection2')->first();
        $data['banner2'] = DB::table('banner')->where('page','careerSection3')->first();
        $data['section1'] = DB::table('career_section1')->first();
        $data['section2'] = DB::table('career_section2')->where('status','1')->get();
        $data['section3'] = DB::table('career_section3')->where('status','1')->get();
        
        return view('carrers',compact('data'));
    }
    
    

    
    public function blogs(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','BLOGS')->first();
        
        return view('blogs',compact('data'));
    }
    
    public function blog_details(Request $request , $slug_text)
    {
        $data['banner'] = DB::table('banner')->where('page','BLOGS')->first();
        $data['data'] = DB::table('blogs')->where('slug_text',$slug_text)->first();
        
        return view('blog_details',compact('data'));
    }
    
    public function securitygallery(Request $request)
    {
        return view('securitygallery');
    }
    

    public function projects(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','PROJECTS')->first();
        $data['section1'] = DB::table('rpl')->where('section_name','SECTION1')->first();
        $data['section2'] = DB::table('rpl')->where('section_name','SECTION2')->first();
        $data['section3'] = DB::table('rpl')->where('section_name','SECTION3')->first();
        $data['banner1'] = DB::table('banner')->where('page','RPL')->first();
        $data['section4'] = DB::table('rpl_section4')->where('status','1')->get();
        $data['section5'] = DB::table('rpl')->where('section_name','SECTION5')->first();
        $data['section6'] = DB::table('rpl')->where('section_name','SECTION6')->first();
        $data['section7'] = DB::table('stt')->where('section_name','SECTION1')->first();
        $data['section8'] = DB::table('stt')->where('section_name','SECTION2')->first();
        $data['section9'] = DB::table('stt_section3')->where('status','1')->get();
        $data['section10'] = DB::table('stt')->where('section_name','SECTION4')->first();
        $data['section11'] = DB::table('csr')->where('section_name','SECTION1')->first();
        $data['section12'] = DB::table('csr_section2')->where('status','1')->get();
        
        $data['stt_section2'] = DB::table('stt_section2')->where('status','1')->get();
        
        $data['eligibility'] = DB::table('rpl')->where('section_name','Eligibility')->first();
       
        return view('projects',compact('data'));
    }
    
    
    public function placement(Request $request)
    {
        $data['banner'] = DB::table('banner')->where('page','PLACEMENT')->first();
        $data['title'] = DB::table('banner')->where('page','PLACEMENT_TITLE')->first();
        $data['section1'] = DB::table('placement_section1')->where('status','1')->get();
        $data['section2'] = DB::table('placement_section2')->where('status','1')->orderBy('id','desc')->get();
        
        return view('placement',compact('data'));
    }
    
    public function download_brochure(Request $request)
    { 
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]); 
        }  
    
        $data = [
            'email' => $request->email, 
        ];
    
        if (DB::table('download_brochure')->insert($data)) {
            $pdf2 = DB::table('setting')->first();
            
            $image = (url('public/'.$pdf2->brochure));
            $data['subject']='Brochure Email';
            $details=$data;
            Mail::mailer('contact_mail')->to('contact@innovision.co.in')->send(new \App\Mail\MyTestMail($details));
               $details['subject']='Innovision Brochure';
              $details['brochure']=url('public/'.$pdf2->brochure);
              
           
            Mail::mailer('contact_mail')->to($data['email'])->send(new \App\Mail\MyTestMail($details));
            
            Session::flash('success', "Thank you for downloading the brochure.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
        
        // if(DB::table('download_brochure')->insert($data)){
        //     $pdf2 = DB::table('setting')->first();
            
        //     $image = (url('public/'.$pdf2->brochure));
            
        //     return response()->download(public_path($pdf2->brochure))->json(['status'=>true]);
            
            
        //     return response()->json([
        //         'status' => true,
        //         'download_url' => url('public/'.$pdf2->brochure)
        //     ]);
        //  }
        //  else{
        //     return response()->json(['status'=>false,'message'=>"Failed, please try again."]);
        //  }
    }
    
    
    public function get_in_touch(Request $request)
    { 
         $validator = Validator::make($request->all(), [
            'name' => 'required',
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
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        if (DB::table('get_in_touch')->insert($data)) {
            Session::flash('message', "For your inquiry! We appreciate your interest and will get back to you shortly with the information you need.");
            return back();
        } else {
            Session::flash('error', "Failed, please try again.");
            return back();
        }
    }
    
    public function IPODisclaimer(Request $request){
        return view('ipo_disclaimer');
    }
    
    public function IPODisclaimerfinal(Request $request){
        return view('ipo_disclaimer_final');
    }
    
    public function IPODisclaimerfinalvideo (Request $request){
        return view('ipo_final_video');
    }
    
    
    
}